<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClassroomProgramAdminController;
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('courses',[ClassroomProgramAdminController::class,'index'])->middleware('can:courses.view')->name('courses.index');
    Route::middleware('can:courses.manage')->group(function () {
        Route::get('courses/create',[ClassroomProgramAdminController::class,'form'])->name('courses.create');
        Route::get('courses/{id}/edit',[ClassroomProgramAdminController::class,'form'])->whereNumber('id')->name('courses.edit');
        Route::post('courses/save/{id?}',[ClassroomProgramAdminController::class,'save'])->name('courses.save');
        Route::delete('courses/{id}',[ClassroomProgramAdminController::class,'delete'])->whereNumber('id')->name('courses.delete');
    });
});
