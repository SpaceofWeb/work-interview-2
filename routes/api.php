<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\VideoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('news', NewsController::class)->only('index', 'show', 'store');
Route::apiResource('videos', VideoController::class)->only('index', 'show', 'store');
Route::apiResource('comments', CommentController::class)->only('store', 'update', 'destroy');
