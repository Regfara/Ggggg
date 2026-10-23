<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Главная — все опубликованные статьи
Route::get('/', [ArticleController::class, 'index'])->name('home');

// Категория — по умолчанию «Технологии», можно открыть любую: /category/medicine
Route::get('/category/{slug?}', [ArticleController::class, 'category'])->name('category');

// Админ — пока только вёрстка
Route::get('/admin', [ArticleController::class, 'admin'])->name('admin');

// Регистрация и вход — только для гостей
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Только для авторизованных пользователей
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Журналист — создание и редактирование статей
    Route::get('/journalist', [ArticleController::class, 'create'])->name('journalist');
    Route::post('/journalist', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('/journalist/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/journalist/{article}', [ArticleController::class, 'update'])->name('articles.update');
});
