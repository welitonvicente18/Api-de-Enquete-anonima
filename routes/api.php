<?php

use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\PollController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\VoteController;
use Illuminate\Support\Facades\Route;

// Poll
Route::post('/poll/create', [PollController::class, 'create']);
Route::get('/poll/{pollId}', [PollController::class, 'show']);
Route::post('/poll/{pollId}/update', [PollController::class, 'update']);

// Result
Route::get('poll/{pollid}/result', ResultController::class);

// Insets participant
Route::post('/participant/{pollId}/create', ParticipantController::class);

// Vote
Route::post('/vote/{pollId}/token', VoteController::class);
