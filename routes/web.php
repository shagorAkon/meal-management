<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MessController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\SeatController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MealController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AccountingController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\InventoryController;
use Illuminate\Support\Facades\Route;

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'showLoginForm']);
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Auth Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Mess Settings & Room/Seat Configuration (Manager Only)
    Route::middleware('role_or_permission:manager')->group(function () {
        Route::get('/mess/settings', [MessController::class, 'edit'])->name('mess.settings');
        Route::put('/mess/settings', [MessController::class, 'update'])->name('mess.settings.update');
        
        // Rooms
        Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
        Route::post('/rooms', [RoomController::class, 'store'])->name('rooms.store');
        Route::delete('/rooms/{room}', [RoomController::class, 'destroy'])->name('rooms.destroy');
        
        // Seats
        Route::post('/seats', [SeatController::class, 'store'])->name('seats.store');
        Route::delete('/seats/{seat}', [SeatController::class, 'destroy'])->name('seats.destroy');

        // Members
        Route::resource('/members', MemberController::class)->except(['create', 'show', 'edit']);

        // Meals
        Route::get('/meals', [MealController::class, 'index'])->name('meals.index');
        Route::put('/meals/{meal}', [MealController::class, 'update'])->name('meals.update');
        Route::put('/meals/{meal}/toggle-status', [MealController::class, 'toggleStatus'])->name('meals.toggle-status');

        // Expenses
        Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
        Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
        Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
        Route::post('/expense-categories', [ExpenseController::class, 'storeCategory'])->name('expense-categories.store');

        // Payments
        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
        Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');

        // Accounting
        Route::get('/accounting', [AccountingController::class, 'index'])->name('accounting.index');
        Route::post('/accounting/close', [AccountingController::class, 'closeMonth'])->name('accounting.close');
        Route::get('/accounting/closings/{closing}/invoice', [AccountingController::class, 'invoice'])->name('accounting.invoice');
    });

    // Noticeboard Routes
    Route::get('/notices', [NoticeController::class, 'index'])->name('notices.index');
    Route::middleware('role_or_permission:manage_notices')->group(function () {
        Route::post('/notices', [NoticeController::class, 'store'])->name('notices.store');
        Route::put('/notices/{notice}', [NoticeController::class, 'update'])->name('notices.update');
        Route::delete('/notices/{notice}', [NoticeController::class, 'destroy'])->name('notices.destroy');
        Route::post('/notices/{notice}/toggle-pin', [NoticeController::class, 'togglePin'])->name('notices.toggle-pin');
    });

    // Complaints Routes
    Route::get('/complaints', [ComplaintController::class, 'index'])->name('complaints.index');
    Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
    Route::delete('/complaints/{complaint}', [ComplaintController::class, 'destroy'])->name('complaints.destroy');
    Route::middleware('role_or_permission:manage_complaints')->group(function () {
        Route::put('/complaints/{complaint}/status', [ComplaintController::class, 'updateStatus'])->name('complaints.update-status');
    });

    // Inventory Routes
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::middleware('role_or_permission:manage_inventory')->group(function () {
        Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
        Route::post('/inventory/transaction', [InventoryController::class, 'storeTransaction'])->name('inventory.transaction');
    });
});
