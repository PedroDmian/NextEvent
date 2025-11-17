<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\WelcomeController;

use App\Http\Controllers\UsersController;
use App\Http\Controllers\ActivitiesController;
use App\Http\Controllers\EventsController;

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('users', [UsersController::class, 'index'])->name('users');
    Route::delete('users/{id}', [UsersController::class, 'destroy'])->name('users.destroy');
    Route::get('users/create', [UsersController::class, 'create'])->name('users.create');
    Route::post('users', [UsersController::class, 'store'])->name('users.store');

    Route::get('activities', [ActivitiesController::class, 'index'])->name('activities');
    Route::get('activities/create', [ActivitiesController::class, 'create'])->name('activities.create');
    Route::get('activities/edit/{id}', [ActivitiesController::class, 'edit'])->name('activities.edit');
    Route::post('activities', [ActivitiesController::class, 'store'])->name('activities.store');
    Route::delete('activities/{id}', [ActivitiesController::class, 'destroy'])->name('activities.destroy');

    Route::get('events', [EventsController::class, 'index'])->name('events');
    Route::get('events/create', [EventsController::class, 'create'])->name('events.create');
    Route::get('events/edit/{id}', [EventsController::class, 'edit'])->name('events.edit');
    Route::post('events', [EventsController::class, 'store'])->name('events.store');
    Route::delete('events/{id}', [EventsController::class, 'destroy'])->name('events.destroy');
});

require __DIR__.'/auth.php';
