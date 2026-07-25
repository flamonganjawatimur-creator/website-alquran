<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat {{ $surat['namaLatin'] }} - Al-Qur'an</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    @php
        // Generator Palet Warna Otomatis Berbasis Spektrum & Tier MLBB untuk 114 Surat
        $getMlbbTheme = function($nomor) {
            // Khusus Surat Pilihan / Utama diberikan kurasi warna spesial kelas Grandmaster - Mythic Immortal
            $specialThemes = [
                1 => ['bg' => '#030712', 'header' => 'linear-gradient(135deg, #082f49 0%, #0369a1 100%)', 'frame' => 'linear-gradient(to bottom right, #38bdf8, #0284c7, #0369a1, #0ea5e9)', 'accent' => '#38bdf8', 'glow' => 'rgba(56, 189, 248, 0.45)'],
                2 => ['bg' => '#0c0a09', 'header' => 'linear-gradient(135deg, #451a03 0%, #b45309 100%)', 'frame' => 'linear-gradient(to bottom right, #fde047, #ca8a04, #eab308, #facc15)', 'accent' => '#fde047', 'glow' => 'rgba(234, 179, 8, 0.45)'],
                36 => ['bg' => '#090514', 'header' => 'linear-gradient(135deg, #3b0764 0%, #7e22ce 100%)', 'frame' => 'linear-gradient(to bottom right, #e879f9, #9333ea, #c084fc, #d946ef)', 'accent' => '#e879f9', 'glow' => 'rgba(168, 85, 247, 0.45)'],
                18 => ['bg' => '#0f0507', 'header' => 'linear-gradient(135deg, #500724 0%, #9f1239 100%)', 'frame' => 'linear-gradient(to bottom right, #fb7185, #e11d48, #be123c, #f43f5e)', 'accent' => '#fb7185', 'glow' => 'rgba(225, 29, 72, 0.45)'],
                55 => ['bg' => '#022c22', 'header' => 'linear-gradient(135deg, #022c22 0%, #047857 100%)', 'frame' => 'linear-gradient(to bottom right, #4ade80, #15803d, #16a34a, #22c55e)', 'accent' => '#4ade80', 'glow' => 'rgba(34, 197, 94, 0.45)'],
                67 => ['bg' => '#180802', 'header' => 'linear-gradient(135deg, #7c2d12 0%, #c2410c 100%)', 'frame' => 'linear-gradient(to bottom right, #fb923c, #ea580c, #f97316, #fdba74)', 'accent' => '#fb923c', 'glow' => 'rgba(249, 115, 22, 0.45)'],
            ];

            if (isset($specialThemes[$nomor])) {
                return $specialThemes[$nomor];
            }

            // Algoritma presisi matematis untuk menghasilkan warna unik tiap nomor surat (1 s.d. 114)
            $hue = ($nomor * 43) % 360;
            $hue2 = ($hue + 50) % 360;
            $hue3 = ($hue + 100) % 360;

            return [
                'bg' => "hsl({$hue}, 35%, 5%)",
                'header' => "linear-gradient(135deg, hsl({$hue}, 75%, 16%) 0%, hsl({$hue2}, 80%, 26%) 100%)",
                'frame' => "linear-gradient(to bottom right, hsl({$hue}, 90%, 68%), hsl({$hue2}, 85%, 58%), hsl({$hue3}, 90%, 65%))",
                'accent' => "hsl({$hue}, 90%, 72%)",
                'glow' => "hsla({$hue}, 90%, 65%, 0.4)",
            ];
        };

        $t = $getMlbbTheme($surat['nomor']);
    @endphp

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-arabic { font-family: 'Amiri', serif; line-height: 2.8; }
        
        .cinematic-header {
            background: {!! $t['header'] !!};
            box-shadow: 0 0 30px {!! $t['glow'] !!};
        }
        
        /* Bingkai Kotak Skin / Rank MLBB dengan Presisi Sempurna */
        .mlbb-card-frame {
            position: relative;
            background: linear-gradient(145deg, rgba(13, 17, 23, 0.96), rgba(3, 7, 18, 0.98));
            border: 2px solid transparent;
            border-image: {!! $t['frame'] !!} 1;
            box-shadow: 0 0 22px {!! $t['glow'] !!}, inset 0 0 18px rgba(255, 255, 255, 0.03);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .mlbb-card-frame:hover {
            box-shadow: 0 0 35px {!! $t['accent'] !!}, inset 0 0 25px {!! $t['glow'] !!};
            transform: translateY(-2px);
        }

        .mlbb-card-frame::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            border: 1px dashed {{ $t['accent'] }}33;
            pointer-events: none;
            margin: 5px;
            border-radius: 8px;
        }

        /* Latar Belakang Arena Gaming Neon */
        .mlbb-bg-pattern {
            background-color: {{ $t['bg'] }};
            background-image: 
                radial-gradient(circle at 50% 15%, {{ $t['glow'] }} 0%, transparent 65%),
                radial-gradient(circle at 10% 90%, {{ $t['glow'] }} 0%, transparent 50%);
        }
    </style>
