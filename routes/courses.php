<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('courses',[CourseController::class,'index'])->middleware('can:courses.view')->name('courses.index');
    Route::middleware('can:courses.manage')->group(function () {
        Route::get('courses/create',[CourseController::class,'form'])->name('courses.create');
        Route::get('courses/{id}/edit',[CourseController::class,'form'])->whereNumber('id')->name('courses.edit');
        Route::post('courses/save/{id?}',[CourseController::class,'save'])->name('courses.save');
        Route::delete('courses/{id}',[CourseController::class,'delete'])->whereNumber('id')->name('courses.delete');
    });
});
