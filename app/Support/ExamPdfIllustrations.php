<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\Process;

final class ExamPdfIllustrations
{
    /** Embedded raster diagrams. Vector-only graphics are handled by the page crop tool. */
    public function extract(string $pdf, array $rows): array
    {
        $pages = max(1,...array_map(fn($r)=>(int)($r['source_page']??1),$rows));
        if ($pages>100) {
            throw new RuntimeException('Automatic diagrams support up to 100 PDF pages per import.');
        }
        $dir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'mentum-diagrams-'.Str::uuid();
        if (!mkdir($dir,0700)) {
            throw new RuntimeException('Could not create a temporary PDF folder.');
        }
        try {
            $xmlPath = $dir.DIRECTORY_SEPARATOR.'paper.xml';
            $process = new Process([ExamPdfTools::binary('pdftohtml'), '-q','-xml','-hidden','-noroundcoord','-f','1','-l',(string)$pages,$pdf,$xmlPath],$dir);
            $process->setTimeout(40);
            $process->mustRun();
            if (!is_file($xmlPath) || filesize($xmlPath)>8000000) {
                throw new RuntimeException('PDF image coordinate file is missing or too large.');
            }
            $xml = file_get_contents($xmlPath);
            if ($xml===false) {
                throw new RuntimeException('Could not read the diagram coordinates.');
            }
            // Poppler adds a standard external DTD declaration. Never resolve it.
            $xml=preg_replace('/<!DOCTYPE\s+pdf2xml\s+SYSTEM\s+"pdf2xml\.dtd"\s*>/i','',$xml);
            if ($xml===null || preg_match('/<!\s*(DOCTYPE|ENTITY)/i',$xml)) {
                throw new RuntimeException('Unexpected XML declaration.');
            }
            $doc=new DOMDocument();
            if (!$doc->loadXML($xml,LIBXML_NONET|LIBXML_NOERROR|LIBXML_NOWARNING) || $doc->doctype) {
                throw new RuntimeException('Invalid PDF image coordinates.');
            }
            $matches=$this->matchGeometry($doc,$rows);
            $root=realpath($dir);
            $attached=[];
            $count=0;
            $skipped=0;
            $totalBytes=0;
            foreach ($matches as $match) {
                if ($count>=60) {
                    $skipped++;
                    continue;
                }
                // pdftohtml writes the source paths itself. Resolve only our
                // temporary directory's image files (never arbitrary paths).
                $path=realpath($dir.DIRECTORY_SEPARATOR.basename(str_replace('\\','/',$match['src'])));
                if (!$path || dirname($path)!==$root || !is_file($path)) {
                    $skipped++;
                    continue;
                }
                $bytes=filesize($path);
                if ($bytes===false || $bytes<1 || $bytes>5*1024*1024 || $totalBytes+$bytes>25*1024*1024) {
                    $skipped++;
                    continue;
                }
                $size=@getimagesize($path);
                if (!$size || $size[0]<10 || $size[1]<10 || $size[0]*$size[1]>24000000) {
                    $skipped++;
                    continue;
                }
                $ext=match ($size[2]) {IMAGETYPE_PNG=>'png',IMAGETYPE_JPEG=>'jpg',IMAGETYPE_WEBP=>'webp',default=>null};
                $hash = hash_file('sha256',$path);
                if (!$ext || $hash===false) {
                    $skipped++;
                    continue;
                }
                $name=$hash.'.'.$ext;
                $disk=Storage::disk('local');
                $key='exam-editor/'.$name;
                if (!$disk->exists($key)) {
                    $stream=fopen($path,'rb');
                    if (!$stream) {
                        $skipped++;
                        continue;
                    }
                    try {
                        if (!$disk->put($key,$stream)) {
                            $skipped++;
                            continue;
                        }
                    } finally {
                        fclose($stream);
                    }
                }
                $url='/admin/examinations/editor-image/'.$name;
                $target=$match['target'];
                $rowIndex=$match['row'];
                $attached[$rowIndex][$target][]=[
                    'url'=>$url,'width'=>min(560,(int)$size[0]),
                ];
                $count++;
                $totalBytes+=$bytes;
            }
            return ['attachments'=>$attached,'count'=>$count,'skipped'=>$skipped];
        } finally {
            (new Filesystem())->deleteDirectory($dir);
        }
    }

