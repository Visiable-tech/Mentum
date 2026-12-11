<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\CmsController;
Route::prefix('admin')->middleware(['auth','can:cms.manage'])->group(function(){
    Route::get('cms/{kind}',[CmsController::class,'index'])->name('cms.index'); Route::post('cms/{kind}/{id?}',[CmsController::class,'save'])->name('cms.save'); Route::delete('cms/{kind}/{id}',[CmsController::class,'delete'])->name('cms.delete');
}
);
Route::prefix('admin')->middleware(['auth','can:courses.manage'])->group(function(){
    Route::get('batch-editor',fn()=>redirect()->route('courses.index'))->name('cms.batches'); Route::post('batch-editor/{id?}',[CmsController::class,'batchSave'])->name('cms.batch.save');
}
);
Route::get('/pages/{slug}',function($slug){
    $entry=DB::table('cms_entries')->where('kind','pages')->where('slug',$slug)->where('active',true)->first();abort_unless($entry,404);return view('site.cms-page',compact('entry'));
}
);

