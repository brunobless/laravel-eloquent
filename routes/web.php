<?php

use Illuminate\Support\Facades\Route;

Route::resource('/posts/{post}/comments', \App\Http\Controllers\CommentController::class);
Route::resource('/posts', \App\Http\Controllers\PostController::class);
// Route::resource('/comments', \App\Http\Controllers\CommentController::class);

Route::get('/', function () {
    return view('welcome');
});
