<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\LLMsController;

Route::middleware('webauth')->group(function () {
    Route::get('/', [LLMsController::class, 'get']);
});
