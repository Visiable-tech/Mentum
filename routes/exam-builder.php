<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExamBuilderController as C;
Route::prefix('admin/examinations')->middleware(['auth','can:exam.manage'])->group(function(){
 Route::get("question-bank-data",[C::class,"bankData"]);
 Route::get('questions',[C::class,'questions']); Route::get('questions/create',[C::class,'question']); Route::get('questions/{id}/edit',[C::class,'question'])->whereNumber('id'); Route::post('questions/save/{id?}',[C::class,'saveQuestion'])->whereNumber('id'); Route::post('questions/{id}/duplicate',[C::class,'duplicate'])->whereNumber('id');
 Route::get('tests',[C::class,'tests']); Route::get('tests/create',[C::class,'paper']); Route::get('tests/{id}/edit',[C::class,'paper'])->whereNumber('id'); Route::post('tests/save/{id?}',[C::class,'savePaper'])->whereNumber('id'); Route::get('tests/{id}/preview',[C::class,'preview'])->whereNumber('id'); Route::post('editor-image',[C::class,'image']); Route::get('editor-image/{file}',[C::class,'showImage'])->where('file','[a-f0-9-]+\.(png|jpg|webp)');
});
