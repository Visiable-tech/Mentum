<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageCmsController;
Route::prefix('admin/page-management')->middleware(['auth','can:cms.manage'])->group(function(){
 Route::get('/',[PageCmsController::class,'index'])->name('pagecms.index');
 Route::get('/{page}',[PageCmsController::class,'edit'])->name('pagecms.edit');
 Route::post('/{page}',[PageCmsController::class,'save'])->name('pagecms.save');
});

require __DIR__.'/results.php';

require __DIR__.'/website-seo.php';

Route::middleware(['auth','can:cms.manage'])->group(function(){
 Route::get('/admin/website-global',[\App\Http\Controllers\WebsiteGlobalController::class,'edit'])->name('website-global.edit');
 Route::post('/admin/website-global',[\App\Http\Controllers\WebsiteGlobalController::class,'save'])->name('website-global.save');
});
