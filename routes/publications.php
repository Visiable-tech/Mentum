<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicationController as P;
Route::get('/blog',[\App\Http\Controllers\MentumBlogController::class,'index'])->name('publication.blog');
Route::get('/blog/{slug}',[\App\Http\Controllers\MentumBlogController::class,'article'])->name('publication.article');
Route::get('/gallery',[P::class,'gallery'])->name('publication.gallery');
Route::get('/gallery/{slug}',[P::class,'album'])->name('publication.album');
Route::prefix('admin/publications')->middleware(['auth','can:cms.manage'])->group(function(){
    Route::get('/{kind}',[P::class,'admin'])->name('publication.admin'); Route::post('/{kind}/category',[P::class,'category'])->name('publication.category'); Route::post('/{kind}/save/{id?}',[P::class,'save'])->name('publication.save'); Route::delete('/{kind}/{id}',[P::class,'delete'])->name('publication.delete'); Route::delete('/gallery/items/{id}',[P::class,'deleteItem'])->name('publication.item.delete');
}
);


Route::prefix('admin/blogs')->middleware(['auth','can:cms.manage'])->group(function () {
    Route::get('/', [\App\Http\Controllers\BlogAdminController::class,'index'])->name('blog.admin.index');
    Route::get('/create', [\App\Http\Controllers\BlogAdminController::class,'form'])->name('blog.admin.create');
    Route::get('/categories', [\App\Http\Controllers\BlogAdminController::class,'categoryIndex'])->name('blog.admin.categories');
    Route::post('/categories/{id?}', [\App\Http\Controllers\BlogAdminController::class,'categorySave'])->name('blog.admin.category.save');
    Route::delete('/categories/{id}', [\App\Http\Controllers\BlogAdminController::class,'categoryDelete'])->name('blog.admin.category.delete');
    Route::get('/{id}/edit', [\App\Http\Controllers\BlogAdminController::class,'form'])->name('blog.admin.edit');
    Route::get('/{id}/preview', [\App\Http\Controllers\BlogAdminController::class,'preview'])->name('blog.admin.preview');
    Route::post('/save/{id?}', [\App\Http\Controllers\BlogAdminController::class,'save'])->name('blog.admin.save');
});
