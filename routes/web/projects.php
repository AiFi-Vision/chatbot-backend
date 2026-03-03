<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\ProjectsController;

Route::middleware('webauth')->group(function () {
    Route::get('/', [ProjectsController::class, 'get']);
    Route::post('/', [ProjectsController::class, 'post']);
    Route::delete('/', [ProjectsController::class, 'delete']);
});
Route::middleware('webauth:/web/projects/{id}')->get('/{id}', [ProjectsController::class, 'getById']);
Route::middleware('webauth:/web/projects/{id}/style')->get('/{id}/style', [ProjectsController::class, 'getStyleById']);
