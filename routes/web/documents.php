<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\DocumentsController;

Route::middleware('webauth')->group(function () {
    Route::get('/', [DocumentsController::class, 'get']);
    Route::post('/', [DocumentsController::class, 'post']);
    Route::delete('/', [DocumentsController::class, 'delete']);
});
Route::middleware('webauth:/web/documents/{id}/download')->get('/{id}/download', [DocumentsController::class, 'download']);
