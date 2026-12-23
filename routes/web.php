<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

use App\Models\User;

use App\Mail\SendEmail;

use Modules\Auth\Http\Controllers\AuthController;
use Modules\Core\Http\Controllers\HomeController;
use Modules\Core\Http\Controllers\ProfileController;
use Modules\Akademik\Http\Controllers\BeritaUserController;
use Modules\Core\Http\Controllers\api\ApiController;

use Modules\Akademik\Http\Controllers\admin\DosenController;
use Modules\Akademik\Http\Controllers\admin\MataKuliahController;
use Modules\Akademik\Http\Controllers\admin\BeritaController;
use Modules\Core\Http\Controllers\admin\ProfilProdiController;
use Modules\Core\Http\Controllers\admin\DashboardController;
use Modules\Karya\Http\Controllers\admin\ReviewController;
use Modules\Core\Http\Controllers\admin\AdminController;
use Modules\Karya\Http\Controllers\admin\KaryaCrudController;
use Modules\Karya\Http\Controllers\admin\KaryaValidationController;
use Modules\Karya\Http\Controllers\admin\KaryaExportController;
use Modules\Core\Http\Controllers\admin\KontakController;

// ============================================
// PUBLIC ROUTES (No Auth Required)
// ============================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [ProfilProdiController::class, 'showUser'])->name('tentang');
Route::redirect('/profil', '/tentang', 301);
Route::get('/dosen', [HomeController::class, 'dosen'])->name('homepage.dosen');
Route::get('/matakuliah', [MataKuliahController::class, 'indexUser'])->name('matakuliah.user');
Route::redirect('/kurikulum', '/matakuliah', 301);
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/agenda', [HomeController::class, 'agenda'])->name('agenda');
Route::get('/dokumen', [HomeController::class, 'dokumen'])->name('dokumen');
Route::get('/pendaftaran', [HomeController::class, 'pendaftaran'])->name('pendaftaran');
Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');
Route::post('/kontak', [HomeController::class, 'submitKontak'])->middleware('throttle:5,1')->name('kontak.submit');
Route::get('/kebijakan-privasi', [HomeController::class, 'privasi'])->name('privasi');
Route::get('/syarat-ketentuan', [HomeController::class, 'ketentuan'])->name('ketentuan');
Route::get('/sitemap.xml', [HomeController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [HomeController::class, 'robots'])->name('robots');

// Berita & Karya (Public)
Route::get('/berita', [BeritaUserController::class, 'index'])->name('berita.user');
Route::get('/berita/{id}', [BeritaUserController::class, 'show'])->name('berita.show');

Route::get('/karya', [KaryaCrudController::class, 'karyaUser'])->name('karya.public');
Route::get('/karya/{id}', [KaryaCrudController::class, 'userShow'])->name('karya.public.show');



// ============================================
// AUTH ROUTES (Login/Register/Password)
// ============================================
Route::get('/register', function () { return view('auth.register'); })->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.submit');

Route::get('/login', function () { return view('auth.login'); })->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/forgot-password', function () { return view('auth.forgot-password'); })->name('forgot-password');
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->middleware('throttle:3,1')->name('forgot-password.submit');
Route::get('/reset-password/{token}', [AuthController::class, 'resetPassword'])->name('reset-password');
Route::post('/reset-password/{token}', [AuthController::class, 'submitResetPassword'])->middleware('throttle:5,1')->name('reset-password.submit');

require __DIR__.'/auth.php';

// ============================================
// AUTHENTICATED USER ROUTES (Users & Admin)
// ============================================
Route::middleware(['auth'])->group(function () {
    // User Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Unggah Karya (User)
    Route::get('/unggah-karya', function () {
        $categories = \Modules\Karya\Models\Kategori::all();
        return view('pages.unggah', compact('categories'));
    })->name('unggah');
    Route::post('karya', [KaryaCrudController::class, 'store'])->name('karya.store');
    
    // Rating & Review (User)
    Route::post('/review', [ReviewController::class, 'store'])->name('review.store');
    
    // Notifications (User)
    Route::post('/notifications/read-all', [HomeController::class, 'readAllNotifications'])->name('notifications.read-all');
});

// ============================================
// ADMIN ROUTES (Butuh role:admin)
// ============================================
Route::middleware(['auth', 'role:admin,superadmin', 'throttle:admin'])->prefix('admin')->group(function () {
    
    // Dashboard Admin
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Mail Testing (Admin only - Local environment only)
    if (app()->isLocal()) {
        Route::get('/mail/send', function () {
            Mail::to('email_tujuan@gmail.com')->send(
                new SendEmail(url('/'), 'Admin Lokal', 60, 'Uji Coba Email Portal TRPL SV IPB')
            );
            return 'Email uji coba berhasil diproses melalui mailer: ' . config('mail.default');
        });
    }

    // ----------------------------------------
    // Rute yang membutuhkan prefix admin. di namanya (admin.berita.*, admin.matakuliah.*)
    // ----------------------------------------
    Route::name('admin.')->group(function () {
        Route::resource('berita', BeritaController::class);
        Route::post('berita/{id}/restore', [BeritaController::class, 'restore'])->name('berita.restore');
        Route::delete('berita/{id}/force-delete', [BeritaController::class, 'forceDelete'])->name('berita.force-delete');
        Route::resource('matakuliah', MataKuliahController::class);
        
        // Perbaikan celah keamanan Review (sudah dipindah ke dalam grup admin)
        Route::get('review', [ReviewController::class, 'index'])->name('review.index');
        Route::get('review/{id}', [ReviewController::class, 'show'])->name('review.show');
        Route::get('review/{id}/edit', [ReviewController::class, 'edit'])->name('review.edit');
        Route::put('review/{id}', [ReviewController::class, 'update'])->name('review.update');
        Route::delete('review/{id}', [ReviewController::class, 'destroy'])->name('review.destroy');
    });

    // ----------------------------------------
    // Rute Admin Lainnya (Namanya tidak memakai prefix admin.)
    // ----------------------------------------
    
    // Karya Management
    Route::get('karya/validasi', [KaryaValidationController::class, 'validation'])->name("karya.validasi");
    Route::get('karya/export', [KaryaExportController::class, 'exportExcel'])->name('karya.export');
    Route::get('karya/validasi/{id}', [KaryaValidationController::class, 'validationForm'])->name("karya.form");
    Route::post('karya/{id}/approve', [KaryaValidationController::class, 'approve'])->name('admin.karya.approve');
    Route::post('karya/{id}/reject', [KaryaValidationController::class, 'reject'])->name('admin.karya.reject');
    Route::post('karya/store-admin', [KaryaValidationController::class, 'storeAdmin'])->name('admin.karya.store-admin');
    Route::post('karya/{id}/restore', [KaryaCrudController::class, 'restore'])->name('admin.karya.restore');
    Route::delete('karya/{id}/force-delete', [KaryaCrudController::class, 'forceDelete'])->name('admin.karya.force-delete');
    Route::resource('karya', KaryaCrudController::class)->except(['store']);

    // Admin - Activity Log
    Route::get('/activity-logs', [\Modules\Core\Http\Controllers\admin\ActivityController::class, 'index'])->name('activity-logs.index');
    Route::post('/activity-logs/clear', [\Modules\Core\Http\Controllers\admin\ActivityController::class, 'clearLogs'])->name('admin.activity-logs.clear');

    // Admin - Info Prodi
    Route::resource('info-prodi', ProfilProdiController::class);
    Route::get('/info-prodi/{kodeProdi}/edit/{type}', [ProfilProdiController::class, 'editWithType'])->name('info-prodi.editType');

    // Dosen Management
    Route::get('dosen', [DosenController::class, 'index'])->name('dosen.index');
    Route::get('dosen/create', function () { return view('admin.dosen.create'); })->name('dosen.create');
    Route::post('dosen', [DosenController::class, 'store'])->name('dosen.store');
    Route::get('dosen/{id}', [DosenController::class, 'show'])->name('dosen.show');
    Route::get('dosen/{id}/edit', [DosenController::class, 'edit'])->name('dosen.edit');
    Route::put('dosen/{id}', [DosenController::class, 'update'])->name('dosen.update');
    Route::delete('dosen/{id}', [DosenController::class, 'destroy'])->name('dosen.destroy');

    // Ajuan Karya & Lihat Karya Pages
    Route::get('ajuankarya', [KaryaCrudController::class, 'ajuanKarya'])->name('ajuankarya');
    Route::get('lihatkarya', [KaryaCrudController::class, 'lihatKarya'])->name('lihatkarya');
    

    // Pengunjung Management
    Route::get('lihat-pengunjung', [AdminController::class, 'lihatPengunjung'])->name('lihatpengunjung');
    Route::get('export-pengunjung', [AdminController::class, 'exportPengunjung'])->name('pengunjung.export');
    Route::post('lihat-pengunjung/clear', [AdminController::class, 'clearVisitorLogs'])->name('pengunjung.clear');

    // Admin List & Management (Superadmin Only)
    Route::middleware(['role:superadmin'])->group(function () {
        Route::get('/list', [AdminController::class, 'index'])->name('admin.list');
        Route::post('/backup-database', [DashboardController::class, 'backupDatabase'])->name('admin.backup');
        Route::get('/create', [AdminController::class, 'create'])->name('admin.create');
        Route::post('/store', [AdminController::class, 'store'])->name('admin.store');
        Route::delete('/delete/{id}', [AdminController::class, 'destroy'])->name('admin.delete');
    });
});
