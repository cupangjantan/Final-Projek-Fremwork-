<?php

use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ClassScheduleController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\PerkuliahanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
    
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/calendar', CalendarController::class)->name('calendar.index');
    Route::get('/perkuliahan', PerkuliahanController::class)->name('perkuliahan.index');
    Route::patch('/tasks/{task}/toggle', [PerkuliahanController::class, 'toggleTask'])->name('tasks.toggle');
    Route::patch('/reminders/{reminder}/read', [DashboardController::class, 'markReminderRead'])->name('reminders.read');
    Route::resource('courses', CourseController::class)->except(['show']);
    Route::resource('schedules', ClassScheduleController::class)->except(['show']);
    Route::resource('tasks', TaskController::class);
    Route::resource('organizations', OrganizationController::class)->except('show');
    Route::resource('events', EventController::class)->except('show');
});

Route::get('/fitur/{slug}', [\App\Http\Controllers\FiturController::class, 'show']);

require __DIR__.'/auth.php';