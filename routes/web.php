<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthenticatedSessionController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\SaranKritikController;
use App\Http\Controllers\ProfilUsahaController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\GambarMenuController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\MejaGambarController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\AdminReservationController;
use App\Http\Controllers\AdminController; // Add this import

Route::get('/', [LandingPageController::class, 'index']);

// Alternative way to define the routes (if above doesn't work)
Route::prefix('katalog')->name('home.katalog.')->group(function () {
    Route::get('/', [KatalogController::class, 'index'])->name('index');
    Route::get('/{id}', [KatalogController::class, 'show'])->name('detail');
});

// === RESERVATION ROUTES ===
Route::get('/reservasi', [ReservationController::class, 'create'])->name('reservasi.create');
Route::post('/reservasi', [ReservationController::class, 'store'])->name('reservasi.store');

// FIXED: Consistent routes untuk cek reservasi 
Route::get('/reservasi/cari', [ReservationController::class, 'showSearchForm'])
     ->name('reservasi.search-form');
     
Route::post('/reservasi/cari', [ReservationController::class, 'searchByInvoice'])
     ->name('reservasi.search');

// ALTERNATIVE: Bisa juga pakai route ini (pilih salah satu)
Route::get('/cek-reservasi', [ReservationController::class, 'showSearchForm'])
     ->name('cek-reservasi.form');
     
Route::post('/cek-reservasi', [ReservationController::class, 'searchByInvoice'])
     ->name('cek-reservasi.search');

// Upload bukti pembayaran
Route::post('/reservasi/upload-bukti', [ReservationController::class, 'uploadBukti'])
     ->name('reservasi.upload-bukti');

// Check payment status (API endpoint)
Route::post('/reservasi/check-payment', [ReservationController::class, 'checkPaymentStatus'])
     ->name('reservasi.check-payment');

// Time slot availability
Route::get('/reservasi/available-timeslots', [ReservationController::class, 'getAvailableTimeSlots'])
     ->name('reservasi.available-timeslots');

// After booking success page
Route::get('/after-booking', [ReservationController::class, 'afterBooking'])
     ->name('after_booking');

Route::get('/cekbayar', function () {
    return view('home.cekbayar');
});

// Menampilkan form input kritik & saran (User)
Route::get('/saran/add', [SaranKritikController::class, 'create'])->name('user.krisar.create');

// Menyimpan kritik & saran yang dikirim user
Route::post('/saran/add', [SaranKritikController::class, 'store'])->name('user.krisar.store');

