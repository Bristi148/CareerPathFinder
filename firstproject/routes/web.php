<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CvBuilderController;
use App\Http\Controllers\ProfileAnalyzerController_Bristi;
use App\Http\Controllers\RoadmapController_Bristi;
use App\Http\Controllers\InterviewController_Bristi;

// Maria Controllers
use App\Http\Controllers\AdminOpportunityController;
use App\Http\Controllers\AdminAnalyticsController;
use App\Http\Controllers\OpportunityController;
use App\Http\Controllers\NotificationController;

// Nusrat Controllers
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\ApplicationTrackerController;
use App\Http\Controllers\DocumentVaultController;
use App\Http\Controllers\ProgressAssistantController;
use App\Http\Controllers\DeadlinePlannerController;

// Mahadiat Controllers
use App\Http\Controllers\OpportunityController_mahadiat;
use App\Http\Controllers\RecommendationController_mahadiat;
use App\Http\Controllers\SearchController_mahadiat;
use App\Http\Controllers\EligibilityController_mahadiat;
use App\Http\Controllers\GeoExplorerController_mahadiat;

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

    // Bristi Features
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

    // Maria Features
    Route::get('/opportunities', [OpportunityController::class, 'index'])->name('opportunities.index');
    Route::get('/opportunities/{id}', [OpportunityController::class, 'show'])->name('opportunities.show');
    Route::post('/opportunities/{id}/outcome', [OpportunityController::class, 'submitOutcome'])->name('opportunities.submitOutcome');
    Route::post('/opportunities/{id}/success-story', [OpportunityController::class, 'submitSuccessStory'])->name('opportunities.submitSuccessStory');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllRead');
    Route::post('/notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
    Route::post('/notifications/clear-all', [NotificationController::class, 'clearAll'])->name('notifications.clearAll');

    // Nusrat Features
    Route::get('/bookmarks', [BookmarkController::class, 'index'])->name('bookmarks.index');
    Route::post('/bookmarks/store/{opportunity}', [BookmarkController::class, 'store'])->name('bookmarks.store');
    Route::delete('/bookmarks/{collection}/{opportunity}', [BookmarkController::class, 'removeOpportunity'])->name('bookmarks.remove');
    Route::delete('/collections/{collection}/opportunities/{opportunity}', [BookmarkController::class, 'removeOpportunity'])->name('collections.removeOpportunity');
    Route::post('/collections', [BookmarkController::class, 'storeCollection'])->name('collections.store');
    Route::delete('/collections/{collection}', [BookmarkController::class, 'destroyCollection'])->name('collections.destroy');
    Route::post('/bookmarks/move-to-tracker/{opportunity}', [BookmarkController::class, 'moveToTracker'])->name('bookmarks.moveToTracker');

    Route::get('/applications/tracker', [ApplicationTrackerController::class, 'index'])->name('applications.tracker');
    Route::post('/applications/store', [ApplicationTrackerController::class, 'store'])->name('applications.store');
    Route::patch('/applications/{application}/status', [ApplicationTrackerController::class, 'updateStatus'])->name('applications.updateStatus');
    Route::delete('/applications/{application}', [ApplicationTrackerController::class, 'destroy'])->name('applications.destroy');

    Route::get('/documents', [DocumentVaultController::class, 'index'])->name('documents.index');
    Route::post('/documents', [DocumentVaultController::class, 'store'])->name('documents.store');
    Route::post('/documents/{document}/version', [DocumentVaultController::class, 'storeVersion'])->name('documents.storeVersion');

    Route::get('/progress-assistant', [ProgressAssistantController::class, 'index'])->name('progress-assistant.index');
    Route::get('/progress-assistant/{application}', [ProgressAssistantController::class, 'show'])->name('progress-assistant.show');

    Route::get('/deadline-planner', [DeadlinePlannerController::class, 'index'])->name('deadline-planner.index');
    Route::post('/deadline-planner/task', [DeadlinePlannerController::class, 'storeTask'])->name('deadline-planner.storeTask');
    Route::patch('/deadline-planner/task/{task}', [DeadlinePlannerController::class, 'toggleTask'])->name('deadline-planner.toggleTask');
    Route::delete('/deadline-planner/task/{task}', [DeadlinePlannerController::class, 'destroyTask'])->name('deadline-planner.destroyTask');

    // Mahadiat Features
    Route::get('/opportunities-mahadiat', [OpportunityController_mahadiat::class, 'index'])->name('opportunities-mahadiat.index');
    Route::get('/opportunities-mahadiat/{id}', [OpportunityController_mahadiat::class, 'show'])->name('opportunities-mahadiat.show');
    Route::get('/recommendations-mahadiat', [RecommendationController_mahadiat::class, 'index'])->name('recommendations-mahadiat.index');
    Route::get('/search-mahadiat', [SearchController_mahadiat::class, 'index'])->name('search-mahadiat.index');
    Route::get('/eligibility-mahadiat/{opportunityId?}', [EligibilityController_mahadiat::class, 'check'])->name('eligibility-mahadiat.check');
    Route::get('/geo-map-mahadiat', [GeoExplorerController_mahadiat::class, 'index'])->name('geo-map-mahadiat.index');
});

// Admin Panel (Maria)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('opportunities', AdminOpportunityController::class);
    Route::get('/analytics', [AdminAnalyticsController::class, 'index'])->name('analytics');
});
