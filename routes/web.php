<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

// Public landing page
Route::get('/', function () {
    return redirect()->route('login');
});

// Routes accessible only to logged-in users
Route::middleware('auth')->group(function () {


// Dashboard: Admin and Staff
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('role:admin,staff')
    ->name('dashboard');

    // Staff accounts: Admin only
    Route::middleware('role:admin')->prefix('staff')->name('staff.')->group(function () {
        Route::get('/', [StaffController::class, 'index'])->name('index');
        Route::get('/create', [StaffController::class, 'create'])->name('create');
        Route::post('/', [StaffController::class, 'store'])->name('store');
        Route::get('/{staff}/edit', [StaffController::class, 'edit'])->name('edit');
        Route::put('/{staff}', [StaffController::class, 'update'])->name('update');
        Route::patch('/{staff}/toggle', [StaffController::class, 'toggle'])->name('toggle');
        Route::delete('/{staff}', [StaffController::class, 'destroy'])->name('destroy');
    });


    // Categories: Admin and Staff
    Route::middleware('role:admin,staff')->group(function () {

        Route::get('/categories', [CategoryController::class, 'index'])
            ->name('categories.index');

        Route::post('/categories', [CategoryController::class, 'store'])
            ->name('categories.store');

        Route::put('/categories/{category}', [CategoryController::class, 'update'])
            ->name('categories.update');
    });

    // Delete category: Admin only
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('categories.destroy');

    // Products: Admin and Staff
    Route::middleware('role:admin,staff')->group(function () {

        // Display all products
        Route::get('/products', [ProductController::class, 'index'])
            ->name('products.index');

        // Show add product form
        Route::get('/products/create', [ProductController::class, 'create'])
            ->name('products.create');

        // Save new product
        Route::post('/products', [ProductController::class, 'store'])
            ->name('products.store');

        // View product details
        Route::get('/products/{product}', [ProductController::class, 'show'])
            ->name('products.show');

        // Show edit product form
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
            ->name('products.edit');

        // Update product
        Route::put('/products/{product}', [ProductController::class, 'update'])
            ->name('products.update');
    });

    // Delete product: Admin only
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('products.destroy');

    // Inventory: Admin and Staff
    Route::middleware('role:admin,staff')->group(function () {

        // Display inventory and movement history
        Route::get('/inventory', [InventoryController::class, 'index'])
            ->name('inventory.index');

        // Record stock-in, stock-out, or adjustment
        Route::post('/inventory', [InventoryController::class, 'store'])
            ->name('inventory.store');
    });

    // POS and Sales: Admin and Staff
    Route::middleware('role:admin,staff')->group(function () {

        // Point of Sale
        Route::get('/pos', [SalesController::class, 'pos'])
            ->name('pos.index');

        Route::post('/pos/checkout', [SalesController::class, 'store'])
            ->name('pos.store');

        // Sales History
        Route::get('/sales', [SalesController::class, 'index'])
            ->name('sales.index');

        // View transaction details
        Route::get('/sales/{sale}', [SalesController::class, 'show'])
            ->name('sales.show');

        // Void completed transaction
        Route::post('/sales/{sale}/void', [SalesController::class, 'void'])
            ->name('sales.void');

        // Reports
        Route::get('/reports', [ReportsController::class, 'index'])
            ->name('reports.index');
    });

    // Profile management
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->middleware('role:admin,staff')
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->middleware('role:admin')
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
