<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiDocsController;

Route::get('/', function () {
    return view('api.docs');
});

Route::get('/api/docs', [ApiDocsController::class, 'showHtml'])->name('api.docs');
Route::get('/api/docs/json', [ApiDocsController::class, 'showJson'])->name('api.docs.json');

