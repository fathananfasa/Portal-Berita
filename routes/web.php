<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CommentController as AdminCommentController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LoginController as AdminLoginController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/kategori/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/artikel/{article:slug}', [ArticleController::class, 'show'])->scopeBindings()->name('articles.show');

// routes/web.php
Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('home');

Route::middleware('auth')->group(function () {
    Route::post('/artikel/{article:slug}/komentar', [CommentController::class, 'store'])
        ->scopeBindings()
        ->name('comments.store');
    Route::post('/komentar/{comment}/balas', [CommentController::class, 'reply'])
        ->name('comments.reply');
    Route::post('/komentar/{comment}/suka', [CommentController::class, 'like'])
        ->name('comments.like');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('guest')->group(function () {
    Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
    Route::get('/auth/google/verify', [GoogleController::class, 'verify'])->name('google.verify');
    Route::post('/auth/google/verify', [GoogleController::class, 'verifyStore'])->name('google.verify.store');
});

Route::get('/admin/login', [AdminLoginController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'store'])->name('admin.login.store');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('articles', AdminArticleController::class)->except(['show']);
    Route::post('/articles/{article}/publish', [AdminArticleController::class, 'publish'])->name('articles.publish');
    Route::get('/komentar', [AdminCommentController::class, 'index'])->name('comments.index');
    Route::patch('/komentar/{comment}/hide', [AdminCommentController::class, 'hide'])->name('comments.hide');
    Route::delete('/komentar/{comment}', [AdminCommentController::class, 'destroy'])->name('comments.destroy');
});

require __DIR__.'/auth.php';
