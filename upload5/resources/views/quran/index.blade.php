<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Al-Qur'an Digital - 114 Surat Sinematik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-arabic { font-family: 'Amiri', serif; }
        .cinematic-gradient {
            background: linear-gradient(135deg, #064e3b 0%, #022c22 50%, #0f172a 100%);
        }
        .card-glow:hover {
            box-shadow: 0 10px 30px -10px rgba(16, 185, 129, 0.3);
            transform: translateY(-3px);
        }

        /* Header Mosque & Batik Relief Styles */
        .header-bg-container {
            position: absolute;
            inset: 0;
            z-index: 0;
            overflow: hidden;
        }

        .header-bg-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.35;
            filter: brightness(0.75) contrast(1.15) saturate(1.2);
            transform: scale(1.05);
            animation: header-pulse 20s infinite alternate ease-in-out;
        }

        @keyframes header-pulse {
            0% { transform: scale(1.02); }
            100% { transform: scale(1.08); }
        }

        .header-overlay {
            position: absolute;
            inset: 0;
            z-index: 1;
            background: 
                radial-gradient(circle at 50% 30%, rgba(16, 185, 129, 0.18) 0%, transparent 70%),
                radial-gradient(circle at 10% 80%, rgba(5, 150, 105, 0.12) 0%, transparent 50%),
                radial-gradient(circle at 90% 80%, rgba(5, 150, 105, 0.12) 0%, transparent 50%),
                linear-gradient(to bottom, rgba(6, 78, 59, 0.85), rgba(2, 44, 34, 0.92), rgba(15, 23, 42, 0.98));
        }

        .batik-relief-pattern {
            position: absolute;
            inset: 0;
            z-index: 2;
            opacity: 0.12;
            background-image: 
                radial-gradient(circle, rgba(253, 224, 71, 0.25) 1px, transparent 1px),
                radial-gradient(circle, rgba(16, 185, 129, 0.2) 1px, transparent 1px);
            background-size: 20px 20px, 40px 40px;
            background-position: 0 0, 10px 10px;
            pointer-events: none;
        }

        .calligraphy-medallion {
            background: linear-gradient(135deg, rgba(6, 78, 59, 0.85), rgba(2, 44, 34, 0.95));
            border: 2px solid #10b981;
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.3), inset 0 0 15px rgba(253, 224, 71, 0.1);
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col selection:bg-emerald-500 selection:text-white">

    <!-- Header Sinematik dengan Background Masjid, Batik Relief & Lafadz Allah-Muhammad -->
    <header class="text-white shadow-2xl py-14 px-6 text-center relative overflow-hidden border-b border-emerald-900/50">
        
        <!-- Background Layer Gambar Masjid Megah & Batik Relief -->
        <div class="header-bg-container">
            <img src="{{ asset('images/green_mosque_batik_header_bg.png') }}" class="header-bg-image" alt="Mosque Batik Header Background">
        </div>
        
        <div class="header-overlay"></div>
        <div class="batik-relief-pattern"></div>

        <div class="relative z-10 max-w-5xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6">
            
            <!-- Medali Lafadz ALLAH (Sisi Kiri) -->
            <div class="hidden md:flex flex-col items-center space-y-1 group">
                <div class="calligraphy-medallion w-20 h-20 rounded-full flex items-center justify-center border-amber-400/50 transition-all duration-300 group-hover:scale-105 group-hover:border-amber-400 group-hover:shadow-[0_0_25px_rgba(251,191,36,0.4)]">
                    <span class="font-arabic text-3xl text-amber-300 font-bold drop-shadow-md">اللّٰه</span>
                </div>
            </div>

            <!-- Konten Utama Header -->
            <div class="flex-1 space-y-3">
                <div class="inline-block">
                    <span class="px-4 py-1.5 text-xs font-semibold uppercase tracking-widest bg-emerald-500/20 text-emerald-300 rounded-full border border-emerald-500/40 shadow-inner backdrop-blur-md">
                        Digital Sanctuary
                    </span>
                </div>

                <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight bg-gradient-to-r from-emerald-200 via-white to-amber-300 bg-clip-text text-transparent drop-shadow-md">
                    Al-Qur'an Al-Karim
                </h1>
                
                <p class="text-slate-300 text-sm md:text-base font-light max-w-2xl mx-auto leading-relaxed">
                    Jelajahi 114 Surat penuh hikmah lengkap dengan terjemahan dan audio murottal sinematik.
                </p>
                
                <!-- Kotak Pencarian Modern -->
                <div class="pt-4 max-w-md mx-auto">
                    <input type="text" id="searchSurat" placeholder="Cari surat (Contoh: Al-Kahfi, Yasin)..." 
                        class="w-full bg-slate-900/85 border border-emerald-500/40 rounded-2xl px-5 py-3 text-sm text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-400/50 focus:border-emerald-400 shadow-inner backdrop-blur-md transition-all">
                </div>
            </div>

            <!-- Medali Lafadz MUHAMMAD (Sisi Kanan) -->
            <div class="hidden md:flex flex-col items-center space-y-1 group">
                <div class="calligraphy-medallion w-20 h-20 rounded-full flex items-center justify-center border-amber-400/50 transition-all duration-300 group-hover:scale-105 group-hover:border-amber-400 group-hover:shadow-[0_0_25px_rgba(251,191,36,0.4)]">
                    <span class="font-arabic text-3xl text-amber-300 font-bold drop-shadow-md">مُحَمَّد</span>
                </div>
            </div>

        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-12 flex-1 w-full">
        <div class="flex justify-between items-center mb-8 px-2">
            <h2 class="text-xl font-bold text-slate-200 tracking-wide border-l-4 border-emerald-500 pl-3">Daftar Seluruh Surat</h2>
            <span class="text-xs text-slate-400 bg-slate-900 px-3 py-1.5 rounded-lg border border-slate-800">114 Surat Ditampilkan</span>
        </div>

        <!-- Grid Kartu Surat Sinematik -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" id="suratGrid">
            @foreach($suratList as $surat)
            <a href="{{ route('surat.show', $surat['nomor']) }}" 
               class="surat-card bg-slate-900/60 hover:bg-slate-900 p-5 rounded-2xl border border-slate-800/80 transition-all duration-300 card-glow flex items-center justify-between group relative overflow-hidden backdrop-blur-sm"
               data-name="{{ strtolower($surat['namaLatin']) }}">
                
                <!-- Aksen Garis Cahaya di Samping Saat Hover -->
                <div class="absolute left-0 top-0 bottom-0 w-1 bg-emerald-500 opacity-0 group-hover:opacity-100 transition-opacity"></div>

                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500/10 to-emerald-500/20 border border-emerald-500/20 text-emerald-400 font-bold flex items-center justify-center text-sm group-hover:bg-emerald-500 group-hover:text-slate-950 transition-all shadow-sm">
                        {{ $surat['nomor'] }}
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-100 text-base group-hover:text-emerald-400 transition-colors">{{ $surat['namaLatin'] }}</h3>
                        <p class="text-xs text-slate-400 font-light mt-0.5">{{ $surat['arti'] }} • <span class="text-emerald-500/90 font-medium">{{ $surat['jumlahAyat'] }} Ayat</span></p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="font-arabic text-2xl font-bold text-emerald-300 group-hover:text-white transition-colors">{{ $surat['nama'] }}</span>
                    <p class="text-[10px] text-slate-500 tracking-wider uppercase mt-0.5">{{ $surat['tempatTurun'] ?? ($surat['tempatRevelasi'] ?? '') }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900/80 border-t border-slate-800 text-slate-500 py-8 text-center text-xs backdrop-blur-md">
        <p>&copy; 2026 Al-Qur'an Digital Karya Mahasiswa KKN Kelompok 14 Universitas KH Abdul Wahab Hasbullah</p>
        <p>Tambakberas Jombang Jawa Timur Indonesia</p>
    </footer>

    <!-- Script Filter Pencarian Cepat -->
    <script>
        document.getElementById('searchSurat').addEventListener('input', function(e) {
            let keyword = e.target.value.toLowerCase();
            let cards = document.querySelectorAll('.surat-card');
            
            cards.forEach(card => {
                let name = card.getAttribute('data-name');
                if(name.includes(keyword)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>