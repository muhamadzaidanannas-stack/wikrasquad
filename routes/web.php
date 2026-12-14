<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CashPaymentController;
use App\Http\Controllers\CashPeriodController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\StudentCategoryController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TrainingSessionController;
use App\Http\Controllers\UserController;

// Kelompok Route Khusus Tamu (Belum Login)
Route::middleware(['IsGuest'])->group(function () {
    Route::get('/', function () {
        return view('home');
    })->name('home');

    // Proses saat tombol "Masuk" diklik
    Route::post('/login', [UserController::class, 'login'])->name('login.store');

    // Jika tetap butuh register
    // Route::get('/register', function () {
    //     return view('register');
    // })->name('register');
    // Route::post('/register', [UserController::class, 'store'])->name('register.store');
});

// Kelompok Route yang Wajib Login (Perhatikan huruf besar 'IsLoggedIn')
Route::middleware(['IsLoggedIn'])->group(function () {
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');

    // Manajemen Kas (Bisa diakses Coach & Captain, dicek di Controller)
    Route::get('/cash', [CashPaymentController::class, 'index'])->name('cash.index');
    Route::post('/cash', [CashPaymentController::class, 'store'])->name('cash.store');
    Route::get('/cash/export-pdf', [CashPaymentController::class, 'exportPdf'])->name('cash.export-pdf');
    Route::get('/cash/export-excel', [CashPaymentController::class, 'exportExcel'])->name('cash.export-excel');

    // Manajemen Periode Kas
    Route::post('/cash/periods', [CashPeriodController::class, 'store'])->name('cash.periods.store');
    Route::delete('/cash/periods/{id}', [CashPeriodController::class, 'destroy'])->name('cash.periods.destroy');

    // Khusus Coach
    Route::middleware(['IsCoach'])->group(function () {
        Route::get('/coach/dashboard', [UserController::class, 'coachDashboard'])->name('coach.dashboard');

        // Manajemen Kategori, Siswa & Kelas
        Route::get('/coach/categories', [StudentCategoryController::class, 'index'])->name('coach.categories.index');
        Route::post('/coach/students', [StudentController::class, 'store'])->name('coach.students.store');
        Route::put('/coach/students/{id}', [StudentController::class, 'update'])->name('coach.students.update');
        Route::delete('/coach/students/{id}', [StudentController::class, 'destroy'])->name('coach.students.destroy');

        Route::get('/coach/classes', [SchoolClassController::class, 'index'])->name('coach.classes.index');
        Route::post('/coach/classes', [SchoolClassController::class, 'store'])->name('coach.classes.store');

        // Manajemen Absensi
        Route::get('/coach/attendances', [AttendanceController::class, 'index'])->name('coach.attendances.index');
        Route::post('/coach/attendances', [AttendanceController::class, 'store'])->name('coach.attendances.store');
        Route::get('/coach/attendances/export-pdf', [AttendanceController::class, 'exportPdf'])->name('coach.attendances.export-pdf');

        // Manajemen Tindak Lanjut (Follow Up)
        Route::get('/coach/follow-ups', [FollowUpController::class, 'index'])->name('coach.followup.index');
        Route::post('/coach/follow-ups', [FollowUpController::class, 'store'])->name('coach.followup.store');
        Route::patch('/coach/follow-ups/{id}', [FollowUpController::class, 'update'])->name('coach.followup.update');
        Route::delete('/coach/follow-ups/{id}', [FollowUpController::class, 'destroy'])->name('coach.followup.destroy');

        Route::post('/training-sessions', [TrainingSessionController::class, 'store'])->name('coach.sessions.store');
        Route::delete('/training-sessions/{id}', [TrainingSessionController::class, 'destroy'])->name('coach.sessions.destroy');
    });

    // Khusus Captain
    Route::middleware(['IsCaptain'])->group(function () {
        Route::get('/captain/dashboard', function () {
            return view('captain.dashboard');
        })->name('captain.dashboard');

        // Rekap Kas
        Route::get('/captain/cash-recap', [CashPaymentController::class, 'recap'])->name('captain.cash.recap');
    });

    // Khusus Player
    Route::middleware(['IsPlayer'])->group(function () {
        Route::get('/player/dashboard', [UserController::class, 'playerDashboard'])->name('player.dashboard');

        Route::get('/my-attendances', [AttendanceController::class, 'myAttendance'])->name('my-attendances');
        Route::get('/my-cash', [CashPaymentController::class, 'myCash'])->name('my-cash');
    });
});
