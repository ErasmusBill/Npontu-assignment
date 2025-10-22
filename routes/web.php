<?php

use App\Http\Controllers\ActivityController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('activities.index');
});

Route::get('/dashboard', function () {
    return redirect()->route('activities.index');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');
    Route::get('/activities/create', [ActivityController::class, 'create'])->name('activities.create');
    Route::post('/activities', [ActivityController::class, 'store'])->name('activities.store');
    Route::post('/activities/{activity}/update-status', [ActivityController::class, 'updateStatus'])->name('activities.updateStatus');
    Route::delete('/activities/{activity}', [ActivityController::class, 'destroy'])->name('activities.destroy');
    
    Route::get('/daily-view', [ActivityController::class, 'dailyView'])->name('activities.daily-view');
    Route::get('/daily-view/{date}', [ActivityController::class, 'dailyView'])->name('activities.daily-view.date');
    
    Route::get('/reports', [ActivityController::class, 'reports'])->name('activities.reports');
});

require __DIR__.'/auth.php';