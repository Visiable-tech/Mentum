<?php

namespace App\Support;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\Process;

final class ExamPdfSource
{
    private const SESSION = 'exam_import_pdf_source';
    private const TTL = 7200;

    public function keep(Request $request,string $pdf,int $pages): array
    {
        $this->discard($request);
        $disk=Storage::disk('local');
        $fs=new Filesystem();
        $root=$disk->path('exam-import-source');
        $fs->ensureDirectoryExists($root,0700);
        // Opportunistically expire abandoned private previews (never touch
        // permanent exam-editor images).
        foreach ($fs->directories($root) as $directory) {
            if (preg_match('/^[a-f0-9-]{36}$/D',basename($directory)) && filemtime($directory)<time()-self::TTL) {
                $fs->deleteDirectory($directory);
            }
        }
        $token=(string)Str::uuid();
        $directory=$disk->path('exam-import-source/'.$token);
        $fs->ensureDirectoryExists($directory,0700);
        if (!copy($pdf,$directory.DIRECTORY_SEPARATOR.'source.pdf')) {
            $fs->deleteDirectory($directory);
            throw new RuntimeException('Could not preserve the source PDF for cropping.');
        }
        $meta=['token'=>$token,'pages'=>min(100,max(1,$pages)),'expires'=>time()+self::TTL,'owner'=>(string)$request->user()->getAuthIdentifier()];
        $request->session()->put(self::SESSION,$meta);
        return ['token'=>$token,'pages'=>$meta['pages']];
    }

    public function page(Request $request,string $token,int $page): string
    {
        $meta=$request->session()->get(self::SESSION);
        abort_unless(is_array($meta)
            && hash_equals((string)$meta['token'],$token)
            && (string)$request->user()->getAuthIdentifier()===(string)$meta['owner']
            && $meta['expires']>=time()
            && $page>=1 && $page<=$meta['pages'],404);
        $dir=Storage::disk('local')->path('exam-import-source/'.$token);
        $pdf=$dir.DIRECTORY_SEPARATOR.'source.pdf';
        abort_unless(is_file($pdf),404);
        $prefix=$dir.DIRECTORY_SEPARATOR.'page-'.$page;
        $output=$prefix.'.jpg';
        if (!is_file($output)) {
            $scratch=$prefix.'-'.Str::uuid();
            try {
                // Render on demand at bounded dimensions. Vector diagrams,
                // overlays and formula drawing commands are included.
                $process=new Process([ExamPdfTools::binary('pdftoppm'),'-f',(string)$page,'-l',(string)$page,'-scale-to','2200','-singlefile','-jpeg','-jpegopt','quality=92',$pdf,$scratch]);
                $process->setTimeout(25);
                $process->mustRun();
                if (!is_file($scratch.'.jpg') || filesize($scratch.'.jpg')>8*1024*1024 || !@getimagesize($scratch.'.jpg')) {
                    throw new RuntimeException('Invalid rendered PDF page.');
                }
                if (!rename($scratch.'.jpg',$output)) {
                    throw new RuntimeException('Could not cache the source page.');
                }
            } catch (\Throwable $e) {
                abort(422,'PDF page rendering failed. Check pdftoppm installation or upload a screenshot in the editor.');
            } finally {
                if (is_file($scratch.'.jpg')) {
                    @unlink($scratch.'.jpg');
                }
            }
        }
        return $output;
    }

    public function discard(Request $request): void
    {
        $meta=$request->session()->pull(self::SESSION);
        if (is_array($meta) && preg_match('/^[a-f0-9-]{36}$/D',(string)($meta['token']??''))) {
            (new Filesystem())->deleteDirectory(Storage::disk('local')->path('exam-import-source/'.$meta['token']));
        }
    }
}
