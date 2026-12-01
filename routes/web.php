<?php

use App\Http\Controllers\Admin\GroupController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\SalleController;
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', CalendarController::class)->name('dashboard');

    Route::resource('courses', CourseController::class)->except(['index', 'show']);

    Route::middleware('can:manage-groups')->prefix('admin/groups')->name('admin.groups')->group(function () {
        Route::get('/', [GroupController::class, 'index']);
        Route::post('/', [GroupController::class, 'store'])->name('.store');
        Route::get('{group}/edit', [GroupController::class, 'edit'])->name('.edit');
        Route::put('{group}', [GroupController::class, 'update'])->name('.update');
        Route::delete('{group}', [GroupController::class, 'destroy'])->name('.destroy');
    });

    Route::middleware(['can:manage-salles'])->prefix('admin/salles')->name('admin.salle.')->group(function () {
        Route::post('{salle}/close', [SalleController::class, 'close'])->name('close');
        Route::post('{salle}/open', [SalleController::class, 'open'])->name('open');
    });

    Route::post('/salles', [SalleController::class, 'store'])
        ->middleware(['auth', 'verified', 'can:manage-salles'])
        ->name('salle.store');
});

require __DIR__.'/settings.php';
