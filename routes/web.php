<?php

use App\Http\Controllers\AllowedIpController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DetailprofileController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\StokGudangController;
use App\Http\Controllers\SuplayerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

// ---ROUTES Welcome (Tidak perlu Login) ---
Route::get('/', fn() => view('welcome'));

Route::get('/login', fn() => view('auth.login'))->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', fn() => view('auth.register'))->name('register');
Route::post('/register', [AuthController::class, 'register']);

// --- ROUTES WAJIB Login dulu ---
Route::middleware(['auth', 'no-cache'])->group(function () {

    // 1. Verifikasi OTP (Hanya untuk Customer)
    Route::middleware(['checkrole:customer'])->group(function(){
        Route::get('/verify',[VerificationController::class, 'index'])->name('verify.index');
        Route::post('/verify', [VerificationController::class, 'store'])->name('verify.store');
        Route::get('/verify/{unique_id}',[VerificationController::class, 'show'])->name('verify.show');
        Route::put('/verify/{unique_id}',[VerificationController::class, 'update'])->name('verify.update');
    });

    // 2. Halaman Utama Customer (Hanya Customer Aktif)
    Route::middleware(['checkrole:customer', 'checkstatus'])->group(function(){
        Route::get('/customer', [CustomerController::class, 'customer']);
    });

    // 3. Halaman Admin & Staff
    Route::middleware(['checkrole:admin,staff', 'ipcheck'])->group(function () {

        // Route Detail Profile
        Route::prefix('profile')->as('profile.')->group(function(){
            Route::get('/detail', [DetailprofileController::class, 'index'])->name('detail');
            Route::get('/update-password/{id}', [DetailprofileController::class, 'show'])->name('update-password');
            Route::put('/update-password/{id}', [DetailprofileController::class, 'updatePassword'])->name('update-password');
        });
        
        // Route Dashboard & Transaksi
        // yang sebelumnya di protect oleh middleware CheckIP, sekarang sudah tidak perlu karena sudah di protect di level atas
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
        Route::get('/transaksi', [DashboardController::class, 'indextransaksi'])->name('dashboard.transaksi');

        // Route Kategori 
        Route::resource('kategori', KategoriController::class);
   

        // Route untuk kelola ip
        Route::get('/manage-ip', [AllowedIpController::class, 'index'])->name('manage_ip.index');
        Route::post('/manage-ip', [AllowedIpController::class, 'store'])->name('manage_ip.store');
        Route::delete('/manage-ip/{allowedIP}', [AllowedIpController::class, 'destroy'])->name('manage_ip.destroy');

        // Route Management User
        Route::prefix('user')->as('user.')->group(function(){
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/create', [UserController::class, 'create'])->name('create');
            Route::post('/', [UserController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
            Route::post('/{id}', [UserController::class, 'update'])->name('update');
            Route::delete('/{id}', [UserController::class, 'destroy'])->name('destroy');
        });

        // Route Management Product
        Route::prefix('product')->as('product.')->group(function () {
            Route::get('/', [ProdukController::class, 'index'])->name('index');
            Route::get('/create', [ProdukController::class, 'create'])->name('create');
            Route::post('/', [ProdukController::class, 'store'])->name('store');
            Route::get('/{id}', [ProdukController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [ProdukController::class, 'edit'])->name('edit');
            Route::put('/{id}', [ProdukController::class, 'update'])->name('update');
            Route::delete('/{id}', [ProdukController::class, 'destroy'])->name('destroy');
        });

        // Route Supplier
        Route::prefix('supplier')->as('supplier.')->group(function(){
            Route::get('/', [SuplayerController::class, 'indexsuplayer'])->name('index');
            Route::get('/create', [SuplayerController::class, 'create'])->name('create');
            Route::post('/', [SuplayerController::class, 'store'])->name('store');
            Route::get('/{id}', [SuplayerController::class, 'showsupplier'])->name('show');
            Route::get('/{id}/edit', [SuplayerController::class, 'edit'])->name('edit');
            Route::put('/{id}', [SuplayerController::class, 'update'])->name('update');
            Route::delete('/{id}', [SuplayerController::class, 'destroy'])->name('destroy');
        });

        // Route Stok Gudang
        Route::prefix('gudang')->as('gudang.')->group(function(){
            Route::get('/', [StokGudangController::class, 'index'])->name('index');
            Route::get('/create', [StokGudangController::class, 'create'])->name('create');
            Route::post('/', [StokGudangController::class, 'store'])->name('store');
            Route::get('/{id}', [StokGudangController::class, 'edit'])->name('edit');
            Route::put('/{id}', [StokGudangController::class, 'update'])->name('update');
            Route::delete('/{id}', [StokGudangController::class, 'destroy'])->name('destroy');
        });
        
        // Route Log Aktivitas (Hanya untuk Admin)
        Route::get('/audit-log', [AuditLogController::class, 'index'])->name('audit.index');
    });
    
        
});

// Logout Route
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

