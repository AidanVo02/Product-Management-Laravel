<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard', ['title' => 'Dashboard']);
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

    Route::middleware(['role:editor,admin'])->group(function () {
        Route::resource('articles', ArticleController::class)->only(['index']);
        Route::resource('products', ProductController::class)->except(['show']);
        Route::post('categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::put('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status.update');

        Route::get('cart', [CartController::class, 'index'])->name('cart.index');
        Route::post('cart/items', [CartController::class, 'store'])->name('cart.items.store');
        Route::put('cart/items/{product}', [CartController::class, 'update'])->name('cart.items.update');
        Route::delete('cart/items/{product}', [CartController::class, 'destroy'])->name('cart.items.destroy');
        Route::delete('cart', [CartController::class, 'clear'])->name('cart.clear');
        Route::post('cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
        Route::get('payments/{order}', [PaymentController::class, 'show'])->name('payments.show');
        Route::post('payments/{order}/confirm', [PaymentController::class, 'confirm'])->name('payments.confirm');
    });

    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class)->only(['index', 'show', 'edit', 'update']);
    });

    Route::view('/chat', 'pages.chat')->name('chat');
    Route::post('/chat/send', ChatController::class)->name('chat.send');
});

Route::get('/check_fail', function (){
	echo "checkfail page";
	return view('home.admin');
});
Route::get('check_age/{age?}', function ($age) {
	echo $age;
	return view('home.admin');
})->middleware(\App\Http\Middleware\CheckAge::class);

require __DIR__.'/auth.php';