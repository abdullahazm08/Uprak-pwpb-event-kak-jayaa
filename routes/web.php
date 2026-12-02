<?php

use App\Http\Controllers\Admin\CheckinController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('login.store');

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('register.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/pendaftaran-saya', [RegistrationController::class, 'index'])
        ->name('registrations.index');
    Route::get('/pendaftaran-saya/{registration}', [RegistrationController::class, 'show'])
        ->name('registrations.show');
    Route::post('/events/{event}/daftar', [RegistrationController::class, 'store'])
        ->name('registrations.store');
    Route::post('/pendaftaran-saya/{registration}/bukti', [RegistrationController::class, 'uploadProof'])
        ->name('registrations.proof.upload');
    Route::get('/pendaftaran-saya/{registration}/bukti', [RegistrationController::class, 'proof'])
        ->name('registrations.proof.show');
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::redirect('/', '/admin/events')->name('dashboard');

        Route::resource('events', AdminEventController::class)->except(['show']);

        Route::get('/registrations', [AdminRegistrationController::class, 'index'])
            ->name('registrations.index');
        Route::get('/registrations/{registration}', [AdminRegistrationController::class, 'show'])
            ->name('registrations.show');
        Route::post('/registrations/{registration}/approve', [AdminRegistrationController::class, 'approve'])
            ->name('registrations.approve');
        Route::post('/registrations/{registration}/resend', [AdminRegistrationController::class, 'resend'])
            ->name('registrations.resend');
        Route::post('/registrations/{registration}/reject', [AdminRegistrationController::class, 'reject'])
            ->name('registrations.reject');
        Route::post('/registrations/{registration}/cancel', [AdminRegistrationController::class, 'cancel'])
            ->name('registrations.cancel');
        Route::get('/registrations/{registration}/proof', [RegistrationController::class, 'proof'])
            ->name('registrations.proof');

        Route::get('/scan', [CheckinController::class, 'scanner'])->name('checkin.scanner');
        Route::get('/checkin/lookup', [CheckinController::class, 'lookup'])->name('checkin.lookup');
        Route::get('/checkin/{registration}', [CheckinController::class, 'show'])->name('checkin.show');
        Route::post('/checkin/{registration}', [CheckinController::class, 'store'])->name('checkin.store');
    });
