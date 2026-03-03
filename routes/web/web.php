<?php

use Illuminate\Support\Facades\Route;

Route::group([], function () {
    Route::group(['prefix' => 'auth'], __DIR__.'/auth.php');
    Route::group(['prefix' => 'projects'], __DIR__.'/projects.php');
    Route::group(['prefix' => 'documents'], __DIR__.'/documents.php');
    Route::group(['prefix' => 'llms'], __DIR__.'/llms.php');
    Route::group(['prefix' => 'embeddings'], __DIR__.'/embeddings.php');
    Route::group(['prefix' => 'styles'], __DIR__.'/styles.php');
    Route::group(['prefix' => 'history'], __DIR__ . '/history.php');
});
