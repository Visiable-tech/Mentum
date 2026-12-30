<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClassroomProgramController;
use App\Http\Controllers\ClassroomProgramAdminController;

Route::get('/classroom',[ClassroomProgramController::class,'index'])->name('classroom.index');
Route::permanentRedirect('/classroom.php','/classroom');
Route::get('/classroom/registration',[ClassroomProgramController::class,'registration'])->name('classroom.registration');
Route::post('/classroom/registration/quote',[ClassroomProgramController::class,'quote'])->middleware('throttle:20,1')->name('classroom.quote');
Route::post('/classroom/registration',[ClassroomProgramController::class,'register'])->middleware('throttle:5,1')->name('classroom.register');
Route::post('/classroom/{batch}/enquiry',[ClassroomProgramController::class,'enquire'])->middleware('throttle:10,1')->name('classroom.enquire');
Route::get('/classroom/{batch}',[ClassroomProgramController::class,'detail'])->name('classroom.batch');
Route::prefix('admin/courses')->middleware(['auth','can:courses.manage','can:leads.view'])->group(function(){
    Route::get('/registrations',[ClassroomProgramAdminController::class,'registrations'])->name('courses.registrations');
    Route::post('/registrations/{id}',[ClassroomProgramAdminController::class,'registrationStatus'])->whereNumber('id')->name('courses.registration.status');
});
