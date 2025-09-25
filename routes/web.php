<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Owner;
use App\Http\Controllers\Tenant;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'set.tenant'])->group(function () {
    // Admin only
    Route::middleware('can:super-admin')->group(function () {
        Route::resource('admin/house-owners', Admin\HouseOwnerController::class);
        Route::resource('admin/tenants', Admin\TenantController::class);
        // etc.
    });

    // House owner routes
    Route::middleware('can:owner')->group(function () {
        Route::resource('owner/flats', Owner\FlatController::class);
        Route::resource('owner/bill-categories', Owner\BillCategoryController::class);
        Route::resource('owner/bills', Owner\BillController::class);
    });

    // Tenant routes
    Route::middleware('can:tenant')->group(function () {
        Route::get('tenant/bills', Tenant\BillController::class . '@index');
        // payment
    });
});


require __DIR__ . '/auth.php';
