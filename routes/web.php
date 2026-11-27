<?php

// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\AuthController;
// use App\Http\Controllers\BarangController;
// use App\Http\Controllers\SatuanController;
// use App\Http\Controllers\CustomerController;
// use App\Http\Controllers\KategoriController;
// use App\Http\Controllers\DashboardController;

// /*
// |--------------------------------------------------------------------------
// | Web Routes
// |--------------------------------------------------------------------------
// |
// | Here is where you can register web routes for your application. These
// | routes are loaded by the RouteServiceProvider and all of them will
// | be assigned to the "web" middleware group. Make something great!
// |
// */

// // Route::get('/', function () {
// //     return view('dashboarddua');
// // });
// Route::get('/', [PublikController::class,'index']);
// Route::get('/dashboard', [DashboardController::class,'index'])->middleware('auth');
// // Route::get('auth', [AuthController::class,'index']);

// Route::get('home', [CustomerController::class,'index']);
// // Route::get('home/detail/{id}', [CustomerController::class,'detailproduk'])->name('detail');

// Route::get('product/{id}', [CustomerController::class, 'show']);
// // Route::get('home/category/{category}', [CustomerController::class,'showByCategory'])->name('category');
// // Route::get('/category/{id}', [CustomerController::class, 'category'])->name('category.products');
// Route::get('/category/{id}', [CustomerController::class, 'showByCategory']);
// Route::get('/keranjang', [CustomerController::class, 'keranjang']);



// Route::get('login', [AuthController::class, 'login'])->name('login');
// Route::post('login', [AuthController::class, 'authenticating']);
// Route::get('register', [AuthController::class, 'register'])->name('register');
// Route::post('register', [AuthController::class, 'registerProcess'])->name('registerProcess');

//     Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



// Route::resource('barang', BarangController::class);
// Route::resource('kategori', KategoriController::class);
// Route::resource('satuan', SatuanController::class);



use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\MutasiController;
use App\Http\Controllers\PublikController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\SuplierController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\VerifikasipembayaranController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Halaman Publik
Route::middleware('only_publik')->group(function () {
    Route::get('/', [PublikController::class, 'index']);
});

// Halaman yang memerlukan autentikasi admin
Route::middleware(['auth', 'only_admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::resource('barang', BarangController::class);
    Route::resource('suplier', SuplierController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('satuan', SatuanController::class);

    Route::get('/mutasi', [MutasiController::class, 'index'])->name('mutasi.index');

    Route::get('/pembelian/create', [PembelianController::class, 'create'])->name('purchase.create');
    Route::post('/pembelian', [PembelianController::class, 'store'])->name('purchase.store');
    Route::get('/history', [PembelianController::class, 'index']);
    Route::get('/barang/{id}/harga', [PembelianController::class, 'getHarga']);

    Route::get('/transaksiadmin', [VerifikasipembayaranController::class, 'showTransactions'])->name('transaksi.index');
    Route::get('/transaksis/{id}', [VerifikasipembayaranController::class, 'showTransaksi'])->name('transaksis.show');
    Route::patch('/transaksi/{id}/verify', [VerifikasipembayaranController::class, 'verifyTransaction'])->name('transaksi.verify');
    Route::get('/transaksi/{id}/bukti', [VerifikasipembayaranController::class, 'showBuktiPembayaran'])->name('transaksi.bukti');
});



Route::middleware(['auth', 'only_customer'])->group(function () {
    Route::get('/home', [CustomerController::class, 'index'])->name('home');
    Route::get('/product/{id}', [CustomerController::class, 'show'])->name('product.show');
    Route::get('/category/{id}', [CustomerController::class, 'showByCategory'])->name('category.show');

    Route::get('/keranjang', [CustomerController::class, 'cart'])->name('keranjang.index');
    Route::delete('/keranjang/{id}', [CustomerController::class, 'removeFromCart'])->name('cart.remove');
    Route::post('/add-to-cart/{productId}', [CustomerController::class, 'addToCart'])->name('cart.add');
    Route::patch('/keranjang/{id}', [CustomerController::class, 'updateCart'])->name('cart.update');

    Route::post('/checkout', [CustomerController::class, 'checkout'])->name('checkout');
    Route::get('/transaksi/{id}', [CustomerController::class, 'showTransaksi'])->name('transaksi.show');
    Route::post('/direct-checkout', [CustomerController::class, 'directCheckout'])->name('direct.checkout');
    Route::post('/transaksi/{id}/confirm', [CustomerController::class, 'confirmTransaction'])->name('transaksi.confirm');

      Route::get('/transaksi', [CustomerController::class, 'transaksi'])->name('transaksi.list');
    Route::get('/transaksi/{id}/details', [CustomerController::class, 'showTransactionDetails'])->name('transaksi.details');

     Route::get('/profile', [CustomerController::class, 'profile'])->name('profile');
});

// Rute untuk autentikasi
Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('login', [AuthController::class, 'authenticating']);
Route::get('register', [AuthController::class, 'register'])->name('register');
Route::post('register', [AuthController::class, 'registerProcess'])->name('registerProcess');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');




