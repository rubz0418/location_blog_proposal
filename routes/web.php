<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('home'))->name('home');
Route::get('/about', [DashboardController::class, 'about'])->name('about');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');

Route::middleware('auth')->group(function () {
    Route::get('/blogs/create', [BlogController::class, 'create'])->name('blogs.create');
    Route::post('/blogs', [BlogController::class, 'store'])->name('blogs.store');
    Route::get('/blogs/{post}/edit', [BlogController::class, 'edit'])->name('blogs.edit');
    Route::put('/blogs/{post}', [BlogController::class, 'update'])->name('blogs.update');
    Route::delete('/blogs/{post}', [BlogController::class, 'destroy'])->name('blogs.destroy');
    Route::post('/blogs/{post}/ratings', [BlogController::class, 'rate'])->name('blogs.rate');
    Route::post('/blogs/{post}/comments', [BlogController::class, 'comment'])->name('blogs.comment');

    Route::get('/dashboard', [DashboardController::class, 'user'])->name('user.dashboard');
    Route::get('/manage-blogs', [DashboardController::class, 'manage'])->name('user.manage');
    Route::get('/profile', [DashboardController::class, 'profile'])->name('user.profile');
    Route::post('/profile/photo', [DashboardController::class, 'updateProfilePhoto'])->name('user.profile.photo');
});

Route::get('/blogs/{post}', [BlogController::class, 'show'])
    ->whereNumber('post')
    ->name('blogs.show');

Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/register', [AdminController::class, 'showRegister'])->name('admin.register');
    Route::post('/register', [AdminController::class, 'register'])->name('admin.register.store');
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/users/{user}/posts', [AdminController::class, 'userPosts'])->name('admin.user.posts');
    Route::get('/posts', [AdminController::class, 'posts'])->name('admin.posts');
});
