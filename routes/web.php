<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Solar ERP
|--------------------------------------------------------------------------
*/

Route::redirect('/', '/dashboard');

Route::middleware(['auth'])->group(function () {

    // ── Dashboard ────────────────────────────────────────────────────────────
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── Customers ────────────────────────────────────────────────────────────
    Route::resource('customers', CustomerController::class);

    // ── Projects ─────────────────────────────────────────────────────────────
    Route::resource('projects', ProjectController::class);
    Route::post('projects/{project}/advance', [ProjectController::class, 'advance'])->name('projects.advance');

    // ── Inventory ────────────────────────────────────────────────────────────
    Route::resource('inventory', InventoryController::class);
    Route::post('inventory/{inventory}/adjust-stock', [InventoryController::class, 'adjustStock'])
        ->name('inventory.adjust-stock');

    // ── Invoices ─────────────────────────────────────────────────────────────
    Route::resource('invoices', InvoiceController::class);
    Route::post('invoices/{invoice}/mark-paid', [InvoiceController::class, 'markPaid'])->name('invoices.mark-paid');
    Route::post('invoices/{invoice}/send', [InvoiceController::class, 'send'])->name('invoices.send');
});

// Auth routes (provided by Laravel Breeze / Jetstream)
//require __DIR__ . '/auth.php';
