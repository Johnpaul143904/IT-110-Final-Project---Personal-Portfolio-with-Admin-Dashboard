<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HobbyController;
use App\Http\Controllers\SkillController;

// Public Portfolio
Route::get('/', [PortfolioController::class, 'index'])
    ->name('home');

// Private Admin Dashboard
Route::middleware(['auth', 'verified', 'owner'])->group(function () {

    // Dashboard
    Route::inertia('/dashboard', 'Dashboard')
        ->name('dashboard');

    // Manage Home
    Route::get('/admin/home', [HomeController::class, 'index'])
    ->name('admin.home');

    Route::put('/admin/home', [HomeController::class, 'update'])
        ->name('admin.home.update');

    // Manage About Me
    Route::get('/admin/about', [AboutController::class, 'index'])
        ->name('admin.about');

    Route::put('/admin/about', [AboutController::class, 'update'])
        ->name('admin.about.update');
    
    // Manage Contact
    Route::get('/admin/contact', [ContactController::class, 'index'])
        ->name('admin.contact');

    Route::put('/admin/contact', [ContactController::class, 'update'])
        ->name('admin.contact.update');

    
    // Skills Management

    Route::get('/admin/skills', [SkillController::class, 'index'])
        ->name('admin.skills');

    Route::post('/admin/skills', [SkillController::class, 'store'])
        ->name('admin.skills.store');

    Route::put('/admin/skills/{skill}', [SkillController::class, 'update'])
        ->name('admin.skills.update');

    Route::delete('/admin/skills/{skill}', [SkillController::class, 'destroy'])
        ->name('admin.skills.destroy');
    ;

    // Manage Experience
    Route::inertia('/admin/experience', 'admin/Experience')
        ->name('admin.experience');

    // Manage Projects
    Route::get('/projects', [ProjectController::class, 'index'])
        ->name('projects.index');

    Route::post('/projects', [ProjectController::class, 'store'])
        ->name('projects.store');

    Route::put('/projects/{project}', [ProjectController::class, 'update'])
        ->name('projects.update');

    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])
        ->name('projects.destroy');

    // Manage Hobbies
    Route::post('/admin/hobbies', [HobbyController::class, 'store'])
        ->name('admin.hobbies.store');

    Route::put('/admin/hobbies/{hobby}', [HobbyController::class, 'update'])
        ->name('admin.hobbies.update');

    Route::delete('/admin/hobbies/{hobby}', [HobbyController::class, 'destroy'])
        ->name('admin.hobbies.destroy');
});

require __DIR__.'/settings.php';