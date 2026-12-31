<?php

use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CompanyValueController;
use App\Http\Controllers\Admin\EditingHistoryController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\InventoryItemController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReceiveProductController;
use App\Http\Controllers\Admin\SalesOrderController;
use App\Http\Controllers\Admin\SocialMediaController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartItemController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

Route::get('/admin/login', [AuthController::class, 'showLogin'])->middleware('guest')->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])
    ->middleware(['guest', 'throttle:5,1'])
    ->name('admin.login.submit');
Route::get('/register', [AuthController::class, 'showRegistration'])
    ->middleware('guest')
    ->name('register');
Route::post('/register', [AuthController::class, 'register'])
    ->middleware(['guest', 'throttle:5,1'])
    ->name('register.submit');

Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function (): void {
        Route::get('/', function () {
            return view('admin.dashboard');
        })->middleware(AdminOnly::class)->name('dashboard');

        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::middleware(AdminOnly::class)->group(function (): void {
            Route::resource('products', ProductController::class)
                ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
            Route::resource('members', MemberController::class)
                ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
            Route::resource('company-values', CompanyValueController::class)
                ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
                ->parameters(['company-values' => 'companyValue']);
            Route::resource('social-media', SocialMediaController::class)
                ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
                ->parameters(['social-media' => 'socialMedia']);
            Route::resource('inventory-items', InventoryItemController::class)
                ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
                ->parameters(['inventory-items' => 'inventoryItem']);
            Route::resource('events', EventController::class)
                ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
            Route::resource('suppliers', SupplierController::class)
                ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
            Route::resource('receive-products', ReceiveProductController::class)
                ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
                ->parameters(['receive-products' => 'receiveProduct']);
            Route::resource('sales-orders', SalesOrderController::class)
                ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
                ->parameters(['sales-orders' => 'salesOrder']);
            Route::resource('payments', PaymentController::class)
                ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
            Route::resource('blogs', BlogController::class)
                ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
            Route::resource('gallery', GalleryController::class)
                ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
            Route::get('/editing-history', [EditingHistoryController::class, 'index'])
                ->name('editing-history.index');
        });
    });

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/cart', [CartItemController::class, 'store'])->name('dashboard.cart.store');
    Route::patch('/dashboard/cart/{cartItem}', [CartItemController::class, 'update'])->name('dashboard.cart.update');
    Route::delete('/dashboard/cart/{cartItem}', [CartItemController::class, 'destroy'])->name('dashboard.cart.destroy');
    Route::get('/dashboard/cart/checkout', [CartItemController::class, 'checkout'])->name('dashboard.cart.checkout');
});

