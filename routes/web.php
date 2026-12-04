<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ProfileController;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing', [
        'featuredProducts' => Product::active()->with('category')->orderByDesc('popularity')->latest('id')->take(4)->get(),
    ]);
})->name('home');

Route::get('/catalogo', [CatalogController::class, 'index'])->name('catalog');
Route::get('/catalogo/version', fn () => response()->json([
    'version' => Cache::get('catalog_version', '1'),
]))->name('catalog.version');
Route::get('/catalogo/{product:slug}', [CatalogController::class, 'show'])->name('catalog.show');

Route::middleware('auth')->group(function () {
    Route::post('/catalogo/{product:slug}/resenas', [CatalogController::class, 'storeReview'])->name('catalog.reviews.store');
    Route::get('/carrito', [CartController::class, 'index'])->name('cart');
    Route::post('/carrito/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::get('/mi-cuenta', [AccountController::class, 'index'])->name('account');
    Route::get('/mi-cuenta/editar', [AccountController::class, 'edit'])->name('account.edit');
    Route::patch('/mi-cuenta/editar', [AccountController::class, 'updateProfile'])->name('account.update');
    Route::put('/mi-cuenta/password', [AccountController::class, 'updatePassword'])->name('account.password');
    Route::patch('/mi-cuenta/datos-fiscales', [AccountController::class, 'updateFiscal'])->name('account.fiscal');
    Route::post('/mi-cuenta/avatar', [AccountController::class, 'updateAvatar'])->name('account.avatar');
    Route::post('/mi-cuenta/boveda', [AccountController::class, 'storeVault'])->name('account.vault');
    Route::get('/dashboard', fn () => auth()->user()->isAdmin() ? redirect()->route('admin.products.index') : redirect()->route('account'))->name('dashboard');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.products.index'))->name('home');
    Route::get('/productos', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/productos/crear', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/productos', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/productos/{product}/editar', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/productos/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::patch('/productos/{product}/estado', [AdminProductController::class, 'toggle'])->name('products.toggle');

    Route::get('/pedidos', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/pedidos/{order}/estado', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

    Route::get('/resenas', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/resenas/{review}/estado', [AdminReviewController::class, 'toggle'])->name('reviews.toggle');
    Route::delete('/resenas/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

    Route::get('/usuarios', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/usuarios/{user}/rol', [AdminUserController::class, 'updateRole'])->name('users.role');
    Route::delete('/usuarios/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
