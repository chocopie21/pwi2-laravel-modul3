<?php

use Illuminate\Support\Facades\Route;

// Halaman Utama / Beranda
Route::get('/', function () {
    return view('pages.beranda');
});

// Rute Soal 1
Route::get('/profil', function () {
    return view('pages.profil');
});

// Rute Soal 2
Route::get('/home', function () {
    return view('pages.home', [
        'nim' => '707082400040'
    ]);
});

// Halaman About (dengan passing data status)
Route::get('/about', function () {
    return view('pages.about', [
        'nama'   => 'Ahmad Nafi Maulana Hamim',
        'nim'    => '707082400040',
        'kelas'  => 'TRM 48 03',
        'status' => 'Aktif',
    ]);
});

// Halaman Profile Integrasi
Route::get('/profile', function () {
    return view('pages.profile', [
        'nama'   => 'Ahmad Nafi Maulana Hamim',
        'nim'    => '707082400040',
        'kelas'  => 'TRM 48 03',
        'prodi'  => 'Teknologi Rekayasa Multimedia',
        'status' => 'Aktif',
    ]);
});