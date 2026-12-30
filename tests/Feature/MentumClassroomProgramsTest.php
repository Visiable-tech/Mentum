<?php

namespace Tests\Feature;

use App\Support\ClassroomPrograms;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MentumClassroomProgramsTest extends TestCase
{
    use RefreshDatabase;

    private function batch(string $slug='classroom-test-a',bool $active=true): int {
        return DB::table('batches')->insertGetId(['slug'=>$slug,'content'=>json_encode(['title'=>'Test programme','exam'=>'NEET','class'=>'11','duration'=>'2 years']),'active'=>$active,'created_at'=>now(),'updated_at'=>now()]);
    }
    private function fee(int $batch,bool $approved=true): int {
        return DB::table('classroom_fee_options')->insertGetId(['batch_id'=>$batch,'label'=>'Test fee','admission_paise'=>100000,'tuition_paise'=>900000,'registration_paise'=>50000,'approved'=>$approved,'created_at'=>now(),'updated_at'=>now()]);
    }
    private function details(int $id): array {
        return ['batch_id'=>$id,'student_name'=>'Test Student','mobile'=>'9876543210','board'=>'CBSE','medium'=>'English','state'=>'West Bengal','city'=>'Howrah','consent'=>'1'];
    }

    public function test_fee_visibility_persistence_and_batch_date_retention(): void {
        $id=$this->batch();
        $oldFee=$this->fee($id,false);
        DB::table('classroom_batch_dates')->insert([
            'batch_id'=>$id,'starts_on'=>'2029-01-01','label'=>'Previously saved date',
            'active'=>true,'created_at'=>now(),'updated_at'=>now()
        ]);
        $payload=[
            'slug'=>'classroom-test-a','title'=>'Test programme','exam'=>'NEET','class'=>'11',
            'active'=>'1','fee_rows_complete'=>'1','page_v2_complete'=>'1','fee_notes'=>'Example terms',
            'fees'=>[
                ['id'=>$oldFee,'label'=>'1 Year','admission'=>'15000','tuition'=>'110000','registration'=>'0','approved'=>'1'],
                ['label'=>'Private draft option','admission'=>'30000','tuition'=>'210000','registration'=>'0','approved'=>'0'],
            ],
        ];
        $request=\Illuminate\Http\Request::create('/admin/courses/save/'.$id,'POST',$payload);
        $response=app(\App\Http\Controllers\ClassroomProgramAdminController::class)->save($request,$id);
        $this->assertSame(route('courses.index'),$response->getTargetUrl());
        $this->assertDatabaseHas('classroom_fee_options',['id'=>$oldFee,'batch_id'=>$id,'approved'=>true,'admission_paise'=>1500000,'tuition_paise'=>11000000]);
        $this->assertCount(2,ClassroomPrograms::fees($id,false));
        $published=ClassroomPrograms::fees($id);
        $this->assertCount(1,$published);
        $this->assertSame(12500000,ClassroomPrograms::total($published->first()));
        $this->assertSame('₹1,25,000',ClassroomPrograms::money(12500000));
        $this->assertSame('₹1,25,000.05',ClassroomPrograms::money(12500005));
        $this->assertDatabaseHas('classroom_batch_dates',['batch_id'=>$id,'label'=>'Previously saved date']);
        $html=view('site.classroom-programs.fees',[
            'fees'=>$published,'pr'=>ClassroomPrograms::find('classroom-test-a')
        ])->render();
        $this->assertStringContainsString('1 Year',$html);
        $this->assertStringContainsString('₹1,25,000',$html);
        $this->assertStringContainsString('Example terms',$html);
        $this->assertStringNotContainsString('Private draft option',$html);
        $this->assertStringNotContainsString('Registration fee',$html);
        $this->assertStringNotContainsString('Previously saved date',$html);
    }

    public function test_v2_schema_and_legacy_content_mapping(): void {
        $this->assertTrue(\Illuminate\Support\Facades\Schema::hasTable('classroom_page_contents'));
        $this->assertFalse(\Illuminate\Support\Facades\Schema::hasTable('classroom_program_profiles'));
        $id=$this->batch();
        $row=DB::table('batches')->where('id',$id)->first();
        $p=\App\Support\ClassroomPageContent::fromLegacy(ClassroomPrograms::fromRow($row),[
            'hero_image'=>'/storage/publications/old.jpg','description'=>'<p>Old overview</p>',
            'highlights'=>[['Old title','Old text','/storage/publications/old-item.jpg']],
            'planner'=>[['Existing planner item','Existing text']],
            'results'=>[['Old result','Not public']], 'faqs'=>[['Old FAQ','Not public']],
        ]);
        $this->assertSame('/storage/publications/old.jpg',$p['hero_image']);
        $this->assertFalse($p['hero_show_text']);
        $this->assertSame('Old title',$p['highlights'][0]['alt']);
        $this->assertSame('Existing planner item',$p['planner'][0]['title']);
        $this->assertArrayNotHasKey('results',$p);
        $this->assertArrayNotHasKey('faqs',$p);
    }

    public function test_v2_dynamic_media_and_content_and_existing_lead_workflow(): void {
        $id=$this->batch();
        \Illuminate\Support\Facades\Storage::fake('public');
        $payload=[
            'slug'=>'classroom-test-a','title'=>'Test programme','exam'=>'NEET','class'=>'11','active'=>'1',
            'page_v2_complete'=>'1','fee_rows_complete'=>'1','dates_complete'=>'1',
            'page_title'=>'Custom page heading','description'=>'<p>Custom description</p><script>evil()</script>',
            'hero_alt'=>'Custom banner alt','hero_prefix'=>'NEET','hero_accent'=>'Custom batch',
            'highlights'=>[['title'=>'Editable highlight','text'=>'<p>Editable body</p>','image'=>'/storage/custom.jpg','alt'=>'Custom row alt']],
            'planner'=>[['title'=>'Custom planner','text'=>'Approved details']],
            'app_features'=>[['title'=>'Learning feature','text'=>'Custom app details']],
            'scholarship_url'=>'/msat','scholarship_button_label'=>'Apply for MSAT',
            'dates'=>[['label'=>'Future batch','starts_on'=>'2099-01-01','active'=>'1']],
        ];
        $file=\Illuminate\Http\UploadedFile::fake()->createWithContent('hero.png',base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAIAAAACCAIAAAD91JpzAAAAEElEQVR4nGP4P4EBiBggFAAvrgY9ZskdcQAAAABJRU5ErkJggg=='));
        $request=\Illuminate\Http\Request::create('/admin/courses/save/'.$id,'POST',$payload,[],['hero_image_upload'=>$file]);
        app(\App\Http\Controllers\ClassroomProgramAdminController::class)->save($request,$id);
        $p=ClassroomPrograms::find('classroom-test-a');
        $this->assertSame('Custom page heading',$p['page_title']);
        $this->assertSame('Custom banner alt',$p['hero_alt']);
        $this->assertStringStartsWith('/storage/publications/',$p['hero_image']);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists(substr($p['hero_image'],strlen('/storage/')));
        $this->assertSame('Custom row alt',$p['highlights'][0]['alt']);
        $this->assertSame('Learning feature',$p['app_features'][0]['title']);
        $this->assertStringNotContainsString('<script>',$p['description']);
        $this->assertDatabaseHas('classroom_batch_dates',['batch_id'=>$id,'label'=>'Future batch','active'=>true]);
        $this->post(route('classroom.enquire','classroom-test-a'),[
            'std_name'=>'Counselling Test','std_ph'=>'9876543210','std_email'=>'test@example.test',
            'std_class'=>'11','batch_id'=>$id,'std_state'=>'West Bengal'
        ])->assertRedirect(route('classroom.batch','classroom-test-a'));
        $this->assertDatabaseHas('leads',['name'=>'Counselling Test','course'=>'Test programme','student_class'=>'11','message'=>'State: West Bengal']);
    }

    public function test_image_alt_required_on_update(): void {
        $id=$this->batch();
        $request=\Illuminate\Http\Request::create('/admin/courses/save/'.$id,'POST',[
            'slug'=>'classroom-test-a','title'=>'Test programme','exam'=>'NEET','class'=>'11','active'=>'1',
            'fee_rows_complete'=>'1','page_v2_complete'=>'1','hero_image'=>'/storage/test.jpg','hero_alt'=>'',
        ]);
        try {
            app(\App\Http\Controllers\ClassroomProgramAdminController::class)->save($request,$id);
            $this->fail('Missing alt text was accepted.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->assertArrayHasKey('hero_alt',$e->errors());
        }
        $this->assertDatabaseMissing('classroom_page_contents',['batch_id'=>$id]);
    }

    public function test_registration_without_approved_fees_is_pending(): void {
        $id=$this->batch();
        $this->fee($id,false);
        $this->post(route('classroom.register'),$this->details($id))->assertRedirect(route('classroom.registration'))->assertSessionHas('registration_reference');
        $this->assertDatabaseHas('classroom_registrations',['batch_id'=>$id,'status'=>'pending','fee_snapshot'=>null]);
        $this->assertCount(0,ClassroomPrograms::fees($id));
    }

    public function test_registration_with_approved_fees_does_not_require_fee_selection(): void {
        $id=$this->batch();
        $this->fee($id);
        $this->post(route('classroom.register'),$this->details($id))
            ->assertRedirect(route('classroom.registration'))->assertSessionHas('registration_reference');
        $this->assertDatabaseHas('classroom_registrations',['batch_id'=>$id,'status'=>'pending','fee_snapshot'=>null]);
        $this->assertCount(1,ClassroomPrograms::fees($id));
    }

    public function test_coupon_without_fee_is_rejected(): void {
        $id=$this->batch();
        $this->fee($id);
        $this->postJson(route('classroom.register'),$this->details($id)+['coupon'=>'TEST100'])
            ->assertUnprocessable()->assertJsonValidationErrors('coupon');
        $this->assertDatabaseMissing('classroom_registrations',['batch_id'=>$id]);
    }

    public function test_registration_recomputes_amount_and_coupon_server_side(): void {
        $id=$this->batch();$fee=$this->fee($id);
        DB::table('classroom_coupons')->insert(['batch_id'=>$id,'code'=>'TEST100','discount_paise'=>10000,'active'=>true,'created_at'=>now(),'updated_at'=>now()]);
        $this->post(route('classroom.register'),$this->details($id)+['fee_id'=>$fee,'coupon'=>'test100','total_paise'=>1])->assertRedirect(route('classroom.registration'));
        $snapshot=json_decode(DB::table('classroom_registrations')->where('batch_id',$id)->value('fee_snapshot'),true);
        $this->assertSame(1040000,$snapshot['total_paise']);
        $this->assertSame('TEST100',$snapshot['coupon']);
    }

    public function test_other_programme_fee_and_unapproved_fee_are_rejected(): void {
        $id=$this->batch();$other=$this->batch('classroom-test-b');$otherFee=$this->fee($other);$unapproved=$this->fee($id,false);
        foreach([$otherFee,$unapproved] as $fee) $this->postJson(route('classroom.register'),$this->details($id)+['fee_id'=>$fee])->assertUnprocessable()->assertJsonValidationErrors('fee_id');
        $this->assertDatabaseMissing('classroom_registrations',['batch_id'=>$id]);
    }

    public function test_registration_for_archived_programme_is_rejected(): void {
        $id=$this->batch('classroom-test-a',false);
        $this->postJson(route('classroom.register'),$this->details($id))->assertUnprocessable()->assertJsonValidationErrors('batch_id');
    }

    public function test_registration_and_admin_routes_are_distinct_and_admin_is_protected(): void {
        $this->assertSame('/classroom/registration',parse_url(route('classroom.registration'),PHP_URL_PATH));
        $this->get(route('courses.registrations'))->assertRedirect();
        $this->assertNull(ClassroomPrograms::safeUrl('javascript:alert(1)'));
        $this->assertNull(ClassroomPrograms::safeUrl('//external.example/image'));
    }
}
