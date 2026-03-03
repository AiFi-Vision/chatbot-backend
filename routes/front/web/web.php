<?php

use Illuminate\Support\Facades\Route;

Route::group([], function () {
    Route::get('/', function () {
        return redirect('/user');
    });
    Route::group(['prefix' => 'user'], __DIR__.'/user.php');
});
