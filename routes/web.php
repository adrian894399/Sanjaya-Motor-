<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LeasingRuleController;
use App\Http\Controllers\Admin\MotorcycleController as AdminMotorcycleController;
use App\Http\Controllers\Admin\ShowroomController;
use App\Http\Controllers\Admin\SubmissionController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Public\CreditController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\MotorcycleDetailController;
use App\Http\Controllers\Public\SellController;
use App\Http\Controllers\Public\TicketController;
use App\Http\Controllers\Public\TradeInController;
use App\Http\Controllers\Public\WhatsappRedirectController;
use Illuminate\Support\Facades\Route;

Route::name('public.')->group(function (): void {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/katalog', [HomeController::class, 'catalog'])->name('catalog');

    Route::get('/motor/{motorcycle}', [MotorcycleDetailController::class, 'show'])->name('motorcycle.show');
    Route::post('/motor/{motorcycle}/booking', [MotorcycleDetailController::class, 'storeBooking'])->name('motorcycle.booking');

    Route::get('/hubungi-wa/{admin}', WhatsappRedirectController::class)->name('whatsapp.redirect');

    Route::get('/info-kredit', [CreditController::class, 'index'])->name('credit.index');
    Route::post('/info-kredit', [CreditController::class, 'store'])->name('credit.store');

    Route::get('/jual-motor', [SellController::class, 'index'])->name('sell.index');
    Route::post('/jual-motor', [SellController::class, 'store'])->name('sell.store');

    Route::get('/tukar-tambah', [TradeInController::class, 'index'])->name('trade-in.index');
    Route::post('/tukar-tambah', [TradeInController::class, 'store'])->name('trade-in.store');

    Route::get('/tiket/{ticketCode}', [TicketController::class, 'show'])->name('ticket.show');
});

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', fn () => redirect()->route(auth()->check() ? 'admin.dashboard' : 'admin.login'));
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // Logout untuk seluruh akun terautentikasi
    Route::middleware(['auth'])->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });

    // Master Leasing: Lihat (owner, finance, admin, marketing) & Kelola Penuh (owner, finance, admin)
    Route::middleware(['auth', 'role:owner,admin,finance,marketing'])
        ->prefix('master-leasing')
        ->name('master-leasing.')
        ->group(function (): void {
            Route::get('/', [LeasingRuleController::class, 'index'])->name('index');
            Route::get('/logs', [LeasingRuleController::class, 'logs'])->name('logs');

            Route::middleware(['role:owner,admin,finance'])->group(function (): void {
                Route::get('/create', [LeasingRuleController::class, 'create'])->name('create');
                Route::post('/', [LeasingRuleController::class, 'store'])->name('store');
                Route::get('/{leasingRule}/edit', [LeasingRuleController::class, 'edit'])->name('edit');
                Route::put('/{leasingRule}', [LeasingRuleController::class, 'update'])->name('update');
                Route::patch('/{leasingRule}/toggle', [LeasingRuleController::class, 'toggleStatus'])->name('toggle');
                Route::delete('/{leasingRule}', [LeasingRuleController::class, 'destroy'])->name('destroy');
            });
        });

    // Akses penuh operasional untuk Owner & Admin Showroom
    Route::middleware(['auth', 'role:owner,admin'])->group(function (): void {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/export-pdf', [DashboardController::class, 'exportPdf'])->name('dashboard.export-pdf');

        Route::get('/stok', [AdminMotorcycleController::class, 'index'])->name('motorcycles.index');
        Route::get('/stok/tambah', [AdminMotorcycleController::class, 'create'])->name('motorcycles.create');
        Route::post('/stok', [AdminMotorcycleController::class, 'store'])->name('motorcycles.store');
        Route::get('/stok/{motorcycle}/edit', [AdminMotorcycleController::class, 'edit'])->name('motorcycles.edit');
        Route::put('/stok/{motorcycle}', [AdminMotorcycleController::class, 'update'])->name('motorcycles.update');
        Route::delete('/stok/{motorcycle}/foto/{photo}', [AdminMotorcycleController::class, 'destroyPhoto'])->name('motorcycles.photo.destroy');
        Route::delete('/stok/{motorcycle}', [AdminMotorcycleController::class, 'destroy'])->name('motorcycles.destroy');
        Route::post('/stok/{motorcycle}/terjual', [AdminMotorcycleController::class, 'markSold'])->name('motorcycles.sold');
        Route::get('/stok/export-excel', [AdminMotorcycleController::class, 'exportCsv'])->name('motorcycles.export');

        Route::get('/pengajuan', [SubmissionController::class, 'index'])->name('submissions.index');
        Route::get('/pengajuan/export-excel', [SubmissionController::class, 'exportCsv'])->name('submissions.export');
        Route::patch('/pengajuan/{submission}/status', [SubmissionController::class, 'updateStatus'])->name('submissions.status');
        Route::post('/pengajuan/{submission}/beli', [SubmissionController::class, 'recordPurchase'])->name('submissions.purchase');
        Route::patch('/booking/{booking}/status', [SubmissionController::class, 'updateBookingStatus'])->name('bookings.status');

        Route::get('/transaksi/{transaction}/faktur', [TransactionController::class, 'invoice'])->name('transactions.invoice');
        Route::get('/transaksi/{transaction}/pdf', [TransactionController::class, 'downloadPdf'])->name('transactions.pdf');

        Route::get('/showroom', [ShowroomController::class, 'index'])->name('showroom.index');
        Route::post('/showroom/banners', [ShowroomController::class, 'storeBanner'])->name('showroom.banners.store');
        Route::patch('/showroom/banners/{banner}/toggle', [ShowroomController::class, 'toggleBanner'])->name('showroom.banners.toggle');
        Route::delete('/showroom/banners/{banner}', [ShowroomController::class, 'destroyBanner'])->name('showroom.banners.destroy');
        Route::put('/showroom/settings', [ShowroomController::class, 'updateSettings'])->name('showroom.settings.update');
    });

    // Khusus Owner: Kelola Akun Admin & Daftar Admin WhatsApp
    Route::middleware(['auth', 'role:owner'])->group(function (): void {
        Route::get('/akun', [UserController::class, 'index'])->name('users.index');
        Route::post('/akun', [UserController::class, 'store'])->name('users.store');
        Route::put('/akun/{user}', [UserController::class, 'update'])->name('users.update');
        Route::patch('/akun/{user}/toggle', [UserController::class, 'toggleActive'])->name('users.toggle');
        Route::patch('/akun/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
        Route::delete('/akun/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::post('/akun/wa-admins', [UserController::class, 'storeWaAdmin'])->name('users.wa.store');
        Route::put('/akun/wa-admins/{whatsappAdmin}', [UserController::class, 'updateWaAdmin'])->name('users.wa.update');
        Route::delete('/akun/wa-admins/{whatsappAdmin}', [UserController::class, 'destroyWaAdmin'])->name('users.wa.destroy');
    });
});
