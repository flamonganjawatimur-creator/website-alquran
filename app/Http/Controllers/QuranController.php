<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class QuranController extends Controller
{
    // Menampilkan Daftar 114 Surat
    public function index()
    {
        // Mengambil data dari API Publik EQuran.id
        $response = Http::get('https://equran.id/api/v2/surat');
        $suratList = $response->successful() ? $response->json()['data'] : [];

        return view('quran.index', compact('suratList'));
    }

    // Menampilkan Detail Surat & Ayat beserta Audio Qari
    public function show($nomor)
    {
        // Mengambil detail surat berdasarkan nomor (1-114)
        $response = Http::get("https://equran.id/api/v2/surat/{$nomor}");
        
        if (!$response->successful()) {
            abort(404, 'Surat tidak ditemukan');
        }

        $surat = $response->json()['data'];

        return view('quran.show', compact('surat'));
    }
}