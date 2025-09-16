<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{DashboardController, ProductController, OrderController, SaleController, AttendanceController};

Route::get('/', function(){ return redirect()->route('dashboard'); });

Route::middleware(['auth'])->group(function(){
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Common (all roles)
    Route::resource('products', ProductController::class);

    // Orders: branch-manager can create; super-admin can manage approvals
    Route::resource('orders', OrderController::class)->except(['show']);

    // Sales (POS)
    Route::resource('sales', SaleController::class)->only(['index','create','store','show']);

    // Attendance
    Route::resource('attendance', AttendanceController::class)->only(['index','create','store']);
});

require __DIR__.'/auth.php';
