<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Sale;
use Illuminate\Support\Facades\Route;

// Public Pages
Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/about', [PageController::class, 'about'])->name('about');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard', [
        'totalProducts' => Product::count(),
        'totalCustomers' => Customer::count(),
        'totalSales' => Sale::count(),
        'totalRevenue' => Sale::sum('total_price'),

        'lowStock' => Product::where('stock_quantity', '<=', 5)->count(),

        'recentSales' => Sale::with([
            'product',
            'customer',
            'staff'
        ])
            ->latest()
            ->take(5)
            ->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

// Authenticated Routes
Route::middleware('auth')->group(function () {

    // Product, Customer and Staff Management
    Route::resource('customers', CustomerController::class);
    Route::resource('users', UserController::class);
    Route::resource('products', ProductController::class);

    // Sales
    Route::get('/sales/create', [SaleController::class, 'create'])
        ->name('sales.create');

    Route::post('/sales', [SaleController::class, 'store'])
        ->name('sales.store');

    Route::get('/sales', [SaleController::class, 'index'])
        ->name('sales.index');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
