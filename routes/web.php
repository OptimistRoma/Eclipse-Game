<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CabinetController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Manage\ArticleController as ManageArticleController;
use App\Http\Controllers\Manage\CategoryController as ManageCategoryController;
use App\Http\Controllers\Manage\DashboardController;
use App\Http\Controllers\Manage\ProposalController as ManageProposalController;
use App\Http\Controllers\Manage\UserController as ManageUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

// Публичная часть издания.
Route::get('/', HomeController::class)->name('home');
Route::get('/search', SearchController::class)->name('search');
Route::get('/category/{category}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/cabinet', CabinetController::class)->name('cabinet');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/proposals', [ProposalController::class, 'store'])->name('proposals.store');
    Route::post('/proposals/{proposal}/vote', [ProposalController::class, 'vote'])->name('proposals.vote');
    Route::post('/articles/{article}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});

// Общая часть редакции: статьи доступны редактору и администратору.
Route::prefix('manage')->name('manage.')->middleware('role:editor,admin')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('articles', ManageArticleController::class)->except(['show', 'destroy']);
});

// Управление справочниками, людьми и модерацией — только администратору.
Route::prefix('manage')->name('manage.')->middleware('role:admin')->group(function () {
    Route::delete('/articles/{article}', [ManageArticleController::class, 'destroy'])->name('articles.destroy');
    Route::resource('categories', ManageCategoryController::class)->except(['show']);
    Route::resource('users', ManageUserController::class)->except(['show']);
    Route::get('/proposals', [ManageProposalController::class, 'index'])->name('proposals.index');
    Route::patch('/proposals/{proposal}', [ManageProposalController::class, 'update'])->name('proposals.update');
});
