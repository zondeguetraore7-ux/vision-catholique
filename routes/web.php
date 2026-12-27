<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AuditLogController;

Auth::routes();

Route::middleware('auth')->group(function () {

    // Tableau de bord : tous les rôles
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Dons
    Route::get('donations', [DonationController::class, 'index'])->name('donations.index');
    Route::get('donations/create', [DonationController::class, 'create'])
        ->middleware('role:econome,tresorier')->name('donations.create');
    Route::post('donations', [DonationController::class, 'store'])
        ->middleware('role:econome,tresorier')->name('donations.store');
    Route::get('donations/{donation}/edit', [DonationController::class, 'edit'])
        ->middleware('role:econome,tresorier')->name('donations.edit');
    Route::put('donations/{donation}', [DonationController::class, 'update'])
        ->middleware('role:econome,tresorier')->name('donations.update');
    Route::delete('donations/{donation}', [DonationController::class, 'destroy'])
        ->middleware('role:econome,tresorier')->name('donations.destroy');
    Route::get('donations/{donation}/receipt', [DonationController::class, 'receipt'])
        ->name('donations.receipt');

        // Comptes
    Route::get('accounts', [AccountController::class, 'index'])->name('accounts.index');
    Route::get('accounts/create', [AccountController::class, 'create'])
        ->middleware('role:econome')->name('accounts.create');
    Route::post('accounts', [AccountController::class, 'store'])
        ->middleware('role:econome')->name('accounts.store');
    Route::get('accounts/{account}/edit', [AccountController::class, 'edit'])
        ->middleware('role:econome')->name('accounts.edit');
    Route::put('accounts/{account}', [AccountController::class, 'update'])
        ->middleware('role:econome')->name('accounts.update');
    Route::delete('accounts/{account}', [AccountController::class, 'destroy'])
        ->middleware('role:econome')->name('accounts.destroy');

    // Transactions
    Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('transactions/create', [TransactionController::class, 'create'])
        ->middleware('role:econome,tresorier')->name('transactions.create');
    Route::post('transactions', [TransactionController::class, 'store'])
        ->middleware('role:econome,tresorier')->name('transactions.store');
    Route::get('transactions/{transaction}/edit', [TransactionController::class, 'edit'])
        ->middleware('role:econome,tresorier')->name('transactions.edit');
    Route::put('transactions/{transaction}', [TransactionController::class, 'update'])
        ->middleware('role:econome,tresorier')->name('transactions.update');
    Route::delete('transactions/{transaction}', [TransactionController::class, 'destroy'])
        ->middleware('role:econome,tresorier')->name('transactions.destroy');

    // Rapports : tous les rôles (lecture)
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');

    // Audit : tous sauf trésorier
    Route::get('audit', [AuditLogController::class, 'index'])
        ->middleware('role:cure,econome,auditeur')->name('audit.index');

    // Fournisseurs
Route::resource('suppliers', \App\Http\Controllers\SupplierController::class)
    ->middleware('role:econome,tresorier');

// Factures
Route::get('invoices', [\App\Http\Controllers\InvoiceController::class, 'index'])->name('invoices.index');
Route::get('invoices/create', [\App\Http\Controllers\InvoiceController::class, 'create'])
    ->middleware('role:econome,tresorier')->name('invoices.create');
Route::post('invoices', [\App\Http\Controllers\InvoiceController::class, 'store'])
    ->middleware('role:econome,tresorier')->name('invoices.store');
Route::get('invoices/{invoice}/edit', [\App\Http\Controllers\InvoiceController::class, 'edit'])
    ->middleware('role:econome')->name('invoices.edit');
Route::put('invoices/{invoice}', [\App\Http\Controllers\InvoiceController::class, 'update'])
    ->middleware('role:econome')->name('invoices.update');
Route::delete('invoices/{invoice}', [\App\Http\Controllers\InvoiceController::class, 'destroy'])
    ->middleware('role:econome')->name('invoices.destroy');
Route::post('invoices/{invoice}/pay', [\App\Http\Controllers\InvoiceController::class, 'pay'])
    ->middleware('role:econome')->name('invoices.pay');    
Route::get('donations/export/excel', [\App\Http\Controllers\DonationController::class, 'exportExcel'])->name('donations.export.excel');
Route::get('transactions/export/excel', [\App\Http\Controllers\TransactionController::class, 'exportExcel'])->name('transactions.export.excel');
        });