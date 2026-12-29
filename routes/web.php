<?php

use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\MoreController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::get('tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::get('finance', [FinanceController::class, 'index'])->name('finance.index');
    Route::get('departments', [DepartmentController::class, 'index'])->name('departments.index');
    Route::get('people', [PersonController::class, 'index'])->name('people.index');
    Route::get('more', [MoreController::class, 'index'])->name('more.index');
});

require __DIR__.'/settings.php';
