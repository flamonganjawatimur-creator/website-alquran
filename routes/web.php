<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

// Halaman Welcome / Landing Page Pertama Kali Buka Website
Route::get('/', function () {
    return view('quran.welcome');
});

// Halaman Daftar Surat (Lobby Utama Al-Qur'an)
Route::get('/surat', function () {
    try {
        // Menambahkan timeout 15 detik dan tanpa verifikasi SSL jika diperlukan
        $response = Http::timeout(15)->withoutVerifying()->get('https://equran.id/api/v2/surat');
        $suratList = $response->json()['data'] ?? [];
    } catch (\Exception $e) {
        $suratList = [];
    }
    return view('quran.index', compact('suratList'));
});

// Halaman Detail Surat dengan Penanganan Timeout & SSL
Route::get('/surat/{nomor}', function ($nomor) {
    try {
        $response = Http::timeout(15)->withoutVerifying()->get("https://equran.id/api/v2/surat/{$nomor}");
        $surat = $response->json()['data'] ?? [];
    } catch (\Exception $e) {
        // Jika gagal terhubung, arahkan kembali ke daftar surat dengan pesan error
        return redirect('/surat')->with('error', 'Koneksi ke server Al-Qur\'an timeout. Silakan coba lagi.');
    }
    
    return view('quran.show', compact('surat'));
})->name('surat.show');