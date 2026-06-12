<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatakuliahController;

// Redirect root ke dashboard atau login
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes (auth middleware)
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Jurusan
    Route::resource('jurusan', JurusanController::class)->except(['show']);

    // CRUD Mahasiswa
    Route::resource('mahasiswa', MahasiswaController::class)->except(['show']);

    // CRUD Matakuliah
    Route::resource('matakuliah', MatakuliahController::class)->except(['show']);

    //Export PDF / excel mahasiswa
    Route::get('/mahasiswa/export-csv', [MahasiswaController::class, 'exportCsv'])
    ->name('mahasiswa.export');

    Route::get('/mahasiswa/export-excel', [MahasiswaController::class, 'exportExcel'])
        ->name('mahasiswa.export.excel');

    Route::get('/mahasiswa/print', [MahasiswaController::class, 'print'])
    ->name('mahasiswa.print');

    Route::resource('mahasiswa', MahasiswaController::class);

    //Export PDF / excel jurusan
    Route::get('/jurusan/export-csv', [JurusanController::class, 'exportCsv'])
    ->name('jurusan.export');

    Route::get('/jurusan/export-excel', [JurusanController::class, 'exportExcel'])
        ->name('jurusan.excel');

    Route::get('/jurusan/print', [JurusanController::class, 'print'])
    ->name('jurusan.print');

    Route::resource('jurusan', JurusanController::class);

     //Export PDF / excel matakuliah
     Route::get('/matakuliah/export-csv', [MatakuliahController::class, 'exportCsv'])
     ->name('matakuliah.export');

     Route::get('/matakuliah/export-excel', [MatakuliahController::class, 'exportExcel'])
         ->name('matakuliah.excel');

     Route::get('/matakuliah/print', [MatakuliahController::class, 'print'])
     ->name('matakuliah.print');

     Route::resource('matakuliah', MatakuliahController::class);
});