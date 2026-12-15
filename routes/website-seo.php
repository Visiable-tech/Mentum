<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebsiteSeoController as S;
Route::get('/sitemap.xml',[S::class,'sitemap']);
Route::get('/robots.txt',[S::class,'robots']);
Route::prefix('admin/website-seo')->middleware(['auth','can:cms.manage'])->group(function(){
 Route::get('/',[S::class,'index'])->name('website-seo.index');
 Route::post('/redirects',[S::class,'save'])->name('website-seo.save');
 Route::delete('/redirects/{id}',[S::class,'delete'])->name('website-seo.delete');
});

Route::fallback(fn()=>abort(404));
