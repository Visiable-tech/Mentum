<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicationController as P;
Route::get('/blog',[P::class,'blog'])->name('publication.blog');
Route::get('/blog/{slug}',[P::class,'article'])->name('publication.article');
Route::get('/gallery',[P::class,'gallery'])->name('publication.gallery');
Route::get('/gallery/{slug}',[P::class,'album'])->name('publication.album');
Route::prefix('admin/publications')->middleware(['auth','can:cms.manage'])->group(function(){
    Route::get('/{kind}',[P::class,'admin'])->name('publication.admin'); Route::post('/{kind}/category',[P::class,'category'])->name('publication.category'); Route::post('/{kind}/save/{id?}',[P::class,'save'])->name('publication.save'); Route::delete('/{kind}/{id}',[P::class,'delete'])->name('publication.delete'); Route::delete('/gallery/items/{id}',[P::class,'deleteItem'])->name('publication.item.delete');
}
);

