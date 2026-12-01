<?php

use App\Http\Controllers\Admin\HomeInformasiController;
use App\Http\Controllers\Admin\HomeLayananController;
use App\Http\Controllers\Admin\HomeMengenaiController;
use App\Http\Controllers\Admin\HomepageSlideController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\PublicInformationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InformationController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\Admin\HomeVideoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\HomeCtaController;
use App\Http\Controllers\InformationRequestController;
use App\Http\Controllers\Admin\InformationRequestController as AdminPermohonanController;
use App\Http\Controllers\InformationObjectionController;
use App\Http\Controllers\Admin\InformationObjectionController as AdminKeberatanController;
use App\Http\Controllers\Admin\HomeKeberatanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\LegalBasisController;
use App\Http\Controllers\LayananInformasiController;
// use App\Http\Controllers\Admin\PageController as AdminPageController; // aktifkan jika menu Halaman sudah dipasang

// Halaman utama website publik
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Profil PPID
Route::get('/profil-bupati', [PublicPageController::class, 'profilBupati'])->name('profil-bupati');
Route::get('/profil-wakil-bupati', [PublicPageController::class, 'profilWakilBupati'])->name('profil-wakil-bupati');
Route::get('/profil-sekda', [PublicPageController::class, 'profilSekda'])->name('profil-sekda');

// Halaman Sekilas PPID
Route::get('/profil-ppid', [PublicPageController::class, 'profil'])->name('profil');
Route::get('/visi-misi', [PublicPageController::class, 'visiMisi'])->name('visi-misi');
Route::get('/struktur-organisasi', [PublicPageController::class, 'struktur'])->name('struktur');
Route::get('/dasar-hukum', [PublicPageController::class, 'dasarHukum'])->name('dasar-hukum');

// Halaman Informasi Publik (daftar + per jenis + detail)
Route::get('/informasi-publik', [InformationController::class, 'index'])->name('informasi.index');
Route::get('/informasi-publik/berkala', [InformationController::class, 'berkala'])->name('informasi.berkala');
Route::get('/informasi-publik/setiap-saat', [InformationController::class, 'setiapSaat'])->name('informasi.setiap-saat');
Route::get('/informasi-publik/serta-merta', [InformationController::class, 'sertaMerta'])->name('informasi.serta-merta');
Route::get('/informasi-publik/dikecualikan', [InformationController::class, 'dikecualikan'])->name('informasi.dikecualikan');
Route::get('/informasi-publik/{slug}', [InformationController::class, 'show'])->name('informasi.show'); // harus paling bawah

// Halaman Standar Pelayanan
Route::get('/maklumat-pelayanan', [PublicPageController::class, 'maklumatPelayanan'])->name('maklumat-pelayanan');
Route::get('/standar-layanan-informasi-publik', [PublicPageController::class, 'standarLayanan'])->name('standar-layanan');

// Halaman Permohonan
Route::get('/permohonan-informasi', [InformationRequestController::class, 'create'])->name('permohonan.create');
Route::post('/permohonan-informasi', [InformationRequestController::class, 'store'])->middleware('throttle:5,1')->name('permohonan.store');
Route::get('/permohonan-informasi/berhasil', [InformationRequestController::class, 'sukses'])->name('permohonan.sukses');
Route::get('/cek-permohonan', [InformationRequestController::class, 'cek'])->name('permohonan.cek');

// Halaman Keberatan
Route::get('/pengajuan-keberatan', [InformationObjectionController::class, 'create'])->name('keberatan.create');
Route::post('/pengajuan-keberatan', [InformationObjectionController::class, 'store'])->middleware('throttle:5,1')->name('keberatan.store');
Route::get('/pengajuan-keberatan/berhasil', [InformationObjectionController::class, 'sukses'])->name('keberatan.sukses');
Route::get('/cek-keberatan', [InformationObjectionController::class, 'cek'])->name('keberatan.cek');

// Halaman Berita
Route::get('/berita', [NewsController::class, 'index'])->name('berita.index');
Route::get('/berita/{news}', [NewsController::class, 'show'])->name('berita.show');

// Halaman Kontak
Route::get('/kontak', [PublicPageController::class, 'kontak'])->name('kontak');

Route::prefix('informasi-publik')->name('informasi.')->group(function () {
    Route::get('/', [InformationController::class, 'index'])->name('index');
    Route::get('/berkala', [InformationController::class, 'berkala'])->name('berkala');
    Route::get('/setiap-saat', [InformationController::class, 'setiapSaat'])->name('setiap-saat');
    Route::get('/serta-merta', [InformationController::class, 'sertaMerta'])->name('serta-merta');
    Route::get('/dikecualikan', [InformationController::class, 'dikecualikan'])->name('dikecualikan');
    Route::get('/detail/{slug}', [InformationController::class, 'show'])->name('show');
});

