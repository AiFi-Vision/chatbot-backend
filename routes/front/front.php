<?php

use Illuminate\Support\Facades\Route;

Route::group([], function () {
    Route::group([], __DIR__.'/web/web.php');
    Route::group(['prefix' => '_chatbot'], __DIR__.'/chatbot/chatbot.php');
});
