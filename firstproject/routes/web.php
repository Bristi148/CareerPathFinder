<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CvBuilderController;
use App\Http\Controllers\ProfileAnalyzerController_Bristi;
use App\Http\Controllers\RoadmapController_Bristi;
use App\Http\Controllers\InterviewController_Bristi;

// Root: send logged-in users to their dashboard, everyone else to login
Route::get('/', function () {
    return redirect(auth()->check() ? route('dashboard') : route('login'));
});

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/education', [ProfileController::class, 'addEducation'])->name('profile.addEducation');
    Route::post('/profile/skill', [ProfileController::class, 'addSkill'])->name('profile.addSkill');
    Route::post('/profile/work-experience', [ProfileController::class, 'addWorkExperience'])->name('profile.addWorkExperience');

    Route::get('/cv-builder', [CvBuilderController::class, 'show'])->name('cv-builder.show');
    Route::post('/cv-builder', [CvBuilderController::class, 'store'])->name('cv-builder.store');
    Route::post('/cv-builder/parse-text', [CvBuilderController::class, 'parseText'])->name('cv-builder.parseText');
    Route::post('/cv-builder/restart', [CvBuilderController::class, 'restart'])->name('cv-builder.restart');
    Route::get('/cv-builder/preview', [CvBuilderController::class, 'preview'])->name('cv-builder.preview');
    Route::get('/cv-builder/download', [CvBuilderController::class, 'download'])->name('cv-builder.download');

    Route::get('/profile-analyzer', [ProfileAnalyzerController_Bristi::class, 'show'])->name('profile-analyzer-bristi.show');
    Route::post('/profile-analyzer/goal-fit', [ProfileAnalyzerController_Bristi::class, 'analyzeGoalFit'])->name('profile-analyzer-bristi.goalFit');
    Route::post('/profile-analyzer/job-match', [ProfileAnalyzerController_Bristi::class, 'matchJobDescription'])->name('profile-analyzer-bristi.jobMatch');
    Route::post('/profile-analyzer/audit-social', [ProfileAnalyzerController_Bristi::class, 'auditSocialProfile'])->name('profile-analyzer-bristi.auditSocial');

    Route::get('/roadmap', [RoadmapController_Bristi::class, 'show'])->name('roadmap-bristi.show');
    Route::post('/roadmap/generate', [RoadmapController_Bristi::class, 'generate'])->name('roadmap-bristi.generate');
    Route::post('/roadmap/reassess', [RoadmapController_Bristi::class, 'reassess'])->name('roadmap-bristi.reassess');
    Route::patch('/roadmap/step/{id}', [RoadmapController_Bristi::class, 'toggleStep'])->name('roadmap-bristi.toggle');
    Route::post('/roadmap/add-step', [RoadmapController_Bristi::class, 'addStep'])->name('roadmap-bristi.addStep');

    Route::get('/interview', [InterviewController_Bristi::class, 'index'])->name('interview-bristi.index');
    Route::post('/interview/start', [InterviewController_Bristi::class, 'start'])->name('interview-bristi.start');
    Route::post('/interview/answer', [InterviewController_Bristi::class, 'answer'])->name('interview-bristi.answer');
    Route::post('/interview/reset', [InterviewController_Bristi::class, 'reset'])->name('interview-bristi.reset');
});
