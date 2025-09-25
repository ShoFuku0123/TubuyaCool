<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\AuthController;

// TOPページ（タイムライン）
Route::get('/', [PostController::class, 'index'])->name('home');

// 認証関連
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 投稿関連
Route::middleware('auth')->group(function () {
    Route::get('/post/create', [PostController::class, 'create'])->name('post.create');
    Route::post('/post', [PostController::class, 'store'])->name('post.store');
    Route::delete('/post/{post}', [PostController::class, 'destroy'])->name('post.destroy');
    
    // Like機能
    Route::post('/like/{post}', [LikeController::class, 'store'])->name('like.store');
    Route::delete('/like/{post}', [LikeController::class, 'destroy'])->name('like.destroy');
    
    // ユーザー関連
    Route::get('/user/{user}', [UserController::class, 'show'])->name('user.show');
    Route::get('/mypage', [UserController::class, 'mypage'])->name('mypage');
    Route::post('/user/avatar', [UserController::class, 'updateAvatar'])->name('user.updateAvatar');
    Route::post('/favorite/{user}', [UserController::class, 'toggleFavorite'])->name(name: 'favorite.toggle');
    Route::post('/block/{user}', [UserController::class, 'toggleBlock'])->name('block.toggle');
});