</head>
<body class="mlbb-bg-pattern text-slate-100 min-h-screen flex flex-col selection:bg-[{{ $t['accent'] }}] selection:text-slate-950">

    <!-- Header Surat Ala Game MLBB -->
    <header class="cinematic-header text-white shadow-2xl py-4 px-6 sticky top-0 z-50 flex justify-between items-center border-b border-slate-700/40 backdrop-blur-md bg-opacity-90">
        <!-- Tombol kembali diubah ke /surat -->
        <a href="/surat" class="bg-slate-900/90 hover:bg-slate-800 border border-slate-600 px-4 py-2 rounded-xl text-xs font-bold transition text-slate-200 flex items-center space-x-1 shadow-lg">
            <span>← KEMBALI KE DAFTAR SURAT</span>
        </a>
        <div class="text-center">
            <span class="text-[10px] tracking-widest uppercase font-extrabold px-2.5 py-0.5 rounded bg-black/50 text-[{{ $t['accent'] }}] border border-[{{ $t['accent'] }}]/40 shadow-inner">
                SURAT {{ $surat['nomor'] }}
            </span>
            <h1 class="text-lg md:text-xl font-black tracking-wider mt-1 text-white drop-shadow-md">
                {{ $surat['namaLatin'] }} <span class="font-arabic text-xl font-normal ml-1" style="color: {{ $t['accent'] }}">{{ $surat['nama'] }}</span>
            </h1>
        </div>
        <div class="w-16"></div>
    </header>

    <!-- Audio Murottal Panel -->
    <div class="bg-slate-900/95 border-b border-slate-800/80 py-3 px-6 shadow-xl flex flex-col md:flex-row justify-between items-center gap-3 backdrop-blur-md">
        <div class="flex items-center space-x-2">
            <span class="w-3 h-3 rounded-full animate-ping" style="background-color: {{ $t['accent'] }}"></span>
            <span class="text-xs font-bold tracking-wide text-slate-300 uppercase">Murottal Stream Channel:</span>
        </div>
        <audio controls class="w-full md:w-80 h-9">
            <source src="{{ $surat['audioFull']['05'] }}" type="audio/mpeg">
        </audio>
    </div>

    <!-- Container Utama -->
    <main class="max-w-4xl mx-auto px-4 py-10 flex-1 w-full space-y-8">

        <!-- Basmalah Card -->
        @if($surat['nomor'] != 9)
        <div class="mlbb-card-frame p-8 rounded-2xl text-center relative overflow-hidden shadow-2xl">
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-[{{ $t['accent'] }}]/10 to-transparent"></div>
            <p class="font-arabic text-3xl md:text-5xl font-bold tracking-wider drop-shadow-lg" style="color: {{ $t['accent'] }}">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</p>
        </div>
        @endif

        @foreach($surat['ayat'] as $ayat)
        <!-- Kartu Ayat Berbingkai Neon MLBB -->
        <div class="mlbb-card-frame p-6 md:p-9 rounded-2xl space-y-6">
            
            <!-- Baris Info Ayat & Audio -->
            <div class="flex justify-between items-center bg-slate-950/90 px-4 py-2.5 rounded-xl border border-slate-800">
                <span class="px-3.5 py-1 rounded-lg font-black text-xs shadow-inner tracking-wider" style="background-color: {{ $t['accent'] }}22; border: 1px solid {{ $t['accent'] }}; color: {{ $t['accent'] }}">
                    AYAT {{ $ayat['nomorAyat'] }}
                </span>
                <audio controls class="h-8 w-44 md:w-56">
                    <source src="{{ $ayat['audio']['05'] }}" type="audio/mpeg">
                </audio>
            </div>

            <!-- Teks Arab -->
            <div class="text-right py-4 px-2">
                <p class="font-arabic text-3xl md:text-4xl text-slate-100 tracking-wide leading-loose drop-shadow-md">{{ $ayat['teksArab'] }}</p>
            </div>

            <!-- Teks Latin -->
            <div class="space-y-1.5 pt-3 border-t border-slate-800/80">
                <p class="text-[10px] font-black tracking-widest uppercase" style="color: {{ $t['accent'] }}">Latin Transliteration</p>
                <p class="text-sm italic text-slate-300 font-light leading-relaxed">{{ $ayat['teksLatin'] }}</p>
            </div>

            <!-- Terjemahan -->
            <div class="space-y-1.5">
                <p class="text-[10px] font-black tracking-widest uppercase" style="color: {{ $t['accent'] }}">Indonesian Translation</p>
                <p class="text-sm text-slate-200 font-medium leading-relaxed">{{ $ayat['teksIndonesia'] }}</p>
            </div>
        </div>
        @endforeach

    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 border-t border-slate-800 text-slate-500 py-8 text-center text-xs tracking-wider">
        <p>&copy; 2026 Al-Qur'an Digital (Surat {{ $surat['nomor'] }})</p>
    </footer>

</body>
</html>