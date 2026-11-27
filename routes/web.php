<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminKategoriController;
use App\Http\Controllers\AdminLaporanController;
use App\Http\Controllers\AdminProdukController;
use App\Http\Controllers\AdminTransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AdminAuthController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login/do', [AdminAuthController::class, 'doLogin'])->middleware('guest');
Route::get('logout', [AdminAuthController::class, 'logout'])->middleware('auth');

Route::get('/', function () {
    $user = auth()->user();

    if ($user->role === 'admin') {
        $stats = [
            'kategori' => \App\Models\Category::count(),
            'produk' => \App\Models\Product::count(),
            'transaksi' => \App\Models\Transaksi::count(),
            'penjualan' => \App\Models\Transaksi::sum('total'),
        ];
        $latest = \App\Models\Transaksi::with('user')->latest()->take(5)->get();
    } else {
        $stats = [
            'transaksi' => \App\Models\Transaksi::where('user_id', $user->id)->count(),
            'selesai' => \App\Models\Transaksi::where('user_id', $user->id)->where('status', 'selesai')->count(),
            'penjualan' => \App\Models\Transaksi::where('user_id', $user->id)->sum('total'),
            'produk' => \App\Models\Product::count(),
        ];
        $latest = \App\Models\Transaksi::where('user_id', $user->id)->latest()->take(5)->get();
    }

    $data = [
        'content' => 'admin.dashboard.index',
        'stats' => $stats,
        'latest' => $latest,
    ];
    return view('admin.layouts.wrapper', $data);
})->middleware('auth');

Route::prefix('/admin')->middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $stats = [
                'kategori' => \App\Models\Category::count(),
                'produk' => \App\Models\Product::count(),
                'transaksi' => \App\Models\Transaksi::count(),
                'penjualan' => \App\Models\Transaksi::sum('total'),
            ];
            $latest = \App\Models\Transaksi::with('user')->latest()->take(5)->get();
        } else {
            $stats = [
                'transaksi' => \App\Models\Transaksi::where('user_id', $user->id)->count(),
                'selesai' => \App\Models\Transaksi::where('user_id', $user->id)->where('status', 'selesai')->count(),
                'penjualan' => \App\Models\Transaksi::where('user_id', $user->id)->sum('total'),
                'produk' => \App\Models\Product::count(),
            ];
            $latest = \App\Models\Transaksi::where('user_id', $user->id)->latest()->take(5)->get();
        }

        $data = [
            'content' => 'admin.dashboard.index',
            'stats' => $stats,
            'latest' => $latest,
        ];
        return view('admin.layouts.wrapper', $data);
    });

    // Hanya administrator yang dapat mengelola user, kategori, produk, dan laporan
    Route::middleware('admin')->group(function () {
        Route::resource('/user', AdminUserController::class);
        Route::resource('/kategori', AdminKategoriController::class);
        Route::resource('/produk', AdminProdukController::class);
        Route::get('/laporan', [AdminLaporanController::class, 'index']);
    });

    // Pencarian produk untuk POS
    Route::get('/transaksi/cari-produk', [AdminTransaksiController::class, 'cariProduk']);

    // Transaksi dapat diakses oleh administrator dan user (kasir)
    Route::resource('transaksi', AdminTransaksiController::class);

    // Tambahan route transaksi detail & selesai
    Route::post('/transaksi/detail/tambah', [AdminTransaksiController::class, 'tambahDetail']);
    Route::get('/transaksi/detail/hapus/{id}', [AdminTransaksiController::class, 'hapusDetail']);
    Route::post('/transaksi/selesai/{id}', [AdminTransaksiController::class, 'selesai']);
    Route::get('/transaksi/{id}/struk', [AdminTransaksiController::class, 'struk'])->name('transaksi.struk');
});