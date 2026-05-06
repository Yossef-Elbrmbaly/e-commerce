<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Landing;
use App\Livewire\Login;
use App\Livewire\Register;
use App\Livewire\Categories;
use App\Livewire\Products;
use App\Livewire\OverViewDashboard;
use App\Livewire\OrdersDashboard;
use App\Livewire\UsersDashboard;
use App\Livewire\CategoryDashboard;
use App\Livewire\ProductsDashboard;
use App\Livewire\Cart;
use App\Livewire\Checkout;
use App\Livewire\OrderSuccess;

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

Route::middleware('auth')->group(function () {
    Route::get('/cart',Cart::class)->name('cart');
    Route::post('/logout', function () {
        auth()->logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('landing');
    })->name('logout');
    Route::get('/checkout', Checkout::class)->name('checkout');
    Route::get('/order/success/{id}', OrderSuccess::class)->name('order.success');
});

Route::get('/',Landing::class)->name('landing');
Route::get('/categories',Categories::class)->name('categories');
Route::get('/products',Products::class)->name('products');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/overview-dashboard', OverViewDashboard::class)->name('overview-dashboard');
    Route::get('/orders-dashboard', OrdersDashboard::class)->name('orders-dashboard');
    Route::get('/users-dashboard', UsersDashboard::class)->name('users-dashboard');
    Route::get('/category-dashboard', CategoryDashboard::class)->name('category-dashboard');
    Route::get('/products-dashboard', ProductsDashboard::class)->name('products-dashboard');
});

