<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\RecurringScheduleController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Landing page
Route::get('/', function () {
    return view('home');
})->name('home');

Route::middleware('isGuest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

    // Brute force & credential stuffing dicegah dengan limiter bersama.
    Route::middleware('throttle:auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register'])->name('register.store');
        Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    });
});

Route::middleware('isLoggedIn')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profil & preferensi tidur
    Route::get('/profil', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/preferensi', [ProfileController::class, 'updatePreferences'])->name('profile.preferences.update');

    // Kalender
    Route::get('/kalender', [CalendarController::class, 'index'])->name('calender.index');

    // API internal untuk ambil data saat bulan digeser
    Route::get('/kalender/data', [CalendarController::class, 'fetchMonthData'])->name('calender.data');

    // Jadwal rutin mingguan (muncul otomatis di Beranda & Kalender)
    Route::post('/jadwal-rutin', [RecurringScheduleController::class, 'store'])->name('recurring-schedules.store');
    Route::delete('/jadwal-rutin/{recurringSchedule}', [RecurringScheduleController::class, 'destroy'])->name('recurring-schedules.destroy');

    // Tugas
    Route::get('/tugas', [TaskController::class, 'index'])->name('task.index');
    Route::get('/tugas/create', [TaskController::class, 'create'])->name('task.create');
    Route::post('/tugas', [TaskController::class, 'store'])->name('task.store');
    Route::get('/tugas/{task}/edit', [TaskController::class, 'edit'])->name('task.edit');
    Route::put('/tugas/{task}', [TaskController::class, 'update'])->name('task.update');
    Route::delete('/tugas/{task}', [TaskController::class, 'destroy'])->name('task.destroy');

    // Aksi realtime dari halaman Pantau Tugas
    Route::patch('/tugas/{task}/toggle', [TaskController::class, 'toggleComplete'])->name('task.toggle');
    Route::patch('/subtugas/{subtask}/toggle', [TaskController::class, 'toggleSubtask'])->name('subtask.toggle');

    // Kemajuan
    Route::get('/kemajuan', [ProgressController::class, 'index'])->name('progress.index');
    Route::get('/kemajuan/export-pdf', [ProgressController::class, 'exportProgressPdf'])->name('progress.pdf');
    Route::put('/kemajuan/target', [ProgressController::class, 'updateTarget'])->name('progress.target.update');
});