Route::prefix('layanan-informasi')->name('layanan.')->group(function () {
    Route::get('/mekanisme', [LayananInformasiController::class, 'mekanisme'])->name('mekanisme');
    Route::get('/upaya-keberatan', [LayananInformasiController::class, 'upaya'])->name('upaya');
    Route::get('/ppid-pelaksana', [LayananInformasiController::class, 'pelaksana'])->name('pelaksana');
});

// Area administrator PPID
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {

        // Beranda: slide gambar
        Route::resource('homepage/slides', HomepageSlideController::class)
            ->names('homepage.slides');

        // Beranda: ikon "Informasi Publik"  -> admin.homepage.informasi.*
        Route::resource('homepage/informasi', HomeInformasiController::class)
            ->names('homepage.informasi')
            ->parameters(['informasi' => 'item'])
            ->except(['show']);

        Route::resource('informasi', PublicInformationController::class)
            ->parameters(['informasi' => 'information'])
            ->except(['show']);

        Route::resource('berita', AdminNewsController::class)
            ->parameters(['berita' => 'news'])
            ->except(['show']);

        Route::resource('homepage/layanan', HomeLayananController::class)
            ->names('homepage.layanan')
            ->parameters(['layanan' => 'item'])
            ->except(['show']);

        Route::get('homepage/mengenai', [HomeMengenaiController::class, 'edit'])->name('homepage.mengenai.edit');
        Route::put('homepage/mengenai', [HomeMengenaiController::class, 'update'])->name('homepage.mengenai.update');

        Route::resource('homepage/videos', HomeVideoController::class)
            ->names('homepage.videos')
            ->parameters(['videos' => 'video'])
            ->except(['show']);

        Route::get('permohonan/{permohonan}/ktp', [AdminPermohonanController::class, 'ktp'])->name('permohonan.ktp');
        Route::resource('permohonan', AdminPermohonanController::class)
            ->only(['index', 'show', 'update', 'destroy'])
            ->parameters(['permohonan' => 'permohonan']);

        Route::resource('keberatan', AdminKeberatanController::class)
            ->only(['index', 'show', 'update', 'destroy'])
            ->parameters(['keberatan' => 'keberatan']);

        Route::get('homepage/permohonan', [HomeCtaController::class, 'edit'])->name('homepage.permohonan.edit');
        Route::put('homepage/permohonan', [HomeCtaController::class, 'update'])->name('homepage.permohonan.update');

        Route::get('homepage/keberatan', [HomeKeberatanController::class, 'edit'])->name('homepage.keberatan.edit');
        Route::put('homepage/keberatan', [HomeKeberatanController::class, 'update'])->name('homepage.keberatan.update');

        Route::resource('halaman', AdminPageController::class)
            ->only(['index', 'edit', 'update'])
            ->parameters(['halaman' => 'page']);

        Route::get('dasar-hukum', [LegalBasisController::class, 'index'])->name('dasar-hukum.index');
        Route::post('dasar-hukum/grup', [LegalBasisController::class, 'storeGroup'])->name('dasar-hukum.grup.store');
        Route::put('dasar-hukum/grup/{group}', [LegalBasisController::class, 'updateGroup'])->name('dasar-hukum.grup.update');
        Route::delete('dasar-hukum/grup/{group}', [LegalBasisController::class, 'destroyGroup'])->name('dasar-hukum.grup.destroy');
        Route::post('dasar-hukum/grup/{group}/dokumen', [LegalBasisController::class, 'storeDocument'])->name('dasar-hukum.dokumen.store');
        Route::put('dasar-hukum/dokumen/{document}', [LegalBasisController::class, 'updateDocument'])->name('dasar-hukum.dokumen.update');
        Route::delete('dasar-hukum/dokumen/{document}', [LegalBasisController::class, 'destroyDocument'])->name('dasar-hukum.dokumen.destroy');

        Route::resource('pengguna', UserController::class)
            ->parameters(['pengguna' => 'user'])
            ->except(['show']);

        Route::get('pengaturan', [SettingController::class, 'edit'])->name('pengaturan');
        Route::put('pengaturan', [SettingController::class, 'update'])->name('pengaturan.update');

        // Halaman (gambar & teks profil, visi misi, dll). Aktifkan jika sudah dipasang:
        // Route::resource('halaman', AdminPageController::class)
        //     ->only(['index', 'edit', 'update'])
        //     ->parameters(['halaman' => 'page']);

    });
});

// Pengaturan profil akun
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


require __DIR__.'/auth.php';