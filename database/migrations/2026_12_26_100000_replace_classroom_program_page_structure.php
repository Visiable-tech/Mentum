<?php

use App\Support\ClassroomPageContent as Pages;
use App\Support\ClassroomPrograms as Programs;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // MySQL DDL can implicitly commit. Keep the old table until ALL its rows are copied and verified.
        if (!Schema::hasTable('classroom_page_contents')) {
            Schema::create('classroom_page_contents',function(Blueprint $t){
                $t->foreignId('batch_id')->primary()->constrained('batches')->cascadeOnDelete();
                $t->json('content');
                $t->json('legacy_content')->nullable();
                $t->timestamps();
            });
        }
        $hasLegacy=Schema::hasTable('classroom_program_profiles');
        DB::table('batches')->orderBy('id')->chunkById(100,function($rows) use($hasLegacy){
            foreach($rows as $row) {
                if(DB::table('classroom_page_contents')->where('batch_id',$row->id)->exists()) continue;
                $old=$hasLegacy?DB::table('classroom_program_profiles')->where('batch_id',$row->id)->first():null;
                $legacy=$old?json_decode($old->content,true,512,JSON_THROW_ON_ERROR):[];
                if(!is_array($legacy)) throw new RuntimeException('Invalid legacy classroom content for batch '.$row->id);
                $content=Pages::fromLegacy(Programs::fromRow($row),$legacy);
                DB::table('classroom_page_contents')->insert([
                    'batch_id'=>$row->id,'content'=>json_encode($content,JSON_THROW_ON_ERROR|JSON_INVALID_UTF8_SUBSTITUTE),
                    'legacy_content'=>$old?$old->content:null,
                    'created_at'=>$old->created_at??now(),'updated_at'=>now()
                ]);
            }
        });
        if($hasLegacy) {
            $missing=DB::table('classroom_program_profiles as old')->leftJoin('classroom_page_contents as new','new.batch_id','=','old.batch_id')
                ->whereNull('new.legacy_content')->count();
            if($missing) throw new RuntimeException('Legacy classroom content was not fully archived; old table retained.');
            DB::table('classroom_program_profiles')->orderBy('batch_id')->chunkById(100,function($rows){
                foreach($rows as $row) {
                    $archived=DB::table('classroom_page_contents')->where('batch_id',$row->batch_id)->value('legacy_content');
                    if(json_decode($archived??'null',true)!==json_decode($row->content,true)) {
                        throw new RuntimeException('Archive verification failed for classroom batch '.$row->batch_id);
                    }
                }
            },'batch_id');
            Schema::drop('classroom_program_profiles');
        }
    }

    public function down(): void {
        // Restore legacy data first. Leave a standalone V2 snapshot table for lossless recovery.
        if(!Schema::hasTable('classroom_program_profiles')) {
            Schema::create('classroom_program_profiles',function(Blueprint $t){
                $t->foreignId('batch_id')->primary()->constrained('batches')->cascadeOnDelete();
                $t->json('content'); $t->timestamps();
            });
        }
        if(!Schema::hasTable('classroom_page_contents')) return;
        DB::table('classroom_page_contents')->orderBy('batch_id')->chunkById(100,function($rows){
            foreach($rows as $row) {
                $content=$row->legacy_content??json_encode(Pages::legacyFromV2(json_decode($row->content,true,512,JSON_THROW_ON_ERROR)),JSON_THROW_ON_ERROR);
                DB::table('classroom_program_profiles')->updateOrInsert(['batch_id'=>$row->batch_id],['content'=>$content,'created_at'=>$row->created_at,'updated_at'=>now()]);
            }
        },'batch_id');
        // Detached snapshot avoids FK name collisions when this migration is applied again.
        $backup='classroom_page_contents_rollback_'.date('YmdHis').'_'.bin2hex(random_bytes(2));
        Schema::create($backup,function(Blueprint $t){
            $t->unsignedBigInteger('batch_id')->primary(); $t->json('content'); $t->json('legacy_content')->nullable(); $t->timestamps();
        });
        DB::table('classroom_page_contents')->orderBy('batch_id')->chunkById(100,function($rows) use($backup){
            foreach($rows as $row) DB::table($backup)->insert((array)$row);
        },'batch_id');
        if(DB::table($backup)->count()!==DB::table('classroom_page_contents')->count()) throw new RuntimeException('V2 backup incomplete; current content retained.');
        Schema::drop('classroom_page_contents');
    }
};
