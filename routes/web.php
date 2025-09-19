<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('admin.dashboard');
})->name('dashboard')->middleware(['auth']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';


use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Admin\UserController;


Route::middleware(['auth'])->group(function () {
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders/store', [OrderController::class, 'store'])->name('orders.store');
});

Route::post('/orders/{order}/next-status', [OrderController::class, 'nextStatus'])->name('orders.nextStatus');
Route::get('/customer/notifications', [OrderController::class, 'notifications']);


use App\Http\Controllers\Admin\OrderManagementController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\ExportDataController;



Route::middleware(['auth'])->group(function () {
    Route::get('/orders/create', [OrderManagementController::class, 'createOrder'])->name('orders.create');
    Route::post('/orders/store', [OrderController::class, 'store'])->name('orders.store');

    // Admin Orders Management
    Route::get('/admin/orders', [OrderManagementController::class, 'index'])->name('admin.orders');
    Route::get('/admin/orders/{order}', [OrderManagementController::class, 'show'])->name('admin.orders.show');
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/users/create', [UserController::class, 'create'])->name('admin.users.create');
    Route::post('/admin/users/store', [UserController::class, 'store'])->name('admin.users.store');

    Route::get('/admin/users', [UserManagementController::class, 'index'])->name('admin.users');
    Route::post('/admin/users/{id}/update', [UserManagementController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/{id}', [UserManagementController::class, 'destroy'])->name('admin.users.destroy');
    Route::put('/admin/orders/{id}/status', [OrderManagementController::class, 'updateStatus'])->name('admin.orders.updateStatus');

    Route::get('admin/exports', [ExportDataController::class, 'index'])->name('admin.exports.index');
    Route::get('admin/exports/pdf/{type}' , [ExportDataController::class, 'generatePdf'])->name('admin.exports.pdf');
    
   
});


use App\Http\Controllers\CustomerOrderController;

Route::middleware(['auth', 'verified'])->group(function () {

    // Customer Dashboard
    Route::get('/customer/dashboard', [CustomerOrderController::class, 'dashboard'])->name('customer.dashboard');

    // Create + Submit Order
    Route::get('/customer/orders/create', [CustomerOrderController::class, 'createOrder'])->name('customer.orders.create');
    Route::post('/customer/orders/submit', [CustomerOrderController::class, 'submitOrder'])->name('customer.orders.submit');

    // Past Orders
    Route::get('/customer/orders', [CustomerOrderController::class, 'pastOrders'])->name('customer.orders');
    Route::get('/customer/orders/{id}/edit', [CustomerOrderController::class, 'edit'])->name('customer.orders.edit');
    Route::put('/customer/orders/{id}', [CustomerOrderController::class, 'update'])->name('customer.orders.update');
    Route::delete('/customer/orders/{id}', [CustomerOrderController::class, 'destroy'])->name('customer.orders.destroy');
});

