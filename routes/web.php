<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Staff\DashboardController as StaffDashboard;
use App\Http\Controllers\Client\DashboardController as ClientDashboard;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Public Booking Routes
Route::prefix('booking')->name('booking.')->group(function () {
    Route::get('/', [App\Http\Controllers\BookingController::class, 'index'])->name('index');
    Route::post('/step-1', [App\Http\Controllers\BookingController::class, 'processStep1'])->name('step1');
    Route::post('/step-2', [App\Http\Controllers\BookingController::class, 'processStep2'])->name('step2');
    Route::post('/step-3', [App\Http\Controllers\BookingController::class, 'processStep3'])->name('step3');
    Route::post('/step-4', [App\Http\Controllers\BookingController::class, 'processStep4'])->name('step4');
    Route::get('/restart', [App\Http\Controllers\BookingController::class, 'restart'])->name('restart');
});

// Authenticated Routes
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Redirect logic /dashboard -> specific role dashboard
    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->hasRole('receptionist') || $user->hasRole('stylist')) {
            return redirect()->route('staff.dashboard');
        } else {
            return redirect()->route('client.dashboard');
        }
    })->name('dashboard');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin Routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
        Route::resource('services', \App\Http\Controllers\Admin\ServiceController::class);
        Route::resource('staff', \App\Http\Controllers\Admin\StaffController::class);
        Route::resource('clients', \App\Http\Controllers\Admin\ClientController::class);
        Route::resource('clients', \App\Http\Controllers\Admin\ClientController::class);
        Route::resource('inventory', \App\Http\Controllers\Admin\InventoryController::class);

        // Appointment Management
        Route::get('appointments', [\App\Http\Controllers\Admin\AppointmentController::class, 'index'])->name('appointments.index');
        Route::patch('appointments/{appointment}', [\App\Http\Controllers\Admin\AppointmentController::class, 'update'])->name('appointments.update');
        Route::delete('appointments/{appointment}', [\App\Http\Controllers\Admin\AppointmentController::class, 'destroy'])->name('appointments.destroy');
        Route::get('calendar', [\App\Http\Controllers\Admin\AppointmentController::class, 'calendar'])->name('calendar');
        Route::get('calendar/events', [\App\Http\Controllers\Admin\AppointmentController::class, 'events'])->name('calendar.events');

        // Payment & Reporting
        Route::get('payments/create', [\App\Http\Controllers\Admin\PaymentController::class, 'create'])->name('payments.create');
        Route::post('payments', [\App\Http\Controllers\Admin\PaymentController::class, 'store'])->name('payments.store');
        Route::get('payments/create', [\App\Http\Controllers\Admin\PaymentController::class, 'create'])->name('payments.create');
        Route::post('payments', [\App\Http\Controllers\Admin\PaymentController::class, 'store'])->name('payments.store');
        Route::get('payments/{payment}', [\App\Http\Controllers\Admin\PaymentController::class, 'show'])->name('payments.show');

        // Reports
        Route::get('reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
    });

    // Staff Routes (Receptionist & Stylist)
    Route::middleware(['role:admin,receptionist,stylist'])->prefix('staff')->name('staff.')->group(function () {
        Route::get('/dashboard', [StaffDashboard::class, 'index'])->name('dashboard');
        // Add staff routes here
    });

    // Client Routes
    Route::middleware(['role:client'])->prefix('client')->name('client.')->group(function () {
        Route::get('/dashboard', [ClientDashboard::class, 'index'])->name('dashboard');
        // Add client routes here
    });

});

require __DIR__.'/auth.php';
