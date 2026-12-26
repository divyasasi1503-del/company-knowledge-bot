<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DocumentHistoryController;
use App\Http\Controllers\EmailGeneratorController;
use App\Http\Controllers\ResumeAnalyzerController;
use App\Http\Controllers\ResumeHistoryController;


Route::get(
    '/',
    [DocumentController::class, 'index']
);

Route::post(
    '/upload-document',
    [DocumentController::class, 'upload']
);

Route::post(
    '/ask-question',
    [DocumentController::class, 'askQuestion']
);


// RAG Chat History
Route::get(
    '/chat-history',
    [DocumentHistoryController::class, 'index']
);



Route::get(
    '/email-generator',
    [EmailGeneratorController::class, 'index']
);

Route::post(
    '/generate-email',
    [EmailGeneratorController::class, 'generate']
)->name('email.generate');


// Email History
Route::get(
    '/email-history',
    [EmailGeneratorController::class, 'history']
)->name('email.history');

Route::delete(
    '/email-history/{id}',
    [EmailGeneratorController::class, 'deleteHistory']
)->name('email.history.delete');


Route::get(
    '/resume-analyzer',
    [ResumeAnalyzerController::class, 'index']
);

Route::post(
    '/analyze-resume',
    [ResumeAnalyzerController::class, 'analyze']
);


Route::get(
    '/resume-history',
    [ResumeHistoryController::class, 'index']
);

Route::get(
    '/resume-history/{id}',
    [ResumeHistoryController::class, 'show']
);

Route::delete(
    '/resume-history/{id}',
    [ResumeHistoryController::class, 'destroy']
);