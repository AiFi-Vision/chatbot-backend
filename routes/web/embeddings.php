<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\EmbeddingsController;

Route::middleware('webauth')->group(function () {
    Route::get('/', [EmbeddingsController::class, 'get']);
});
