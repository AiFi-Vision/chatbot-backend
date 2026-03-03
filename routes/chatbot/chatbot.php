<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Chatbot\ChattingController;
use App\Http\Controllers\Chatbot\ProjectsController;

Route::middleware('chatbotauth')->group(function () {
    Route::get('/chatting/response', [ChattingController::class, 'response']);
    Route::get('/style', [ProjectsController::class, 'getStyleByAPIKey']);
});
