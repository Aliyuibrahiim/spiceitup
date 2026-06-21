<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\CategoryManager;
use App\Livewire\Admin\ProductManager;
use App\Livewire\Admin\OrderManager;
use App\Livewire\Admin\AdminManager;

use App\Http\Middleware\IsAdmin;
use App\Livewire\Auth\Login;
use App\Livewire\Store\HomePage;
use App\Livewire\Store\ShopPage;
use App\Livewire\Store\ProductDetails;

// Public Storefront Routes
Route::get('/', HomePage::class)->name('home');
Route::get('/shop', ShopPage::class)->name('shop');
Route::get('/product/{slug}', ProductDetails::class)->name('product.details');
Route::get('/contact', \App\Livewire\Store\ContactUs::class)->name('contact');

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', \App\Livewire\Auth\Register::class)->name('register');
    Route::get('/forgot-password', \App\Livewire\Auth\ForgotPassword::class)->name('password.request');
    Route::get('/reset-password/{token}', \App\Livewire\Auth\ResetPassword::class)->name('password.reset');
});

Route::get('/checkout', \App\Livewire\Store\CheckoutPage::class)->name('checkout');
Route::get('/order-success/{id}', \App\Livewire\Store\OrderSuccessPage::class)->name('order.success');
Route::get('/paystack/verify/{id}', [\App\Http\Controllers\PaymentController::class, 'verifyPaystack'])->name('paystack.verify');

Route::middleware('auth')->group(function () {
    Route::get('/my-orders', \App\Livewire\Customer\MyOrders::class)->name('my-orders');
    Route::get('/profile', \App\Livewire\Customer\Profile::class)->name('profile');
    
    Route::get('/orders/{order}/pdf', [\App\Http\Controllers\OrderExportController::class, 'downloadPdf'])->name('orders.download.pdf');
    Route::get('/orders/{order}/csv', [\App\Http\Controllers\OrderExportController::class, 'downloadCsv'])->name('orders.download.csv');
});

Route::post('/logout', function() {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/');
})->name('logout');

Route::prefix('admin')->middleware(['auth', IsAdmin::class])->group(function () {
    Route::get('/', Dashboard::class)->name('admin.dashboard');
    Route::get('/categories', CategoryManager::class)->name('admin.categories');
    Route::get('/products', ProductManager::class)->name('admin.products');
    Route::get('/orders', OrderManager::class)->name('admin.orders');
    Route::get('/staff', AdminManager::class)->name('admin.staff')->middleware('can:manage-admins');
});
