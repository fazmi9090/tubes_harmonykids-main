<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Forum\Controllers\ForumController;
use App\Modules\Forum\Controllers\ForumLikeController;
use App\Modules\Forum\Controllers\ForumCommentController;

Route::middleware('auth:sanctum')->group(function () {
    // FEED
    Route::get('forum', [ForumController::class, 'index']);
    Route::get('forum/mine', [ForumController::class, 'mine']);

    // POSTING (wali saja, cek di controller)
    Route::post('forum', [ForumController::class, 'store']);
    Route::delete('forum/{id}', [ForumController::class, 'destroy']);

    // LIKE (wali saja)
    Route::post('forum/{post}/like', [ForumLikeController::class, 'toggle']);

    // COMMENTS (GET boleh semua login, POST wali saja)
    Route::get('forum/{post}/comments', [ForumCommentController::class, 'index']);
    Route::post('forum/{post}/comments', [ForumCommentController::class, 'store']);
});
