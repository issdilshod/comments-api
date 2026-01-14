<?php

use Illuminate\Support\Facades\Route;

Route::apiResource('news', NewsController::class)->only(['store', 'show']);
Route::apiResource('videos', VideoPostController::class)->only(['store', 'show']);

Route::apiResource('comments', CommentController::class);
