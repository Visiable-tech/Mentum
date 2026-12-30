const test=require('node:test'), assert=require('node:assert/strict'),fs=require('node:fs'),path=require('node:path');
const base=path.resolve(__dirname,'../..'),read=f=>fs.readFileSync(path.join(base,f),'utf8');
test('one content schema drives admin labels, media rules and public page',()=>{
    const schema=read('app/Support/ClassroomPageContent.php');
    const admin=read('resources/views/admin/classroom-programs/form.blade.php');
    const fields=read('resources/views/admin/classroom-programs/page-fields.blade.php');
    const pages=['detail','rows','feature-section','fees','enquiry'].map(f=>read('resources/views/site/classroom-programs/'+f+'.blade.php')).join('\n');
    const controller=read('app/Http/Controllers/ClassroomProgramAdminController.php');
    assert.match(fields,/ClassroomPageContent::GROUPS\[\$group\]/);
    assert.match(fields,/\{\{ \$key \}\}_upload/);
    assert.match(admin,/enctype="multipart\/form-data"/);
    assert.match(admin,/page_v2_complete/);
    assert.match(controller,/Pages::IMAGE_ALTS/);
    for(const key of ['hero_alt','hero_mobile_alt','scholarship_alt','scholarship_url','planner_url','page_intro','description_title','enquiry_submit_label','hero_accent','app_features','fees_title']) {
        assert.ok(schema.includes(key),key);assert.ok(pages.includes(key),key);
    }
    assert.match(pages,/\$item\['alt'\]/);
    assert.match(pages,/\$pr\[\$key\.'_alt'\]/);
    assert.match(controller,/mimes:pdf|max:15360/);
    assert.match(controller,/BlogHtml::clean/);
});
test('replacement checks legacy archive before dropping only old profile table',()=>{
    const migration=read('database/migrations/2026_12_26_100000_replace_classroom_program_page_structure.php');
    assert.ok(migration.indexOf('Archive verification failed')<migration.indexOf("Schema::drop('classroom_program_profiles')"));
    assert.match(migration,/legacy_content/);
    assert.doesNotMatch(migration,/Schema::drop\(['"](?:batches|classroom_fee_options|classroom_registrations|classroom_batch_dates|classroom_coupons)['"]\)/);
    for(const f of ['app/Support/ClassroomPrograms.php','app/Http/Controllers/ClassroomProgramAdminController.php','app/Http/Controllers/ClassroomProgramController.php']) assert.doesNotMatch(read(f),/classroom_program_profiles/);
});
test('counselling form uses shared leads system and state is saved',()=>{
    const controller=read('app/Http/Controllers/ClassroomProgramController.php'),form=read('resources/views/site/classroom-programs/enquiry.blade.php'),routes=read('routes/classroom-programs.php');
    assert.match(routes,/classroom\.enquire/);
    assert.match(form,/route\('classroom.enquire'/);
    assert.match(controller,/DB::table\('leads'\)->insert/);
    assert.match(controller,/'State: '\.\$d\['std_state'\]/);
});
