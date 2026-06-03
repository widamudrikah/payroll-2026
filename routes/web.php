<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SalaryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware('auth')->controller(DashboardController::class)->group(function () {
    Route::get('/dashboard', 'index')->name('dashboard');
});

Route::middleware('auth')->controller(EmployeeController::class)->group(function() {
    Route::get('/karyawan', 'index')->name('karyawan.index');
    Route::get('/karyawan/create', 'create')->name('karyawan.create');
    Route::post('/karyawan', 'store')->name('karyawan.store');
    Route::get('/karyawan/{id}/edit', 'edit')->name('karyawan.edit');
    Route::put('/karyawan/{id}', 'update')->name('karyawan.update');
    Route::delete('/karyawan/{id}', 'destroy')->name('karyawan.destroy');
});

Route::middleware('auth')->controller(SalaryController::class)->group(function() {
    Route::get('/gaji', 'index')->name('gaji.index');
    Route::get('/gaji/create/{employeeId}', 'create')->name('gaji.create');
    Route::get('/gaji/{id}', 'show')->name('gaji.show');
    Route::get('/gaji/{id}/download', 'download')->name('gaji.download');


    Route::post('/gaji', 'store')->name('gaji.store');
    Route::get('/gaji/{id}/edit', 'edit')->name('gaji.edit');
    Route::put('/gaji/{id}', 'update')->name('gaji.update');
    Route::delete('/gaji/{id}', 'delete')->name('gaji.delete');
});

require __DIR__.'/auth.php';