// Rute login
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// Gunakan middleware auth dan AdminMiddleware untuk proteksi admin
Route::middleware(['auth', AdminMiddleware::class])->group(function () {
    // === ADMIN DASHBOARD ===
    Route::get('/admin', [AdminController::class, 'index'])->name('admin');
    
    // Dashboard API Endpoints
    Route::get('/admin/dashboard-stats', [AdminController::class, 'getDashboardStats'])->name('admin.dashboard-stats');
    Route::get('/admin/chart-data', [AdminController::class, 'getChartData'])->name('admin.chart-data');

    //Admin Makanan
    Route::get('/admin/makanan', [MenuController::class, 'index'])->name('admin.makanan.index');

    Route::post('/admin/makanan/store', [MenuController::class, 'store'])->name('admin.makanan.store');

    Route::delete('/admin/makanan/{id}', [MenuController::class, 'destroy'])->name('admin.makanan.destroy');

    // Tampilkan form edit
    Route::get('/admin/makanan/{id}/edit', [MenuController::class, 'edit'])->name('admin.makanan.edit');

    // Proses update data
    Route::put('/admin/makanan/{id}', [MenuController::class, 'update'])->name('admin.makanan.update');

    // Tampilkan gambar menu berdasarkan ID makanan
    Route::get('/admin/makanan/{id}/gambar', [GambarMenuController::class, 'index'])->name('admin.makanan.gambar');

    // Proses upload
    Route::post('/admin/makanan/gambar', [GambarMenuController::class, 'store'])->name('admin.makanan.gambar.store');

    // Hapus gambar
    Route::delete('/admin/makanan/gambar/{id}', [GambarMenuController::class, 'destroy'])->name('admin.makanan.gambar.destroy');

    Route::get('/admin/makanan/detail', function () {
        return view('admin.makanan.detail');
    })->name('admin.makanan.detail');

    //Fasilitas
    Route::get('/fasilitas', [FasilitasController::class, 'index'])->name('fasilitas.index');
    Route::post('/fasilitas', [FasilitasController::class, 'store'])->name('fasilitas.store');
    Route::get('/fasilitas/{id}/edit', [FasilitasController::class, 'edit'])->name('fasilitas.edit');
    Route::put('/fasilitas/{id}', [FasilitasController::class, 'update'])->name('fasilitas.update');
    Route::delete('/fasilitas/{id}', [FasilitasController::class, 'destroy'])->name('fasilitas.destroy');
    Route::get('/fasilitas/{id}/gambar', [FasilitasController::class, 'gambar'])->name('fasilitas.gambar');
    // Rute untuk menambah gambar pada fasilitas
    Route::post('admin/fasilitas/{fasilitasId}/gambar', [FasilitasController::class, 'storeImage'])->name('admin.fasilitas.storeImage');
    // Rute untuk menghapus gambar pada fasilitas
    Route::delete('admin/fasilitas/gambar/{id}', [FasilitasController::class, 'destroyImage'])->name('admin.fasilitas.destroyImage');

    //Admin Meja
    Route::resource('meja', MejaController::class);
    Route::get('{id}/gambar', [MejaGambarController::class, 'index'])->name('gambar.index');
    Route::post('gambar', [MejaGambarController::class, 'store'])->name('gambar.store');
    Route::delete('gambar/{id}', [MejaGambarController::class, 'destroy'])->name('gambar.destroy');

    //Kritik&Saran
    // Menampilkan semua kritik & saran (Admin)
    Route::get('/admin/krisar', [SaranKritikController::class, 'index'])->name('admin.krisar');

    // Menampilkan detail kritik & saran (Admin)
    Route::get('/admin/krisar/{id}', [SaranKritikController::class, 'show'])->name('admin.krisar.detail');

    // Menghapus kritik & saran (Admin)
    Route::delete('/admin/krisar/{id}', [SaranKritikController::class, 'destroy'])->name('admin.krisar.delete');

    //profil
    Route::get('/admin/profil/index', [ProfilUsahaController::class, 'index'])->name('admin.profil');
    Route::get('/admin/profil/edit', [ProfilUsahaController::class, 'edit'])->name('admin.profil.edit');
    Route::put('/admin/profil/update', [ProfilUsahaController::class, 'update'])->name('admin.profil.update'); 

    // === ADMIN RESERVATION ROUTES - COMPLETE & FIXED ===
    Route::prefix('admin')->group(function () {
        // Main reservation routes
        Route::get('/reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
        Route::get('/reservations/{id}', [AdminReservationController::class, 'show'])->name('reservations.show');
        
        // Status management
        Route::patch('/reservations/{id}/update-status', [AdminReservationController::class, 'updateStatus'])->name('reservations.update-status');
        Route::get('/reservations/{id}/status', [AdminReservationController::class, 'getReservationStatus'])->name('reservations.get-status');
        
        // Payment verification
        Route::patch('/reservations/{id}/verify-payment', [AdminReservationController::class, 'verifyPayment'])->name('reservations.verify-payment');
        
        // Reservation management
        Route::patch('/reservations/{id}', [AdminReservationController::class, 'update'])->name('reservations.update');
        Route::delete('/reservations/{id}', [AdminReservationController::class, 'destroy'])->name('reservations.destroy');
        
        // Bulk actions
        Route::post('/reservations/bulk-action', [AdminReservationController::class, 'bulkAction'])->name('reservations.bulk-action');
        
        // Real-time features
        Route::get('/reservations/new', [AdminReservationController::class, 'getNewReservations'])->name('reservations.new');
        
        // Export & Print
        Route::get('/reservations/{id}/print', [AdminReservationController::class, 'printInvoice'])->name('reservations.print');
        Route::get('/reservations/export', [AdminReservationController::class, 'exportData'])->name('reservations.export');
        
        // Payment proof
        Route::get('/reservations/{id}/payment-proof', [AdminReservationController::class, 'showPaymentProof'])->name('reservations.payment-proof');
    });
});