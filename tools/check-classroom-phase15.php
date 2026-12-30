<?php
// Read-only database verification. Run from the Mentum project root after migrate.
require dirname(__DIR__).'/vendor/autoload.php';
$app=require dirname(__DIR__).'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
$tables=['batches','classroom_page_contents','classroom_fee_options','classroom_batch_dates','classroom_coupons','classroom_registrations','leads'];
$ok=true;
foreach($tables as $table){
    if(!Schema::hasTable($table)){echo "MISSING: $table\n";$ok=false;continue;}
    echo "$table: ".DB::table($table)->count()." rows\n";
}
if(Schema::hasTable('classroom_program_profiles')){
    echo "Old classroom profile table still exists; migration is not complete.\n";$ok=false;
}else echo "Old classroom_program_profiles table: removed\n";
if(Schema::hasTable('batches')&&Schema::hasTable('classroom_page_contents')){
    $missing=DB::table('batches')->leftJoin('classroom_page_contents','batches.id','=','classroom_page_contents.batch_id')->whereNull('classroom_page_contents.batch_id')->count();
    echo "Programmes without saved V2 content: $missing (fallback defaults are available)\n";
    echo "Archived legacy profiles: ".DB::table('classroom_page_contents')->whereNotNull('legacy_content')->count()."\n";
}
echo $ok?"Phase 15 structure present.\n":"Check migrations and backups before continuing.\n";
exit($ok?0:1);
