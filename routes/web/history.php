<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\HistoryController;
use App\Http\Controllers\Web\ChannelsController;

Route::middleware('webauth')->group(function () {
    Route::get('/statistic', [HistoryController::class, 'getStatistic']);
    Route::get('/channels', [ChannelsController::class, 'get']);
});
Route::middleware('webauth:/web/history/channels/{projectId}/{sessionId}')->get('/channels/{projectId}/{sessionId}', [ChannelsController::class, 'getChannelById']);
Route::middleware('webauth:/web/history/channels/{projectId}/{sessionId}/messages')->get('/channels/{projectId}/{sessionId}/messages', [ChannelsController::class, 'getMessagesById']);
