<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
/*
|--------------------------------------------------------------------------
| Public website routes
|--------------------------------------------------------------------------
*/
$catalog = fn () => DB::table('batches')->where('active', true) ->pluck('content', 'slug')->map(fn ($value) => json_decode($value, true))->all();
foreach (['' => 'index', 'about' => 'about', 'contact' => 'contact', 'msat' => 'msat', 'know-scholarship' => 'know-scholarship', 'classroom' => 'classroom'] as $url => $page) {
    Route::get('/'.$url, function () use ($page, $catalog) {
        return view('site.'.$page, ['catalogData' => $catalog()]);
    }
    );
    Route::permanentRedirect('/'.($url ?: 'index').'.php', '/'.$url);
}
Route::get('/classroom/{batch}', function (string $batch) use ($catalog) {
    $data = $catalog(); abort_unless(isset($data[$batch]), 404); return view('site.batch-details', ['catalogData' => $data, 'batchSlug' => $batch]);
}
)->name('classroom.batch');
Route::get('/batch-details.php', function (Request $request) use ($catalog) {
    $batch = $request->query('batch'); abort_unless(is_string($batch) && isset($catalog()[$batch]), 404); return redirect()->route('classroom.batch', ['batch' => $batch], 301);
}
);
Route::permanentRedirect('/howrah-centre.php', '/classroom');
foreach (['11th-jee' => 'jee-11', '12th-jee' => 'jee-12', '11th-neet' => 'neet-11'] as $old => $batch) {
    Route::permanentRedirect('/'.$old.'.php', '/classroom/'.$batch);
}
foreach (['jee-courses', 'neet-courses', 'board-courses', 'foundation-cbse', 'foundation-icse', 'foundation-offline', '12th-pass-jee', '12th-neet', '12th-pass-neet'] as $old) {
    Route::permanentRedirect('/'.$old.'.php', '/classroom');
}
Route::post('/enquiry',function(Request $r){
    $r->merge(['std_name'=>$r->input('std_name',$r->input('f_name'))]); $d=$r->validate(['std_name'=>'required|string|max:150','std_ph'=>'required|string|regex:/^[+0-9 ()-]{7,20}$/','std_email'=>'nullable|email|max:190','std_class'=>'nullable|string|max:100','std_course'=>'nullable|string|max:200','message'=>'nullable|string|max:3000','page_url'=>'nullable|string|max:255']); DB::table('leads')->insert(['name'=>$d['std_name'],'mobile'=>$d['std_ph'],'email'=>$d['std_email']??null,'student_class'=>$d['std_class']??null,'course'=>$d['std_course']??null,'message'=>$d['message']??null,'source_page'=>$d['page_url']??null,'created_at'=>now(),'updated_at'=>now()]); return back()->with('success','Thank you. Our team will contact you.');
}
)->middleware('throttle:10,1')->name('enquiry');
Route::get('/admin/login',fn()=>view('admin.login'))->middleware('guest')->name('login');
Route::post('/admin/login',function(Request $r){
    $d=$r->validate(['email'=>'required|email','password'=>'required|string']);if(!Auth::attempt($d)) return back()->withErrors(['email'=>'Invalid credentials']);$r->session()->regenerate();return redirect('/admin');
}
)->middleware(['guest','throttle:5,1']);
Route::post('/admin/logout',function(Request $r){
    Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect('/admin/login');
}
)->middleware('auth');
Route::prefix('admin')->middleware('auth')->group(function(){
    Route::get('/',function(){
        abort_unless(auth()->user()->can('dashboard.view'),403);return view('admin.dashboard',['counts'=>['Active batches'=>DB::table('batches')->where('active',1)->count(),'Admission enquiries'=>auth()->user()->can('leads.view')?DB::table('leads')->count():null,'Team members'=>auth()->user()->can('users.manage')?User::count():null]]);
    }
    )->name('dashboard'); Route::get('/users',function(){
        abort_unless(auth()->user()->can('users.manage'),403);return view('admin.users',['users'=>User::with('roles')->paginate(20),'roles'=>Role::where('name','!=','Super Admin')->get()]);
    }
    ); Route::post('/users',function(Request $r){
        abort_unless(auth()->user()->can('users.manage'),403);$d=$r->validate(['name'=>'required|string|max:150','email'=>'required|email|unique:users,email','password'=>'required|string|min:12','role'=>'required|in:Counsellor,Content Editor,SEO Manager']);DB::transaction(function()use($d){
            $u=User::create($d);$u->assignRole($d['role']);
        }
        );return back()->with('success','User created');
    }
    ); Route::get('/leads',function(){
        abort_unless(auth()->user()->can('leads.view'),403);return view('admin.records',['heading'=>'Admission enquiries','rows'=>DB::table('leads')->latest()->paginate(25),'columns'=>['name','mobile','course','created_at']]);
    }
    ); Route::get('/batches',function(){
        abort_unless(auth()->user()->can('courses.view'),403);return redirect()->route('courses.index');
    }
    );
}
);
require __DIR__.'/cms.php';
require __DIR__.'/analytics.php';
require __DIR__.'/publications.php';


require __DIR__.'/courses.php';

require __DIR__.'/page-cms.php';

require __DIR__.'/examinations.php';
