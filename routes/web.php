<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;   // CRUD anggota
use App\Http\Controllers\KepsekController;    // Dashboard kepala sekolah
use App\Http\Controllers\HomeController;  
use App\Http\Controllers\BookController;
use App\Models\Book;
use App\Models\User as Member;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// Landing page (public, tanpa login)
Route::get('/', function () {
    // Jika user belum login → tampilkan landing umum
    if (!Auth::check()) {
        return view('landing');
    }

    // Jika login dan role anggota → tampilkan landing dengan sapaan
    if (Auth::user()->role === 'anggota') {
        return view('landing', ['user' => Auth::user()]);
    }

    // Jika admin/petugas → ke dashboard
    return redirect()->route('dashboard');
});

// Route::get('/', [HomeController::class, 'index'])->middleware('auth')->name('home');
Auth::routes();

Route::middleware(['auth', 'admin'])->group(function () {
// CRUD anggota
Route::resource('members', MemberController::class);

// dashboard admin
Route::get('/dashboard', function () {
    $jumlahBuku = Book::count();
    $jumlahAnggota = Member::where('role', 'anggota')->count();
    
    return view('admin.dashboard', compact('jumlahBuku', 'jumlahAnggota'));
    })->name('admin.dashboard');
});

// download QRcode
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('members/{member}/download-qr', [MemberController::class, 'downloadQr'])->name('members.downloadQr');
});

// Kepala Sekolah
Route::middleware(['auth', 'kepsekOradmin'])->group(function () {
    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
});

// Buku
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('books', BookController::class);
});

// Peminjaman
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('loans', LoanController::class);
    Route::get('loans/{id}/return', [LoanController::class, 'returnBook'])->name('loans.return');
});

// edit profile
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
});

// menampilkan info anggota berdasarkan QR code
Route::get('/anggota/{id}/info', [MemberController::class, 'info'])
    ->name('members.info');


// Scanner QR (public, tanpa login)
Route::get('/scan', function () {
    return view('scan'); // file resources/views/scan.blade.php
})->name('scan');

// QR Code scan landing page / info anggota
Route::get('/anggota/{id}/info', [MemberController::class, 'info'])->name('anggota.show');

// download kartu anggota
Route::get('members/{member}/download-card', [MemberController::class, 'downloadCard'])->name('members.downloadCard');
