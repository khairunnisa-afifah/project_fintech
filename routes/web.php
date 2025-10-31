<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthWebController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\BankMiniController;
use App\Http\Controllers\TopupController;
use App\Http\Controllers\WithdrawalController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [App\Http\Controllers\AuthWebController::class, 'home']);

Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');
Route::post('/login', [AuthWebController::class, 'login']);
Route::post('/register', [AuthWebController::class, 'register']);
Route::post('/logout', [AuthWebController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/download', [ReportController::class, 'downloadPDF'])->name('laporan.download');
    Route::resource('users', UserController::class)->except(['show']);

    // Topup routes for students
    Route::prefix('topup')->group(function () {
        Route::get('/', [TopupController::class, 'index'])->name('topup.index');
        Route::get('/create', [TopupController::class, 'create'])->name('topup.create');
        Route::post('/', [TopupController::class, 'store'])->name('topup.store');
    });

    // Withdrawal routes for students and kantin
    Route::prefix('withdrawal')->group(function () {
        Route::get('/', [WithdrawalController::class, 'index'])->name('withdrawal.index');
        Route::get('/create', [WithdrawalController::class, 'create'])->name('withdrawal.create');
        Route::post('/', [WithdrawalController::class, 'store'])->name('withdrawal.store');
    });

    Route::prefix('toko')->middleware('can:isToko')->group(function () {
        Route::resource('products', ProductController::class)->except(['show'])->names('toko.products');
        Route::get('sales-history', [ProductController::class, 'salesHistory'])->name('toko.sales_history');
    });
});

Route::view('/admin/dashboard', 'admin.dashboard');
Route::view('/siswa/dashboard', 'siswa.dashboard');
Route::view('/toko/dashboard', 'toko.dashboard');
Route::get('/bankmini/dashboard', [BankMiniController::class, 'dashboard'])->name('bankmini.dashboard');

// Bank dashboard route
Route::get('/bank/dashboard', [App\Http\Controllers\BankController::class, 'dashboard'])->name('bank.dashboard');

Route::get('/bankmini/transactions/history', [BankMiniController::class, 'history'])->name('bankmini.transactions.history');
Route::post('/transactions/topup', [TransactionController::class, 'topup'])->name('transactions.topup');

// Bank mini topup approval routes
Route::prefix('bankmini')->group(function () {
    Route::get('/topup/pending', [TopupController::class, 'bankMiniPending'])->name('bankmini.topup.pending');
    Route::post('/topup/{id}/approve', [TopupController::class, 'bankMiniApprove'])->name('bankmini.topup.approve');
    Route::post('/topup/{id}/reject', [TopupController::class, 'bankMiniReject'])->name('bankmini.topup.reject');
    Route::get('/topup/history', [TopupController::class, 'bankMiniHistory'])->name('bankmini.topup.history');
});

// Bank topup approval routes
Route::prefix('bank')->group(function () {
    Route::get('/topup/pending', [TopupController::class, 'bankPending'])->name('bank.topup.pending');
    Route::post('/topup/{id}/approve', [TopupController::class, 'bankApprove'])->name('bank.topup.approve');
    Route::post('/topup/{id}/reject', [TopupController::class, 'bankReject'])->name('bank.topup.reject');
    Route::get('/topup/history', [TopupController::class, 'bankHistory'])->name('bank.topup.history');
});

// Bank withdrawal approval routes
Route::prefix('bank')->group(function () {
    Route::get('/withdrawal/pending', [WithdrawalController::class, 'bankPending'])->name('bank.withdrawal.pending');
    Route::post('/withdrawal/{id}/approve', [WithdrawalController::class, 'bankApprove'])->name('bank.withdrawal.approve');
    Route::post('/withdrawal/{id}/reject', [WithdrawalController::class, 'bankReject'])->name('bank.withdrawal.reject');
    Route::get('/withdrawal/history', [WithdrawalController::class, 'bankHistory'])->name('bank.withdrawal.history');
});

// Debug routes
Route::get('/debug/upload', [App\Http\Controllers\DebugController::class, 'show'])->name('debug.upload');
Route::post('/debug/upload', [App\Http\Controllers\DebugController::class, 'upload'])->name('debug.upload');
Route::post('/transactions/withdrawal', [TransactionController::class, 'withdrawal'])->name('transactions.withdrawal');
Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
