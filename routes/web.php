<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruDashboardController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ScoreController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AchievementController;

Route::view('/', 'landing')->name('landing');
Route::get('/beranda', [PageController::class, 'home'])->name('home');

Route::view('/design-preview', 'design-preview')->name('design.preview');
Route::get('/materi', [PageController::class, 'materi'])->name('materi');
Route::get('/materi/evaluasi', [PageController::class, 'materiEvaluasi'])->name('materi.evaluasi');
Route::get('/materi/{key}', [PageController::class, 'materiDetail'])->name('materi.detail');
Route::get('/simulasi', [PageController::class, 'simulasi'])->name('simulasi');
Route::get('/misi', [PageController::class, 'misi'])->name('misi');
Route::get('/perbandingan', [PageController::class, 'perbandingan'])->name('perbandingan');
Route::get('/kuis', [PageController::class, 'kuis'])->name('kuis');
Route::get('/leaderboard', [ScoreController::class, 'leaderboard'])->name('leaderboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ScoreController::class, 'dashboard'])->name('dashboard');
    Route::get('/pencapaian', [AchievementController::class, 'index'])->name('achievements.index');
    Route::post('/score', [ScoreController::class, 'store'])->name('score.store');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');
});