<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentResultController as Results;
Route::get('/results',[Results::class,'publicIndex'])->name('results.public');
Route::prefix('admin/student-results')->middleware(['auth','can:cms.manage'])->name('results.admin.')->group(function(){
 Route::get('/',[Results::class,'index'])->name('index');
 Route::get('/create',[Results::class,'create'])->name('create');
 Route::post('/',[Results::class,'save'])->name('store');
 Route::get('/{id}/edit',[Results::class,'edit'])->whereNumber('id')->name('edit');
 Route::put('/{id}',[Results::class,'save'])->whereNumber('id')->name('update');
 Route::delete('/{id}',[Results::class,'destroy'])->whereNumber('id')->name('destroy');
});
