<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CvBuilderController;
use App\Http\Controllers\ProfileAnalyzerController_Bristi;
use App\Http\Controllers\RoadmapController_Bristi;
use App\Http\Controllers\OpportunityController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\ApplicationTrackerController;
use App\Http\Controllers\DocumentVaultController;
use App\Http\Controllers\ProgressAssistantController;
use App\Http\Controllers\DeadlinePlannerController;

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

    // AI CV Builder & Collaborator Tools
    Route::get('/cv-builder', [CvBuilderController::class, 'show'])->name('cv-builder.show');
    Route::post('/cv-builder/answer', [CvBuilderController::class, 'answer'])->name('cv-builder.answer');
    Route::post('/cv-builder/restart', [CvBuilderController::class, 'restart'])->name('cv-builder.restart');
    Route::get('/cv-builder/preview', [CvBuilderController::class, 'preview'])->name('cv-builder.preview');
    Route::get('/cv-builder/download', [CvBuilderController::class, 'download'])->name('cv-builder.download');
    Route::get('/profile-analyzer', [ProfileAnalyzerController_Bristi::class, 'show'])->name('profile-analyzer-bristi.show');
    Route::get('/roadmap', [RoadmapController_Bristi::class, 'show'])->name('roadmap-bristi.show');
    Route::post('/roadmap/add-step', [RoadmapController_Bristi::class, 'addStep'])->name('roadmap-bristi.addStep');

    // Explore Opportunities
    Route::get('/opportunities', [OpportunityController::class, 'index'])->name('opportunities.index');
    Route::get('/opportunities/{opportunity}', [OpportunityController::class, 'show'])->name('opportunities.show');

    // Feature 11: Bookmark and Collections
    Route::get('/bookmarks', [BookmarkController::class, 'index'])->name('bookmarks.index');
    Route::post('/opportunities/{opportunity}/bookmark', [BookmarkController::class, 'store'])->name('bookmarks.store');
    Route::post('/opportunities/{opportunity}/move-to-tracker', [BookmarkController::class, 'moveToTracker'])->name('bookmarks.moveToTracker');
    Route::post('/collections', [BookmarkController::class, 'storeCollection'])->name('collections.store');
    Route::delete('/collections/{collection}/opportunities/{opportunity}', [BookmarkController::class, 'removeOpportunity'])->name('collections.removeOpportunity');
    Route::delete('/collections/{collection}', [BookmarkController::class, 'destroyCollection'])->name('collections.destroy');

    // Feature 12: Application Tracker (Kanban Board)
    Route::get('/applications/tracker', [ApplicationTrackerController::class, 'index'])->name('applications.tracker');
    Route::post('/applications', [ApplicationTrackerController::class, 'store'])->name('applications.store');
    Route::patch('/applications/{application}/status', [ApplicationTrackerController::class, 'updateStatus'])->name('applications.updateStatus');
    Route::delete('/applications/{application}', [ApplicationTrackerController::class, 'destroy'])->name('applications.destroy');

    // Feature 13: Document Vault with Version History
    Route::get('/documents', [DocumentVaultController::class, 'index'])->name('documents.index');
    Route::post('/documents', [DocumentVaultController::class, 'store'])->name('documents.store');
    Route::post('/documents/{document}/upload-version', [DocumentVaultController::class, 'uploadNewVersion'])->name('documents.uploadVersion');
    Route::delete('/documents/{document}', [DocumentVaultController::class, 'destroy'])->name('documents.destroy');

    // Feature 14: Application Progress Assistant
    Route::get('/progress-assistant', [ProgressAssistantController::class, 'index'])->name('progress-assistant.index');
    Route::get('/progress-assistant/{application}', [ProgressAssistantController::class, 'show'])->name('progress-assistant.show');

    // Feature 15: Deadline Buffer Planner
    Route::get('/deadline-planner', [DeadlinePlannerController::class, 'index'])->name('deadline-planner.index');
    Route::post('/deadline-planner/tasks', [DeadlinePlannerController::class, 'storeTask'])->name('deadline-planner.storeTask');
    Route::patch('/deadline-planner/tasks/{task}/toggle', [DeadlinePlannerController::class, 'toggleTask'])->name('deadline-planner.toggleTask');
    Route::delete('/deadline-planner/tasks/{task}', [DeadlinePlannerController::class, 'destroyTask'])->name('deadline-planner.destroyTask');
});
