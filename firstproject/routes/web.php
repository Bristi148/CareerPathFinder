<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CvBuilderController;
use App\Http\Controllers\ProfileAnalyzerController_Bristi;
use App\Http\Controllers\RoadmapController_Bristi;

// Root: send logged-in users to their dashboard, everyone else to login
Route::get('/', function () {
    return redirect(auth()->check() ? route('dashboard') : route('login'));
});

// Guest-only routes
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Requires login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/education', [ProfileController::class, 'addEducation'])->name('profile.addEducation');
    Route::post('/profile/skill', [ProfileController::class, 'addSkill'])->name('profile.addSkill');
    Route::post('/profile/work-experience', [ProfileController::class, 'addWorkExperience'])->name('profile.addWorkExperience');

    // AI CV Builder
    Route::get('/cv-builder', [CvBuilderController::class, 'show'])->name('cv-builder.show');
    Route::post('/cv-builder/answer', [CvBuilderController::class, 'answer'])->name('cv-builder.answer');
    Route::post('/cv-builder/restart', [CvBuilderController::class, 'restart'])->name('cv-builder.restart');
    Route::get('/cv-builder/preview', [CvBuilderController::class, 'preview'])->name('cv-builder.preview');
    Route::get('/cv-builder/download', [CvBuilderController::class, 'download'])->name('cv-builder.download');
    Route::get('/profile-analyzer', [ProfileAnalyzerController_Bristi::class, 'show'])->name('profile-analyzer-bristi.show');

    Route::get('/roadmap', [RoadmapController_Bristi::class, 'show'])->name('roadmap-bristi.show');
    Route::post('/roadmap/add-step', [RoadmapController_Bristi::class, 'addStep'])->name('roadmap-bristi.addStep');
});
