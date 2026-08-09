<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ExchangeRateController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\PayableController;
use App\Http\Controllers\ReceivableController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public Landing Page Route
Route::get('/', function () {
    return view('landing');
})->name('landing');

// Guest Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated SaaS Application Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Exchange Rates
    Route::post('/exchange-rates', [ExchangeRateController::class, 'store'])->name('exchange-rates.store');

    // Movements
    Route::get('/movements', [MovementController::class, 'index'])->name('movements.index');
    Route::post('/movements', [MovementController::class, 'store'])->name('movements.store');
    Route::post('/movements/confirm-ai', [MovementController::class, 'confirmAi'])->name('movements.confirm-ai');
    Route::put('/movements/{movement}', [MovementController::class, 'update'])->name('movements.update');
    Route::post('/movements/{movement}/cancel', [MovementController::class, 'cancel'])->name('movements.cancel');
    Route::post('/movements/check-duplicates', [MovementController::class, 'checkDuplicates'])->name('movements.check-duplicates');

    // Documents
    Route::post('/documents/upload', [DocumentController::class, 'upload'])->name('documents.upload');
    Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');

    // Accounts Receivable (CxC)
    Route::get('/receivables', [ReceivableController::class, 'index'])->name('receivables.index');
    Route::post('/receivables', [ReceivableController::class, 'store'])->name('receivables.store');
    Route::post('/receivables/{receivable}/payment', [ReceivableController::class, 'registerPayment'])->name('receivables.payment');

    // Accounts Payable (CxP)
    Route::get('/payables', [PayableController::class, 'index'])->name('payables.index');
    Route::post('/payables', [PayableController::class, 'store'])->name('payables.store');
    Route::post('/payables/{payable}/payment', [PayableController::class, 'registerPayment'])->name('payables.payment');

    // Catalogues & Master Data
    Route::resource('customers', CustomerController::class)->except(['create', 'show', 'edit']);
    Route::resource('suppliers', SupplierController::class)->except(['create', 'show', 'edit']);
    Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit', 'destroy']);
    Route::resource('accounts', AccountController::class)->except(['create', 'show', 'edit', 'destroy']);
    Route::resource('users', UserController::class)->except(['create', 'show', 'edit']);
});
