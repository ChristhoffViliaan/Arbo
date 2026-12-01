<?php

use App\Http\Controllers\Admin\CompanyValueController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SocialMediaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('admin.login.submit');

Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function (): void {
        Route::get('/', function () {
            return view('admin.dashboard');
        })->name('dashboard');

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
        });
    });
