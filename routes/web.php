
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductHistoryController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\StockReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::get('/forgot-password', [AuthController::class, 'forgotPasswordForm'])
        ->name('password.request');

    Route::post('/forgot-password', [AuthController::class, 'sendPasswordResetLink'])
        ->middleware('throttle:3,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'resetPasswordForm'])
        ->name('password.reset');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->middleware('throttle:5,1')
        ->name('password.update');

    Route::get('/setup', [AuthController::class, 'setupForm'])
        ->name('setup');

    Route::post('/setup', [AuthController::class, 'setup'])
        ->middleware('throttle:5,1')
        ->name('setup.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/account/profile', [AuthController::class, 'profileForm'])
        ->name('account.profile.edit');

    Route::put('/account/profile', [AuthController::class, 'updateProfile'])
        ->name('account.profile.update');

    Route::post('/account/switch', [AuthController::class, 'switchAccount'])
        ->name('account.switch');

    Route::get('/account/password', [AuthController::class, 'changePasswordForm'])
        ->name('account.password.edit');

    Route::put('/account/password', [AuthController::class, 'changePassword'])
        ->name('account.password.update');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/product-histories', [ProductHistoryController::class, 'index'])
        ->name('product-histories.index');

    Route::get('/reports/stock', [StockReportController::class, 'index'])
        ->name('reports.stock');

    Route::get('/stock-movements', [StockMovementController::class, 'index'])
        ->name('stock-movements.index');

    // Daftarkan route pengelolaan sebelum detail produk agar /products/create
    // tidak dianggap sebagai ID produk.
    Route::middleware('can:manage-products')->group(function () {
        Route::resource('products', ProductController::class)
            ->except(['index', 'show']);

        Route::post('/account/users', [AuthController::class, 'createAccount'])
            ->name('account.users.store');

        Route::delete('/account/users/{account}', [AuthController::class, 'deleteAccount'])
            ->name('account.users.destroy');
    });

    // Daftar dan detail produk dapat diakses pengguna yang sudah login.
    Route::resource('products', ProductController::class)
        ->only(['index', 'show']);
});
