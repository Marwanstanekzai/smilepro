<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PatientController as AdminPatientController;
use App\Http\Controllers\Assistant\DashboardController as AssistantDashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Dentist\DashboardController as DentistDashboardController;
use App\Http\Controllers\Patient\AgendaController as PatientAgendaController;
use App\Http\Controllers\Patient\AppointmentController as PatientAppointmentController;
use App\Http\Controllers\Patient\AvailabilityController as PatientAvailabilityController;
use App\Http\Controllers\Patient\DashboardController as PatientDashboardController;
use App\Http\Controllers\Patient\ProfileController as PatientProfileController;
use App\Http\Controllers\PublicSite\HomeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', function (Request $request) {
        $user = $request->user();
        $user->loadMissing('role');

        return redirect()->route($user->dashboardRouteName());
    })->name('dashboard');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/patienten', [AdminPatientController::class, 'index'])->name('patients.index');
    Route::get('/patienten/{patient}', [AdminPatientController::class, 'show'])->name('patients.show');
    Route::get('/patienten/{patient}/bewerken', [AdminPatientController::class, 'edit'])->name('patients.edit');
    Route::put('/patienten/{patient}', [AdminPatientController::class, 'update'])->name('patients.update');
});

Route::middleware(['auth', 'role:dentist'])->prefix('tandarts')->name('dentist.')->group(function (): void {
    Route::get('/', [DentistDashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'role:assistant'])->prefix('assistent')->name('assistant.')->group(function (): void {
    Route::get('/', [AssistantDashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'role:patient'])->prefix('patient')->name('patient.')->group(function (): void {
    Route::get('/', [PatientDashboardController::class, 'index'])->name('dashboard');
    Route::get('/gegevens', [PatientProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/gegevens', [PatientProfileController::class, 'update'])->name('profile.update');
    Route::get('/beschikbare-afspraken', [PatientAvailabilityController::class, 'index'])->name('availabilities.index');
    Route::get('/agenda', [PatientAgendaController::class, 'index'])->name('agenda.index');
    Route::get('/afspraken/nieuw', [PatientAppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/afspraken', [PatientAppointmentController::class, 'store'])->name('appointments.store');
});
