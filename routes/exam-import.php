<?php

use App\Http\Controllers\ExamQuestionImportController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/examinations/question-import')->name('exam.import.')->middleware(['auth','can:exam.manage'])->group(function () {
    Route::get('/',[ExamQuestionImportController::class,'index'])->name('index');
    Route::get('/template.csv',[ExamQuestionImportController::class,'template'])->name('csv');
    Route::get('/template.xlsx',[ExamQuestionImportController::class,'excelTemplate'])->name('xlsx');
    Route::get('/source/{token}/page/{page}',[ExamQuestionImportController::class,'sourcePage'])
        ->where('token','[a-f0-9-]{36}')->whereNumber('page')->middleware('throttle:30,1')->name('source-page');
    Route::post('/preview',[ExamQuestionImportController::class,'preview'])->middleware('throttle:15,1')->name('preview');
    Route::post('/commit',[ExamQuestionImportController::class,'commit'])->middleware('throttle:15,1')->name('commit');
});
