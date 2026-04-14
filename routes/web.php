<?php

use App\Http\Controllers\Admin\WorkshopController as AdminWorkshopController;
use App\Http\Controllers\Employee\WorkshopController as EmployeeWorkshopController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WorkshopRegistrationController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();

        return $user && $user->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('employee.dashboard');
    })->name('dashboard');

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])
                ->name('dashboard');
            Route::resource('workshops', AdminWorkshopController::class);
        });

    Route::middleware('role:employee')
        ->prefix('employee')
        ->name('employee.')
        ->group(function () {
            Route::get('/dashboard', [EmployeeWorkshopController::class, 'dashboard'])
                ->name('dashboard');
                
            Route::get('/workshops', [EmployeeWorkshopController::class, 'index'])
                ->name('workshops.index');

            Route::post('/workshops/{workshop}/register', [WorkshopRegistrationController::class, 'store'])
                ->name('workshops.register');

            Route::delete('/workshops/{workshop}/register', [WorkshopRegistrationController::class, 'destroy'])
                ->name('workshops.cancel');
        });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
