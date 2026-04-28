<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\User\ProfileController as UserProfileController;
use App\Http\Controllers\UserDashboardController;
use App\Models\Product;

/*
|--------------------------------------------------------------------------
| Welcome Route
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $products = Product::query()
        ->orderBy('created_at', 'desc')
        ->take(8)
        ->get();

    return view('welcome', compact('products'));
})->name('welcome');


/*
|--------------------------------------------------------------------------
| Disable Register (optional)
|--------------------------------------------------------------------------
*/

Route::get('/register', function () {
    return redirect()->route('login');
})->name('register');


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        
        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');
        
        // Profile
        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::patch('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

        Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])
            ->name('profile.update-password');

        Route::delete('/profile', [ProfileController::class, 'destroy'])
            ->name('profile.destroy');
        
        // Products
        Route::resource('products', ProductController::class);
        
        // Orders
        Route::resource('orders', App\Http\Controllers\Admin\OrderController::class)->only(['index', 'show', 'update']);
    });


/*
|--------------------------------------------------------------------------
| User Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        
        // Dashboard
        Route::get('/dashboard', [UserDashboardController::class, 'dashboard'])
            ->name('dashboard');
        
        // Products
        Route::get('/products', [App\Http\Controllers\User\ProductController::class, 'index'])
            ->name('products.index');
        Route::get('/products/{product}', [App\Http\Controllers\User\ProductController::class, 'show'])
            ->name('products.show');
        Route::get('/products/{product}/order', [App\Http\Controllers\User\ProductController::class, 'order'])
            ->name('products.order');
        Route::post('/products/{product}/order', [App\Http\Controllers\User\ProductController::class, 'storeOrder'])
            ->name('products.store-order');
        
        // Orders
        Route::get('/orders', [App\Http\Controllers\User\ProductController::class, 'orders'])
            ->name('orders.index');
        Route::get('/orders/{order}', [App\Http\Controllers\User\ProductController::class, 'showOrder'])
            ->name('orders.show');
        
        // Profile
        Route::get('/profile', [UserProfileController::class, 'edit'])
            ->name('profile.edit');
        Route::patch('/profile', [UserProfileController::class, 'update'])
            ->name('profile.update');
        Route::patch('/profile/password', [UserProfileController::class, 'updatePassword'])
            ->name('profile.update-password');
        Route::delete('/profile', [UserProfileController::class, 'destroy'])
            ->name('profile.destroy');
    });


/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';