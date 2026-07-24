<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('beranda');

Route::get('/profil', function () {
    return view('profil');
})->name('profil');

Route::get('/layanan', function () {
    return view('layanan');
})->name('layanan');

Route::get('/cara-pengajuan', function () {
    return view('cara-pengajuan');
})->name('cara-pengajuan');

Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');
