<?php

use App\Http\Controllers\Api\SettingsController;
use App\Http\Controllers\Api\VoterController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\VoteController;
use App\Http\Controllers\Api\WinnerController;

Route::prefix('settings')->name('settings.')->group(function () {
    Route::get('/frontend', [SettingsController::class, 'frontend'])->name('frontend');
    Route::get('/voting-status', [SettingsController::class, 'checkVotingStatus'])->name('voting-status');
    Route::get('/system-status', [SettingsController::class, 'systemStatus'])->name('system-status');
});

Route::middleware('api.token')->group(function () {

    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('categories/{categoryId}/nominees', [CategoryController::class, 'getNominees']);
    Route::get('/category/{id}', [CategoryController::class, 'show']);

    Route::get('/voters', [VoterController::class, 'index'])->name('voters.index');

    Route::post('/vote', [VoteController::class, 'store']);
    Route::get('/votes', [VoteController::class, 'showVotes']);


    Route::get('/winners', [WinnerController::class, 'index'])->name('winners.index');
});
