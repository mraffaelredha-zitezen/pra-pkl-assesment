<?php

use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'studentCount' => Siswa::count(),
        'medicineCount' => Obat::count(),
        'visitCount' => Kunjungan::count(),
        'todayVisitCount' => Kunjungan::whereDate('tanggal_kunjungan', today())->count(),
        'recentVisits' => Kunjungan::with('student')
            ->latest('tanggal_kunjungan')
            ->limit(5)
            ->get(),
        'lowStockMedicines' => Obat::where('jumlah_stok', '<=', 10)
            ->orderBy('jumlah_stok')
            ->get(),
    ]);
})->middleware(['auth', 'verified', 'prevent-back-history'])->name('dashboard');

Route::middleware(['auth', 'prevent-back-history'])->group(function () {
    Route::resource('students', SiswaController::class);
    Route::resource('medicines', ObatController::class);
    Route::resource('visits', KunjunganController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
