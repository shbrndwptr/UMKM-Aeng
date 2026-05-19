<?php

use App\Http\Controllers\Backend\AuthController;
use App\Http\Controllers\Backend\BlogController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\ProductCategoryController;
use App\Http\Controllers\Backend\RolePermissionController;
use App\Http\Controllers\Backend\TicketController;
use App\Http\Controllers\Backend\TicketSaleController;
use App\Http\Controllers\Backend\UmkmController;
use App\Http\Controllers\Backend\UmkmProductController;
use App\Http\Controllers\Backend\UmkmProductSaleController;
use App\Http\Controllers\Backend\UmkmUserController;
use App\Http\Controllers\Backend\UnitController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\WaterUsageController;
use App\Http\Controllers\Backend\WaterUsagePriceController;
use App\Http\Middleware\AuthCheck;
use App\Http\Middleware\CheckRolePermission;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->name('admin.')->controller(AuthController::class)->group(function () {
    Route::get('login', 'adminLogin')->name('login');
    Route::post('login', 'adminAuth')->name('auth');
});

Route::prefix('auth/umkm/')->name('umkm.')->controller(AuthController::class)->group(function () {
    Route::get('login', 'umkmLogin')->name('login');
    Route::post('login', 'umkmAuth')->name('auth');
});


Route::middleware([AuthCheck::class])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/change-lang/{lang}', [DashboardController::class, 'changeLang'])->name('change-lang');

    Route::middleware([CheckRolePermission::class])->group(function () {

        Route::get('/ticket-sales/export', [TicketSaleController::class, 'export'])->name('ticket-sales.export');

        Route::resource('units', UnitController::class);
        Route::resource('blogs', BlogController::class);
        Route::resource('product-categories', ProductCategoryController::class);

        Route::resource('tickets', TicketController::class);
        Route::resource('ticket-sales', TicketSaleController::class);

        Route::resource('water-usage-prices', WaterUsagePriceController::class);
        Route::resource('water-usages', WaterUsageController::class);

        Route::resource('umkms', UmkmController::class);
        Route::resource('umkm-products', UmkmProductController::class);
        Route::resource('umkm-users', UmkmUserController::class);
        Route::resource('umkm-product-sales', UmkmProductSaleController::class);

        Route::resource('users', UserController::class);
        Route::resource('role-permissions', RolePermissionController::class);
    });
});
