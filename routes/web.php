<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HobbyController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContactLinkController;

// Public Portfolio
Route::get('/', [PortfolioController::class, 'index'])
    ->name('home');

// Public contact message submission
Route::post('/contact/messages', [
    ContactMessageController::class,
    'store'
])
    ->middleware('throttle:5,1')
    ->name('contact.messages.store');

// Private Admin Dashboard
Route::middleware(['auth', 'verified', 'owner'])->group(function () {

    // Dashboard
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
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

    // Education & Experience Management

    Route::get('/admin/experience', [ExperienceController::class, 'index'])
        ->name('admin.experience');

    Route::post('/admin/experience', [ExperienceController::class, 'store'])
        ->name('admin.experience.store');

    Route::put('/admin/experience/{experience}', [ExperienceController::class, 'update'])
        ->name('admin.experience.update');

    Route::delete('/admin/experience/{experience}', [ExperienceController::class, 'destroy'])
        ->name('admin.experience.destroy');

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

    // Contact Message Management

    Route::get('/admin/messages', [
        ContactMessageController::class,
        'index'
    ])->name('admin.messages');

    Route::patch('/admin/messages/{contactMessage}/read', [
        ContactMessageController::class,
        'markAsRead'
    ])->name('admin.messages.read');

    Route::patch('/admin/messages/{contactMessage}/unread', [
        ContactMessageController::class,
        'markAsUnread'
    ])->name('admin.messages.unread');

    Route::delete('/admin/messages/{contactMessage}', [
        ContactMessageController::class,
        'destroy'
    ])->name('admin.messages.destroy');

    // Contact Links Management

    Route::post('/admin/contact-links', [ContactLinkController::class, 'store'])
        ->name('admin.contact-links.store');

    Route::put('/admin/contact-links/{contactLink}', [ContactLinkController::class, 'update'])
        ->name('admin.contact-links.update');

    Route::delete('/admin/contact-links/{contactLink}', [ContactLinkController::class, 'destroy'])
        ->name('admin.contact-links.destroy');
});

require __DIR__.'/settings.php';