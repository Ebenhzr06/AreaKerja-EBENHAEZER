<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Authcontroller;
use App\Http\Controllers\Pelamarcontroller;
use App\Http\Controllers\Perusahaancontroller;
use App\Http\Controllers\Financecontroller;
use App\Http\Controllers\Dashboardcontroller;
use App\Http\Controllers\Tipskerjacontroller;
use App\Http\Controllers\Profilecontroller;
use App\Http\Controllers\Profilenonusercontroller;
use App\Http\Controllers\Eventcontroller;
use App\Http\Controllers\Nonusercontroller;
use Illuminate\Support\Facades\Http;

// ==============================
// ROUTES UNTUK GUEST (TIDAK LOGIN)
// ==============================

Route::get('/Dashboard', function () {
    return view('nonuser.content.landingpage.dashboard');
})->name('dashboard.guest');

// Tips kerja untuk guest
Route::get('/tips-kerja', function () {
    return view('nonuser.content.landingpage.tipskerja');
})->name('tipskerja.guest');

// Auth routes
Route::controller(Authcontroller::class)->group(function () {
    Route::get('/Login', 'login')->name('login');
    Route::post('/Login', 'loginAksi')->name('login.aksi');
    Route::get('/Sign-up', 'signup')->name('sign-up');
    Route::post('/Sign-up', 'signupSimpan')->name('sign-up.simpan');
});

// Redirect root ke dashboard guest
Route::get('/', function () {
    return redirect()->route('dashboard.guest');
});

// ==============================
// ROUTES UNTUK NONUSER (SUDAH LOGIN)
// ==============================
Route::middleware(['auth', 'role:Nonuser'])->group(function () {
    Route::get('/Member/Dashboard', [Nonusercontroller::class, 'dashboard'])->name('dashboard.nonuser');
    Route::get('/Member/Tips-Kerja', [Nonusercontroller::class, 'tipskerja'])->name('tipskerja.nonuser');
    Route::get('/Member/Tips-Kerja-All', [Nonusercontroller::class, 'tipskerjaall'])->name('tipskerjaall.nonuser');
    Route::get('/Member/Tips-Kerja/Detail/{id}', [Nonusercontroller::class, 'tipskerjadetail'])->name('tipskerjadetail.nonuser');
    Route::get('/Member/Talent-Hunter', [Nonusercontroller::class, 'talenthunter'])->name('talenthunter.nonuser');
    Route::get('/Member/Daftar-Kandidat', [Nonusercontroller::class, 'daftarkandidat'])->name('daftarkandidat.nonuser');
    Route::get('/Member/Pasang-Lowongan', [Nonusercontroller::class, 'pasanglowongan'])->name('pasanglowongan.nonuser');
    Route::get('/Member/Lowongan-Tersimpan', [Nonusercontroller::class, 'lowongantersimpan'])->name('lowongantersimpan.nonuser');
    Route::get('/Member/Lowongan-Tersimpan-Detail', [Nonusercontroller::class, 'lowongantersimpandetail'])->name('lowongantersimpandetail.nonuser');
    Route::get('/Member/Bantuan', [Nonusercontroller::class, 'bantuan'])->name('bantuan.nonuser');


    // alamat
    Route::get('/Member/Daftar-Alamat', [Profilenonusercontroller::class, 'daftaralamat'])->name('daftaralamat.nonuser');
    Route::put('/profile/alamat/update', [Profilenonusercontroller::class, 'updatealamat'])->name('profile.nonuser.update.alamat');
    // Route::get('/Member/Alamat', [Profilenonusercontroller::class, 'alamat'])->name('alamat.nonuser');
    Route::get('/Member/Alamat', [Profilenonusercontroller::class, 'alamat'])->name('alamat.nonuser');
    // PERBAIKAN: Route profile Nonuser dengan penamaan yang benar
    Route::prefix('Member/profile')->name('profile.nonuser.')->group(function () {
        Route::get('/', [ProfilenonuserController::class, 'edit'])->name('edit');
        Route::put('/', [ProfilenonuserController::class, 'update'])->name('update');
        Route::post('/photo', [ProfilenonuserController::class, 'updatePhoto'])->name('photo.update');
    });

    Route::prefix('Member/profile')->name('profile.nonuser.')->group(function () {
    Route::get('/', [ProfilenonuserController::class, 'edit'])->name('edit');
    Route::put('/', [ProfilenonuserController::class, 'update'])->name('update');
    Route::post('/photo', [ProfilenonuserController::class, 'updatePhoto'])->name('photo.update'); // Route khusus foto
});
});

