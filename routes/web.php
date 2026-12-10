<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\ProfileController;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $nonWhiteMug = Product::active()
        ->with('category')
        ->where('name', 'not like', '%Taza Blanca%')
        ->whereHas('category', fn ($q) => $q->whereNotIn('slug', ['sudaderas', 'camisetas']))
        ->orderByDesc('popularity')
        ->latest('id')
        ->take(3)
        ->get();

    $hoodie = Product::active()
        ->with('category')
        ->whereHas('category', fn ($q) => $q->where('slug', 'sudaderas'))
        ->orderByDesc('popularity')
        ->latest('id')
        ->first();

    $featuredProducts = $nonWhiteMug->when($hoodie, fn ($c) => $c->push($hoodie));

    if ($featuredProducts->count() < 4) {
        $extra = Product::active()
            ->with('category')
            ->whereNotIn('id', $featuredProducts->pluck('id'))
            ->where('name', 'not like', '%Taza Blanca%')
            ->orderByDesc('popularity')
            ->latest('id')
            ->take(4 - $featuredProducts->count())
            ->get();
        $featuredProducts = $featuredProducts->concat($extra);
    }

    return view('landing', [
        'featuredProducts' => $featuredProducts,
    ]);
})->name('home');

Route::get('/catalogo', [CatalogController::class, 'index'])->name('catalog');
Route::get('/catalogo/version', fn () => response()->json([
    'version' => Cache::get('catalog_version', '1'),
]))->name('catalog.version');
Route::get('/catalogo/{product:slug}', [CatalogController::class, 'show'])->name('catalog.show');

// Pago real con Stripe Checkout (modo de prueba)
Route::get('/pago/exito', [StripeController::class, 'success'])->name('stripe.success');
Route::get('/pago/cancelado', [StripeController::class, 'cancel'])->name('stripe.cancel');
Route::post('/webhook/stripe', [StripeController::class, 'webhook'])->name('stripe.webhook');

Route::get('/terminos-y-condiciones', fn () => view('legal.show', ['slug' => 'terms', 'title' => 'Términos y Condiciones de Servicio']))->name('legal.terms');
Route::get('/aviso-de-privacidad', fn () => view('legal.show', ['slug' => 'privacy', 'title' => 'Aviso de Privacidad Integral']))->name('legal.privacy');
Route::get('/politicas-de-reimpresion', fn () => view('legal.show', ['slug' => 'reprint', 'title' => 'Políticas de Reimpresión y Garantía']))->name('legal.reprint');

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
    Route::post('/mi-cuenta/boveda/personalizacion', [AccountController::class, 'uploadProductDesign'])->name('account.vault.upload');
    Route::delete('/mi-cuenta/boveda/{vaultItem}', [AccountController::class, 'destroyVault'])->name('account.vault.destroy');
    // Segundo factor de autenticación (TOTP con Google Authenticator, opcional)
    Route::get('/mi-cuenta/seguridad', [\App\Http\Controllers\TwoFactorController::class, 'show'])->name('account.security');
    Route::post('/mi-cuenta/seguridad/activar', [\App\Http\Controllers\TwoFactorController::class, 'enable'])->name('account.security.enable');
    Route::post('/mi-cuenta/seguridad/confirmar', [\App\Http\Controllers\TwoFactorController::class, 'confirm'])->name('account.security.confirm');
    Route::post('/mi-cuenta/seguridad/desactivar', [\App\Http\Controllers\TwoFactorController::class, 'disable'])->name('account.security.disable');
    Route::post('/mi-cuenta/seguridad/codigos', [\App\Http\Controllers\TwoFactorController::class, 'regenerateCodes'])->name('account.security.codes');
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
