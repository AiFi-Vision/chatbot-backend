<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return redirect('/user/auth/signin');
});

Route::middleware('webauth')->group(function () {
    Route::get('/auth/signin', function () {
        return view('web.user.pages.signin');
    });
    Route::get('/auth/signup', function () {
        return view('web.user.pages.signup');
    });
    Route::get('/projects', function () {
        return view('web.user.pages.projects', ['title' => 'Projects']);
    });
    Route::get('/documents', function () {
        return view('web.user.pages.documents', ['title' => 'Documents']);
    });
    Route::get('/test', function () {
        return view('web.user.pages.test', ['title' => 'Documents']);
    });
    Route::get('/history', function () {
        return view('web.user.pages.history', ['title' => 'History']);
    });
    Route::get('/stats', function () {
        return view('web.user.pages.stats', ['title' => 'Stats']);
    });
    Route::get('/deployment', function () {
        return view('web.user.pages.deployment', ['title' => 'Documents']);
    });
});
