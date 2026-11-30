<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProdiController;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Support\Facades\Route;

$dashboardHandler = function () {
    $title = 'Dashboard';
    $totalMahasiswa = Mahasiswa::count();
    $totalProdi = Prodi::count();

    return view('dashboard', compact('title', 'totalMahasiswa', 'totalProdi'));
};

Route::get('/', $dashboardHandler)->name('dashboard');
Route::get('/dashboard', $dashboardHandler);

Route::resource('mahasiswa', MahasiswaController::class);
Route::resource('prodi', ProdiController::class);
