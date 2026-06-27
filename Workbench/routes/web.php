<?php

use Illuminate\Support\Facades\Route;
use Rakutentech\LaravelRequestDocs\Controllers\LaravelRequestDocsController;

Route::get('/', function () {
    return view('welcome');
});
Route::prefix('docs-api')->group(function () {
    Route::get('/api', [LaravelRequestDocsController::class, 'api']);
    Route::get('/config', [LaravelRequestDocsController::class, 'config']);
});