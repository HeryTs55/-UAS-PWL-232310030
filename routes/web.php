<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LaporanController;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| Semua User Login
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/import', [ImportController::class, 'index'])
        ->name('import.index');

    Route::post('/import', [ImportController::class, 'store'])
        ->name('import.store');

});

/*
|--------------------------------------------------------------------------
| ADMIN & COLLECTOR
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,collector'])->group(function () {

    Route::resource('customers', CustomerController::class);

    Route::get('/payments', [PaymentController::class, 'index'])
        ->name('payments.index');

    Route::get('/customers/{customer}/payment', [PaymentController::class, 'create'])
        ->name('payments.create');

    Route::post('/customers/{customer}/payment', [PaymentController::class, 'store'])
        ->name('payments.store');

});

/*
|--------------------------------------------------------------------------
| ADMIN & SUPERVISOR
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,supervisor'])->group(function () {

    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan');

    Route::get('/laporan/excel', [LaporanController::class, 'exportExcel'])
        ->name('laporan.excel');

    Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])
        ->name('laporan.pdf');

});

require __DIR__.'/auth.php';