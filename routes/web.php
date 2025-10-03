<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ApplicantDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SupportController;

// Admin Controllers
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ReportController;

// ================== Logout Route ==================
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

// ================== Applicant Routes ==================
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [ApplicantDashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Application
    Route::get('/application', [ApplicationController::class, 'create'])->name('application.form');
    Route::post('/application', [ApplicationController::class, 'store'])->name('application.store');
    Route::get('/application/status', [ApplicationController::class, 'status'])->name('application.status');

    // Admission Card
    Route::get('/admission-card', [ApplicationController::class, 'admissionCard'])->name('admission.card');

    // Payment
    Route::get('/payment', [PaymentController::class, 'index'])->name('payment.index');
    Route::post('/payment', [PaymentController::class, 'store'])->name('payment.store');

    // Support
    Route::get('/support', [SupportController::class, 'index'])->name('support');
});

// ================== Admin Routes ==================
Route::prefix('admin')
    ->middleware(['auth', 'admin']) // only admin users
    ->name('admin.')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Applications
        Route::get('/applications', [AdminApplicationController::class, 'index'])->name('applications.index');
        Route::get('/applications/{id}', [AdminApplicationController::class, 'show'])->name('applications.show');
        Route::post('/applications/{id}/verify-payment', [AdminApplicationController::class, 'verifyPayment'])->name('applications.verifyPayment');
        Route::post('/applications/{id}/approve', [AdminApplicationController::class, 'approve'])->name('applications.approve');

        // Payments
        Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');

        // Reports
        Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    });
 