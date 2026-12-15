<?php


use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


// ===== POV USER ===== //
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');
Route::get('/katalog-produk', [HomeController::class, 'katalogProduk'])->name('user.katalog-produk');
Route::get('/produk/{produk}', [HomeController::class, 'detailProduk'])->name('user.produk-detail');
Route::get('/keranjang', function () {return view('user.produk.cart');})->name('user.cart');
Route::get('/keranjang/checkout', [HomeController::class, 'checkout'])->name('user.cart.checkout');
Route::post('/checkout/proses', [HomeController::class, 'prosesCheckout'])->name('user.checkout.proses');
Route::post('/checkout/langsung/{produk}', [HomeController::class, 'checkoutLangsung'])->name('user.checkout.langsung');
Route::post('/keranjang/tambah/{produk}', [HomeController::class, 'tambahKeranjang'])->name('user.cart.add');
Route::post('/keranjang/tambah-jumlah/{id}', [HomeController::class, 'tambahJumlah'])->name('user.cart.tambah');
Route::post('/keranjang/kurang-jumlah/{id}', [HomeController::class, 'kurangJumlah'])->name('user.cart.kurang');
Route::post('/keranjang/hapus/{id}', [HomeController::class, 'hapusKeranjang'])->name('user.cart.hapus');

// ===== PENGARAH SETELAH LOGIN / REGISTER ===== //
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.beranda');
})->middleware('auth')->name('dashboard');

// ===== POV ADMIN (wajib login DAN role admin) ===== //
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('produk', ProdukController::class);
});

// ===== PROFILE ===== //
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__ . '/auth.php';