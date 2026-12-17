<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExamFoundationController as E;
use App\Http\Controllers\ExamStudentPortalController as S;
Route::prefix('admin/examinations')->middleware(['auth','can:exam.manage'])->group(function(){
 Route::get('/',[E::class,'dashboard']);
 Route::get('/master/{kind}',[E::class,'master']); Route::post('/master/{kind}',[E::class,'saveMaster']); Route::post('/master/{kind}/{id}',[E::class,'saveMaster'])->whereNumber('id');
 Route::get('/students',[E::class,'students']); Route::get('/students/create',[E::class,'studentForm']); Route::get('/students/{id}/edit',[E::class,'studentForm']); Route::post('/students/save/{id?}',[E::class,'saveStudent'])->whereNumber('id'); Route::post('/students/import',[E::class,'import']);
});
Route::prefix('student')->group(function(){
 Route::get('/login',[S::class,'login']); Route::post('/login',[S::class,'authenticate'])->middleware('throttle:5,1');
 Route::middleware(\App\Http\Middleware\ExamStudentAccess::class)->group(function(){Route::get('/dashboard',[S::class,'dashboard']);Route::get('/profile',[S::class,'profile']);Route::get('/password',[S::class,'password']);Route::post('/password',[S::class,'changePassword']);Route::post('/logout',[S::class,'logout']);});
});
require __DIR__.'/exam-builder.php';
require __DIR__.'/exam-delivery.php';
require __DIR__.'/exam-results.php';

require __DIR__.'/exam-import.php';
