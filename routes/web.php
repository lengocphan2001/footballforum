<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\ImageUploadController;
use Illuminate\Support\Facades\Route;

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Post Routes
Route::resource('posts', PostController::class);

// Comment Routes
Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store')->middleware('auth');
Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy')->middleware('auth');

// Like Routes
Route::post('/posts/{post}/likes/toggle', [LikeController::class, 'toggle'])->name('likes.toggle')->middleware('auth');

// Image Upload Route
Route::post('/upload-image', [ImageUploadController::class, 'upload'])->name('upload.image')->middleware('auth');

// Home redirect to posts
Route::get('/', function () {
    return redirect()->route('posts.index');
});
