<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\AdminController;

Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::post('/contact', [PortfolioController::class, 'storeMessage'])->name('contact.store');

// Admin Routes
Route::group(['prefix' => 'admin'], function () {
    Route::get('/login', [AdminController::class, 'loginForm'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login'])->name('admin.login.post');
    Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');

    Route::group(['middleware' => 'auth'], function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');

        // Projects
        Route::group(['prefix' => 'projects'], function() {
            Route::get('/', [AdminController::class, 'projects'])->name('admin.projects');
            Route::post('/', [AdminController::class, 'storeProject'])->name('admin.projects.store');
            Route::put('/{id}', [AdminController::class, 'updateProject'])->name('admin.projects.update');
            Route::delete('/{id}', [AdminController::class, 'deleteProject'])->name('admin.projects.delete');
        });

        // Skills
        Route::group(['prefix' => 'skills'], function() {
            Route::get('/', [AdminController::class, 'skills'])->name('admin.skills');
            Route::post('/', [AdminController::class, 'storeSkill'])->name('admin.skills.store');
            Route::put('/{id}', [AdminController::class, 'updateSkill'])->name('admin.skills.update');
            Route::delete('/{id}', [AdminController::class, 'deleteSkill'])->name('admin.skills.delete');
        });

        // Experiences
        Route::group(['prefix' => 'experiences'], function() {
            Route::get('/', [AdminController::class, 'experiences'])->name('admin.experiences');
            Route::post('/', [AdminController::class, 'storeExperience'])->name('admin.experiences.store');
            Route::put('/{id}', [AdminController::class, 'updateExperience'])->name('admin.experiences.update');
            Route::delete('/{id}', [AdminController::class, 'deleteExperience'])->name('admin.experiences.delete');
        });

        // Education
        Route::group(['prefix' => 'education'], function() {
            Route::get('/', [AdminController::class, 'education'])->name('admin.education');
            Route::post('/', [AdminController::class, 'storeEducation'])->name('admin.education.store');
            Route::put('/{id}', [AdminController::class, 'updateEducation'])->name('admin.education.update');
            Route::delete('/{id}', [AdminController::class, 'deleteEducation'])->name('admin.education.delete');
        });

        // Messages
        Route::group(['prefix' => 'messages'], function() {
            Route::get('/', [AdminController::class, 'messages'])->name('admin.messages');
            Route::post('/{id}/read', [AdminController::class, 'markMessageAsRead'])->name('admin.messages.read');
        });

        // Settings
        Route::get('/settings', [AdminController::class, 'settings'])->name('admin.settings');
        Route::post('/settings', [AdminController::class, 'updateSettings'])->name('admin.settings.update');
    });
});
