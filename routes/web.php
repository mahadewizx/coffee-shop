<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

// Middleware
use App\Http\Middleware\RoleMiddleware;

// Auth Controllers
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\Admin\ProductAdminController;
use App\Http\Controllers\Admin\CategoryAdminController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\UserController;

// User Controllers
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\TransactionController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\CheckoutController;

// =============================
// LANDING PAGE
// =============================
Route::get('/', function () {
    return view('welcome');
});

// =============================
// AUTH ROUTES
// =============================
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Auth::routes();

// =============================
// REDIRECT SETELAH LOGIN
// =============================
Route::get('/redirect', function () {
    $role = Auth::user()->role ?? null;

    if ($role === 'admin') return redirect('/admin/dashboard');
    if ($role === 'user')  return redirect('/user/dashboard');

    return redirect('/login');
});

// =============================
// ADMIN ROUTES
// =============================
Route::prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', function (Request $request) {
    $middleware = new RoleMiddleware;

    return $middleware->handle($request, function ($request) {
        // Pastikan $request diteruskan ke controller
        return app(\App\Http\Controllers\Admin\DashboardAdminController::class)->index($request);
    }, 'admin');
})->name('dashboard');


    // -------------------------
    // Produk Admin
    // -------------------------
    Route::get('/products', function (Request $request) {
        $middleware = new RoleMiddleware;
        return $middleware->handle($request, function () {
            return app(ProductAdminController::class)->index();
        }, 'admin');
    })->name('products.index');

    Route::get('/products/create', function (Request $request) {
        $middleware = new RoleMiddleware;
        return $middleware->handle($request, function () {
            return app(ProductAdminController::class)->create();
        }, 'admin');
    })->name('products.create');

    Route::post('/products', function (Request $request) {
        $middleware = new RoleMiddleware;
        return $middleware->handle($request, function () use ($request) {
            return app(ProductAdminController::class)->store($request);
        }, 'admin');
    })->name('products.store');

    Route::get('/products/{product}/edit', function (Request $request, $product) {
        $middleware = new RoleMiddleware;
        return $middleware->handle($request, function () use ($product) {
            $product = Product::findOrFail($product);
            return app(ProductAdminController::class)->edit($product);
        }, 'admin');
    })->name('products.edit');

    Route::put('/products/{product}', function (Request $request, $product) {
        $middleware = new RoleMiddleware;
        return $middleware->handle($request, function () use ($request, $product) {
            $product = Product::findOrFail($product);
            return app(ProductAdminController::class)->update($request, $product);
        }, 'admin');
    })->name('products.update');

    Route::delete('/products/{product}', function (Request $request, $product) {
        $middleware = new RoleMiddleware;
        return $middleware->handle($request, function () use ($product) {
            $product = Product::findOrFail($product);
            return app(ProductAdminController::class)->destroy($product);
        }, 'admin');
    })->name('products.destroy');

    // -------------------------
    // Kategori Admin
    // -------------------------
    Route::get('/categories', function (Request $request) {
        $middleware = new RoleMiddleware;
        return $middleware->handle($request, function () {
            return app(CategoryAdminController::class)->index();
        }, 'admin');
    })->name('categories.index');

    Route::get('/categories/create', function (Request $request) {
        $middleware = new RoleMiddleware;
        return $middleware->handle($request, function () {
            return app(CategoryAdminController::class)->create();
        }, 'admin');
    })->name('categories.create');

    Route::post('/categories', function (Request $request) {
        $middleware = new RoleMiddleware;
        return $middleware->handle($request, function () use ($request) {
            return app(CategoryAdminController::class)->store($request);
        }, 'admin');
    })->name('categories.store');

    Route::get('/categories/{category}', function (Request $request, $category) {
        $middleware = new RoleMiddleware;
        return $middleware->handle($request, function () use ($category) {
            return app(CategoryAdminController::class)->show($category);
        }, 'admin');
    })->name('categories.show');

    Route::get('/categories/{category}/edit', function (Request $request, $category) {
        $middleware = new RoleMiddleware;
        return $middleware->handle($request, function () use ($category) {
            $category = Category::findOrFail($category);
            return app(CategoryAdminController::class)->edit($category);
        }, 'admin');
    })->name('categories.edit');

    Route::put('/categories/{category}', function (Request $request, $category) {
        $middleware = new RoleMiddleware;
        return $middleware->handle($request, function () use ($request, $category) {
            $category = Category::findOrFail($category);
            return app(CategoryAdminController::class)->update($request, $category);
        }, 'admin');
    })->name('categories.update');

    Route::delete('/categories/{category}', function (Request $request, $category) {
        $middleware = new RoleMiddleware;
        return $middleware->handle($request, function () use ($category) {
            $category = Category::findOrFail($category);
            return app(CategoryAdminController::class)->destroy($category);
        }, 'admin');
    })->name('categories.destroy');

Route::get('transactions', [AdminTransactionController::class,'index'])->name('transactions.index');
Route::patch('transactions/{id}/status', [AdminTransactionController::class,'updateStatus'])->name('transactions.updateStatus');

 Route::get('/users', [UserController::class, 'index'])->name('users.index');

 Route::get('settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');

});

// =============================
// USER ROUTES
// =============================
Route::prefix('user')->name('user.')->group(function () {

    // Dashboard User
   Route::get('/dashboard', function (Request $request) {
    $middleware = new RoleMiddleware;

    return $middleware->handle($request, function ($request) {
        return app(\App\Http\Controllers\User\UserDashboardController::class)
            ->index($request);
    }, 'user');
})->name('dashboard');


    // -------------------------
    // Cart User
    // -------------------------
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::put('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');

    // -------------------------
    // Transactions User
    // -------------------------
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions');

    // -------------------------
    // Checkout User
    // -------------------------
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.store');
    // Route::post('/buy-now', [CheckoutController::class, 'buyNow'])->name('buy.now');

    // Update qty
Route::put('/checkout/cart/{cart}', [CheckoutController::class, 'updateCartItem'])->name('checkout.updateCartItem');

// Hapus produk
Route::delete('/checkout/cart/{cart}', [CheckoutController::class, 'removeCartItem'])->name('checkout.removeCartItem');

 Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // Jika mau versi struk transaksi:
    Route::get('/transactions/{transaction}/struk', [TransactionController::class, 'struk'])
        ->name('transactions.struk');

});
