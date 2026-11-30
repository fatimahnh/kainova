<?php

use Illuminate\Support\Facades\Route;

// Public Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DokumentasiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PrestasiFrontendController;
use App\Http\Controllers\AlumniFrontendController;
use App\Http\Controllers\EcoProductController;
use App\Http\Controllers\EdukasiController;
use App\Http\Controllers\ProdukController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProdukController as AdminProdukController;
use App\Http\Controllers\Admin\KategoriProdukController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\AlumniController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\PrestasiController;
use App\Http\Controllers\Admin\DokumentasiController as AdminDokumentasiController;
use App\Http\Controllers\Admin\AISettingController;
use App\Http\Controllers\Admin\FasilitasController;
use App\Http\Controllers\Admin\KontakController;
use App\Http\Controllers\Admin\ArtikelController;

// Models
use App\Models\Guru;
use App\Models\Fasilitas;

/*
|--------------------------------------------------------------------------
| 1. PUBLIC FRONTEND ROUTES
|--------------------------------------------------------------------------
*/

// Home & Profil
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/profil', function () {
    $gurus = Guru::all();
    $fasilitas = Fasilitas::all();
    return view('frontend.profil', compact('gurus', 'fasilitas'));
})->name('profil');

// Product (menampilkan semua produk)
Route::get('/produk', [EcoProductController::class, 'index'])->name('produk');

// Redirect URL lama ke halaman Product
Route::redirect('/eco-product', '/produk');
Route::redirect('/produk-list', '/produk');

// Detail Produk
Route::get('/produk/{slug}', [ProdukController::class, 'detail'])->name('produk.detail');

// Edukasi
Route::get('/edukasi', [EdukasiController::class, 'index'])->name('edukasi');
Route::get('/edukasi/{slug}', [EdukasiController::class, 'show'])->name('edukasi.show');

Route::get('/dokumentasi', [DokumentasiController::class, 'index'])->name('dokumentasi');
Route::get('/prestasi', [PrestasiFrontendController::class, 'index'])->name('prestasi');
Route::get('/alumni', [AlumniFrontendController::class, 'index'])->name('alumni');

// Live Chat AI (PUBLIK - di luar group admin/auth)
Route::post('/chatbot/send', [AISettingController::class, 'testChat'])
    ->middleware('throttle:15,1')   // maks 15 request/menit per IP
    ->name('chatbot.send');

/*
|--------------------------------------------------------------------------
| 2. AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| 3. PROTECTED ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Management Resources
    Route::resource('produk', AdminProdukController::class);
    Route::resource('kategori', KategoriProdukController::class)->only(['index', 'store', 'destroy']);
    Route::resource('guru', GuruController::class);
    Route::resource('alumni', AlumniController::class)->parameters(['alumni' => 'alumni']);

    Route::resource('prestasi', PrestasiController::class);
    Route::resource('dokumentasi', AdminDokumentasiController::class);
    Route::resource('fasilitas', FasilitasController::class)
        ->parameters(['fasilitas' => 'fasilitas']);

    // Artikel Edukasi & Banner Carousel
    Route::resource('artikel', ArtikelController::class)->except(['show'])
        ->parameters(['artikel' => 'artikel']);
    Route::resource('banner', BannerController::class)->except(['show']);

    // AI Setting
    Route::get('/ai-setting', [AISettingController::class, 'index'])->name('ai-setting.index');
    Route::post('/ai-setting', [AISettingController::class, 'update'])->name('ai-setting.update');
    Route::post('/ai-setting/test', [AISettingController::class, 'testChat'])
        ->middleware('throttle:15,1')
        ->name('ai-setting.test');

    // Admin Kontak & Media Sosial
    Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
    Route::put('/kontak', [KontakController::class, 'update'])->name('kontak.update');
});