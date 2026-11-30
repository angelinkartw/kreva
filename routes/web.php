<?php

use App\Http\Controllers\Buyer\AiProductChatController;
use App\Http\Controllers\Buyer\BuyerProductChatController;
use App\Http\Controllers\BuyerCommerceController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FakePaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Seller\SellerProductChatController;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $databaseUnavailable = false;

    try {
        $featuredProducts = Product::query()
            ->visible()
            ->with(['category', 'store.owner', 'images'])
            ->withSum('variants', 'stock')
            ->whereHas('variants', fn ($query) => $query->where('stock', '>', 0))
            ->latest('products.created_at')
            ->limit(4)
            ->get();
    } catch (QueryException $exception) {
        Log::warning('Homepage could not load featured products because the database is unavailable.', [
            'exception' => $exception::class,
        ]);

        $featuredProducts = collect();
        $databaseUnavailable = true;
    }

    return view('welcome', compact('featuredProducts', 'databaseUnavailable'));
})->name('home');

Route::get('/marketplace', [ProductController::class, 'index'])->name('marketplace.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/users/{userId}', [AdminDashboardController::class, 'showUser'])->name('users.show');
    Route::get('/products/{productId}', [AdminDashboardController::class, 'showProduct'])->name('products.show');
    Route::delete('/products/{productId}', [AdminDashboardController::class, 'destroyProduct'])->name('products.destroy');
});

Route::middleware(['auth', 'account.type:buyer'])->group(function () {
    Route::get('/cart', [BuyerCommerceController::class, 'index'])->name('cart.index');
    Route::post('/cart/items', [BuyerCommerceController::class, 'add'])->name('cart.items.store');
    Route::put('/cart/items/{item}', [BuyerCommerceController::class, 'update'])->name('cart.items.update');
    Route::delete('/cart/items/{item}', [BuyerCommerceController::class, 'remove'])->name('cart.items.remove');
    Route::post('/checkout/buy-now', [BuyerCommerceController::class, 'buyNow'])->name('checkout.buy-now');
    Route::get('/checkout', [BuyerCommerceController::class, 'checkout'])->name('checkout.create');
    Route::post('/checkout/address', [BuyerCommerceController::class, 'storeAddress'])->name('checkout.addresses.store');
    Route::post('/checkout', [BuyerCommerceController::class, 'placeOrder'])->name('checkout.store');
    Route::get('/buyer/payments/{code}/fake', [FakePaymentController::class, 'show'])->name('buyer.fake-payment.show');
    Route::post('/buyer/payments/{code}/fake', [FakePaymentController::class, 'pay'])->name('buyer.fake-payment.pay');
    Route::get('/buyer/orders', [BuyerCommerceController::class, 'orders'])->name('buyer.orders.index');
    Route::get('/buyer/orders/{order}', [BuyerCommerceController::class, 'showOrder'])->name('buyer.orders.show');
});

Route::middleware(['auth', 'account.type:buyer'])->prefix('buyer')->name('buyer.')->group(function () {
    Route::get('/dashboard', [ProductController::class, 'buyerDashboard'])->name('dashboard');
    Route::post('/products/{slug}/chats', [BuyerProductChatController::class, 'start'])->name('products.chats.store');
    Route::post('/products/{slug}/ai-chat', [AiProductChatController::class, 'reply'])->name('products.ai-chat.reply');
    Route::delete('/products/{slug}/ai-chat', [AiProductChatController::class, 'clear'])->name('products.ai-chat.clear');
    Route::get('/chats', [BuyerProductChatController::class, 'index'])->name('chats.index');
    Route::get('/chats/{conversation}', [BuyerProductChatController::class, 'show'])->name('chats.show');
    Route::post('/chats/{conversation}/messages', [BuyerProductChatController::class, 'send'])->name('chats.messages.store');
});

Route::middleware(['auth', 'account.type:seller', 'non.employee'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/dashboard', [ProductController::class, 'dashboard'])->name('dashboard');
    Route::get('/chats', [SellerProductChatController::class, 'index'])->name('chats.index');
    Route::get('/chats/{conversation}', [SellerProductChatController::class, 'show'])->name('chats.show');
    Route::post('/chats/{conversation}/messages', [SellerProductChatController::class, 'send'])->name('chats.messages.store');

    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/', [ProductController::class, 'manage'])->name('index');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/', [ProductController::class, 'store'])->name('store');
        Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::put('/{product}', [ProductController::class, 'update'])->name('update');
        Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');
    });
});

Route::middleware(['auth', 'account.type:seller', 'verified', 'non.employee'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/enam-faktor', [DashboardController::class, 'enamFaktor'])
        ->name('dashboard.faktor');

    Route::get('/faktor/{id}', [DashboardController::class, 'detailFaktor'])
        ->name('dashboard.faktor-detail');

    Route::get('/rekomendasi', [DashboardController::class, 'rekomendasi'])
        ->name('dashboard.rekomendasi');

    Route::get('/tambah-umkm', [DashboardController::class, 'tambahUmkm'])
        ->name('dashboard.tambah-umkm');

    Route::post('/tambah-umkm', [DashboardController::class, 'simpanUmkm'])
        ->name('dashboard.simpan-umkm');

    Route::get('/manajemen-umkm', [DashboardController::class, 'manajemenUmkm'])->name('dashboard.manajemen-umkm');
    Route::get('/manajemen-karyawan/{id}', [DashboardController::class, 'manajemenKaryawan'])->name('dashboard.manajemen-karyawan');
    Route::get('/tambah-karyawan', [DashboardController::class, 'tambahKaryawan'])->name('dashboard.tambah-karyawan');
    Route::post('/tambah-karyawan', [DashboardController::class, 'simpanKaryawan'])->name('dashboard.simpan-karyawan');
});

Route::middleware(['auth', 'account.type:seller', 'verified'])->group(function () {
    Route::get('/asesmen', [DashboardController::class, 'asesmenOrganisasi'])->name('dashboard.asesmen');
    Route::post('/asesmen', [DashboardController::class, 'simpanAsesmen'])->name('dashboard.simpan-asesmen');
    Route::get('/asesmen/ringkasan-pdf', [DashboardController::class, 'unduhRingkasanAsesmenPdf'])->name('dashboard.asesmen-ringkasan-pdf');
});

Route::middleware(['auth', 'non.employee'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