    /**
     * Match image boxes to unique question starts in the same page and column.
     * Broad overlays, undecidable numbers, across-column images, and cover
     * graphics are intentionally omitted rather than assigned incorrectly.
     */
    public function matchGeometry(DOMDocument $doc, array $rows): array
    {
        $byPage=[];
        foreach ($rows as $i=>$r) {
            $page=(int)($r['source_page']??1);$num=(int)$r['source_row'];
            $byPage[$page][$num][]=$i;
        }
        $out=[];
        foreach ($doc->getElementsByTagName('page') as $page) {
            $number=(int)$page->getAttribute('number');
            if (!isset($byPage[$number])) {
                continue;
            }
            $width=(float)$page->getAttribute('width');$height=(float)$page->getAttribute('height');
            if ($width<=0 || $height<=0) {
                continue;
            }
            $texts=[];$anchors=[];
            $tolerance=$width*0.035;
            foreach ($page->getElementsByTagName('text') as $text) {
                $str=trim($text->textContent);
                $left=(float)$text->getAttribute('left');$top=(float)$text->getAttribute('top');
                $texts[]=['x'=>$left,'y'=>$top,'text'=>$str];
                if (!preg_match('/^(?:Q(?:uestion)?\s*\.?\s*)?(\d{1,4})[.)](?:\s|$)/i',$str,$m)) {
                    continue;
                }
                $n=(int)$m[1];
                if (!isset($byPage[$number][$n])) {
                    continue;
                }
                $indices=$byPage[$number][$n];
                $anchors[]=['x'=>$left,'y'=>$top,'row'=>count($indices)===1?$indices[0]:null,'num'=>$n];
            }
            if (!$anchors) {
                continue;
            }
            // A duplicate visible anchor is ambiguous even when the text parser
            // has one row. Keep it as a boundary but don't attach to it.
            $occurs=array_count_values(array_column($anchors,'num'));
            foreach ($anchors as &$anchor) {
                if ($occurs[$anchor['num']]>1) {
                    $anchor['row']=null;
                }
            }
            unset($anchor);
            usort($anchors,fn($a,$b)=>$a['x']<=>$b['x']);
            $columns=[];
            foreach ($anchors as $a) {
                $last=count($columns)-1;
                if ($last<0 || abs($a['x']-$columns[$last]['x'])>$tolerance) {
                    $columns[]=['x'=>$a['x'],'anchors'=>[$a]];
                } else {
                    $columns[$last]['anchors'][]=$a;
                }
            }
            foreach ($columns as &$column) {
                usort($column['anchors'],fn($a,$b)=>$a['y']<=>$b['y']);
            }
            unset($column);
            foreach ($page->getElementsByTagName('image') as $img) {
                $x=(float)$img->getAttribute('left');$y=(float)$img->getAttribute('top');
                $w=(float)$img->getAttribute('width');$h=(float)$img->getAttribute('height');
                // Covers, full-page backgrounds, narrow decorative strips and
                // the recurring tall watermark are not question illustrations.
                if ($w<$width*.035 || $h<$height*.018 || $w>$width*.75 || $h>$height*.55) {
                    continue;
                }
                $candidates=[];
                foreach ($columns as $idx=>$column) {
                    $left=$column['x']-$tolerance;
                    $right=isset($columns[$idx+1])?$columns[$idx+1]['x']-$tolerance*.5:$width;
                    if ($x<$left || $x+$w>$right+2 || $y<0 || $y+$h>$height) {
                        continue;
                    }
                    $starts=$column['anchors'];
                    foreach ($starts as $j=>$start) {
                        $bottom=$starts[$j+1]['y']??$height;
                        if ($start['row']!==null && $y>=$start['y'] && $y+$h<=$bottom+2) {
                            $target='description';
                            // If a displayed option marker precedes the image in
                            // this question's bounds, suggest that option editor.
                            $lastY=$start['y'];
                            foreach ($texts as $t) {
                                if ($t['x']<$left || $t['x']>=$right || $t['y']<$start['y'] || $t['y']>=$y || $t['y']<$lastY) {
                                    continue;
                                }
                                if (preg_match('/^(?:\(([A-L])\)|([A-L])[.)])\s*/',$t['text'],$k)) {
                                    $letter=$k[1]?:($k[2]??'');
                                    $target='option_'.strtolower($letter);
                                    $lastY=$t['y'];
                                }
                            }
                            $candidates[]=['row'=>$start['row'],'target'=>$target,'src'=>$img->getAttribute('src')];
                        }
                    }
                }
                if (count($candidates)===1) {
                    $out[]=$candidates[0];
                }
            }
        }
        return $out;
    }
}
