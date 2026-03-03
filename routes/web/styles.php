<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\StylesController;

Route::middleware('webauth')->group(function () {
    Route::post('/', [StylesController::class, 'post']);
});