// ==============================
// ROUTES UNTUK ADMIN (SUDAH LOGIN)
// ==============================
Route::middleware(['auth', 'role:Admin'])->group(function () {
    // Dashboard Admin
    Route::get('/Admin/Dashboard', [Dashboardcontroller::class, 'index'])->name('dashboard.admin');

    // Kandidat Management
    Route::get('/Admin/kandidat', [Pelamarcontroller::class, 'kandidat'])->name('kandidat');
    Route::get('/Admin/kandidat/detail/{id}', [Pelamarcontroller::class, 'kandidatdetail'])->name('kandidat.detail');
    Route::get('/Admin/calon-kandidat', [Pelamarcontroller::class, 'calonkandidat'])->name('calonkandidat');
    Route::get('/Admin/calon-kandidat/detail/{id}', [Pelamarcontroller::class, 'calonkandidatdetail'])->name('calonkandidat.detail');
    Route::get('/Admin/non-kandidat', [Pelamarcontroller::class, 'nonkandidat'])->name('nonkandidat');
    Route::get('/Admin/non-kandidat/detail/{id}', [Pelamarcontroller::class, 'nonkandidatdetail'])->name('nonkandidat.detail');

    // Hapus kandidat
    Route::get('/Admin/hapus-kandidat/{id}', [Pelamarcontroller::class, 'hapuskandidat'])->name('hapus.kandidat');
    Route::get('/Admin/hapus-calon-kandidat/{id}', [Pelamarcontroller::class, 'hapuscalonkandidat'])->name('hapus.calonkandidat');
    Route::get('/Admin/hapus-non-kandidat/{id}', [Pelamarcontroller::class, 'hapusnonkandidat'])->name('hapus.nonkandidat');

    // Perusahaan Management
    Route::get('/Admin/recruitment', [Perusahaancontroller::class, 'recruitment'])->name('recruitment');
    Route::get('/Admin/recruitment/detail/{id}', [Perusahaancontroller::class, 'recruitmentdetail'])->name('recruitment.detail');
    Route::get('/Admin/talent-hunter', [Perusahaancontroller::class, 'talenthunter'])->name('talenthunter');
    Route::get('/Admin/talent-hunter/detail/{id}', [Perusahaancontroller::class, 'talenthunterdetail'])->name('talenthunter.detail');
    Route::get('/Admin/perusahaan', [Perusahaancontroller::class, 'perusahaan'])->name('perusahaan');
    Route::get('/Admin/perusahaan/detail/{id}', [Perusahaancontroller::class, 'perusahaandetail'])->name('perusahaan.detail');
    Route::get('/Admin/hapus-recruitment/{id}', [Perusahaancontroller::class, 'hapusrecruitment'])->name('hapus.recruitment');
    Route::get('/Admin/hapus-perusahaan/{id}', [Perusahaancontroller::class, 'hapusperusahaan'])->name('hapus.perusahaan');

    // Finance Management
    Route::get('/Admin/koin', [Financecontroller::class, 'koin'])->name('koin');
    Route::get('/Admin/tunai', [Financecontroller::class, 'tunai'])->name('tunai');

    // Tips Kerja Management
    Route::get('/Admin/tipskerja/index', [Tipskerjacontroller::class, 'index'])->name('tipskerja');
    Route::get('/Admin/tipskerja/tambah', [Tipskerjacontroller::class, 'tambah'])->name('tipskerja.tambah');
    Route::post('/Admin/tipskerja/tambah/simpan', [Tipskerjacontroller::class, 'simpan'])->name('tipskerja.simpan');
    Route::get('/Admin/tipskerja/edit/{id}', [Tipskerjacontroller::class, 'edit'])->name('tipskerja.edit');
    Route::put('/Admin/tipskerja/{id}', [Tipskerjacontroller::class, 'update'])->name('tipskerja.update');
    Route::delete('/Admin/tipskerja/hapus', [Tipskerjacontroller::class, 'hapus'])->name('tipskerja.hapus');

    // Event Management
    Route::get('/Admin/event/index', [Eventcontroller::class, 'index'])->name('event');
    Route::get('/Admin/event/detail/{id}', [Eventcontroller::class, 'detail'])->name('event.detail');
    Route::get('/Admin/event/tambah', [Eventcontroller::class, 'tambah'])->name('event.tambah');
    Route::post('/Admin/event/tambah/simpan', [Eventcontroller::class, 'simpan'])->name('event.simpan');
    Route::get('/Admin/event/edit/{id}', [Eventcontroller::class, 'edit'])->name('event.edit');
    Route::put('/Admin/event/{id}', [Eventcontroller::class, 'update'])->name('event.update');
    Route::post('/Admin/event/{id}/toggle-status', [EventController::class, 'toggleStatus'])->name('event.toggleStatus');
    Route::delete('/Admin/event/hapus/{id}', [Eventcontroller::class, 'hapus'])->name('event.hapus');

    // Profile & API Wilayah (bisa diakses semua role yang login)
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::post('/photo', [ProfileController::class, 'updatePhoto'])->name('photo.update');
    });
});

// ==============================
// ROUTES UNTUK SEMUA USER YANG LOGIN
// ==============================
Route::middleware(['auth'])->group(function () {
    // Profile & API Wilayah (bisa diakses semua role yang login)

    Route::prefix('api-wilayah')->group(function () {
        Route::get('/provinces', function () {
            return Http::get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json')->json();
        });
        Route::get('/regencies/{provinceId}', function ($provinceId) {
            return Http::get("https://www.emsifa.com/api-wilayah-indonesia/api/regencies/{$provinceId}.json")->json();
        });
        Route::get('/districts/{regencyId}', function ($regencyId) {
            return Http::get("https://www.emsifa.com/api-wilayah-indonesia/api/districts/{$regencyId}.json")->json();
        });
        Route::get('/villages/{districtId}', function ($districtId) {
            return Http::get("https://www.emsifa.com/api-wilayah-indonesia/api/villages/{$districtId}.json")->json();
        });
    });

    // Logout
    Route::get('Logout', [Authcontroller::class, 'logout'])->name('logout');

     // Rute untuk menampilkan halaman alamat
    Route::get('/profile/alamat', [Profilenonusercontroller::class, 'alamat'])->name('profile.alamat');

    // Rute PUT untuk UPDATE Alamat
    Route::put('/profile/alamat/update', [Profilenonusercontroller::class, 'updatealamat'])->name('profile.nonuser.update.alamat');
});
// ==============================
// LOGOUT UNTUK SEMUA USER
// ==============================
// Route::get('Logout', [Authcontroller::class, 'logout'])->middleware('auth')->name('logout');
