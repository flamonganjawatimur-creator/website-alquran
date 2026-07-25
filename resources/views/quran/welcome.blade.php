<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Al-Qur'an Digital - Edisi Spesial Original</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        html, body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            overflow: hidden !important; 
            height: 100vh !important;
            max-height: 100vh !important;
            width: 100vw !important;
            margin: 0 !important;
            padding: 0 !important;
            position: fixed !important;
            touch-action: none !important;
            -ms-touch-action: none !important;
            overscroll-behavior: none !important;
        }
        .font-arabic { font-family: 'Amiri', serif; }
        
        .welcome-bg {
            background-color: #0c0a09;
            background-image: 
                radial-gradient(circle at 50% 30%, rgba(217, 119, 6, 0.2) 0%, transparent 60%),
                radial-gradient(circle at 80% 80%, rgba(180, 83, 9, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 20% 70%, rgba(146, 64, 14, 0.1) 0%, transparent 50%);
        }

        /* Kartu dengan Sentuhan Corak Batik di Bingkai */
        .quran-card {
            background: linear-gradient(145deg, rgba(28, 25, 23, 0.96), rgba(12, 10, 9, 0.99));
            border: 3px solid #d97706;
            background-image: 
                radial-gradient(circle, rgba(253, 224, 71, 0.08) 10%, transparent 10%),
                radial-gradient(circle, rgba(217, 119, 6, 0.08) 10%, transparent 10%);
            background-size: 24px 24px;
            background-position: 0 0, 12px 12px;
            box-shadow: 0 0 45px rgba(217, 119, 6, 0.3), inset 0 0 25px rgba(253, 224, 71, 0.06);
            position: relative;
        }

        /* Ornamen Sudut Batik Klasik */
        .quran-card::before {
            content: '';
            position: absolute;
            inset: 6px;
            border: 1.5px dashed rgba(253, 224, 71, 0.35);
            pointer-events: none;
            border-radius: 12px;
        }

        .btn-quran {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            box-shadow: 0 0 20px rgba(217, 119, 6, 0.4);
            transition: all 0.3s ease;
        }

        .btn-quran:hover {
            box-shadow: 0 0 30px #fde047, 0 0 50px #d97706;
            transform: translateY(-2px) scale(1.02);
        }

        /* Cinematic Background Styles */
        .cinematic-bg-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            overflow: hidden;
            background-color: #060504;
        }

        .cinematic-bg-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.85;
            filter: brightness(0.9) contrast(1.18) saturate(1.1);
            animation: ken-burns 45s infinite alternate ease-in-out;
            transform-origin: center center;
        }

        .cinematic-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: 
                radial-gradient(circle at 50% 50%, rgba(217, 119, 6, 0.12) 0%, transparent 60%),
                radial-gradient(circle at 10% 20%, rgba(180, 83, 9, 0.08) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(251, 191, 36, 0.05) 0%, transparent 50%),
                linear-gradient(to bottom, rgba(6, 5, 4, 0.3), rgba(6, 5, 4, 0.75));
            pointer-events: none;
        }

        /* Floating Dust Particles */
        .particles-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            bottom: -20px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(253, 224, 71, 0.45) 0%, rgba(217, 119, 6, 0) 70%);
            box-shadow: 0 0 10px rgba(253, 224, 71, 0.25);
            opacity: 0;
            animation: float-particle 20s infinite linear;
        }

        @keyframes ken-burns {
            0% {
                transform: scale(1.0) translate(0, 0);
            }
            100% {
                transform: scale(1.07) translate(-1%, -1%);
            }
        }

        @keyframes float-particle {
            0% {
                transform: translateY(0) translateX(0) scale(0.8);
                opacity: 0;
            }
            10% {
                opacity: 0.6;
            }
            90% {
                opacity: 0.6;
            }
            100% {
                transform: translateY(-110vh) translateX(40px) scale(1.2);
                opacity: 0;
            }
        }

        .p1 { left: 8%; width: 5px; height: 5px; animation-duration: 22s; animation-delay: 0s; }
        .p2 { left: 23%; width: 3px; height: 3px; animation-duration: 26s; animation-delay: 3s; }
        .p3 { left: 38%; width: 6px; height: 6px; animation-duration: 19s; animation-delay: 7s; }
        .p4 { left: 53%; width: 4px; height: 4px; animation-duration: 29s; animation-delay: 1.5s; }
        .p5 { left: 68%; width: 6px; height: 6px; animation-duration: 24s; animation-delay: 9s; }
        .p6 { left: 83%; width: 5px; height: 5px; animation-duration: 21s; animation-delay: 4.5s; }
        .p7 { left: 14%; width: 4px; height: 4px; animation-duration: 25s; animation-delay: 11s; }
        .p8 { left: 47%; width: 6px; height: 6px; animation-duration: 23s; animation-delay: 5s; }
        .p9 { left: 73%; width: 3px; height: 3px; animation-duration: 28s; animation-delay: 10s; }
        .p10 { left: 91%; width: 7px; height: 7px; animation-duration: 18s; animation-delay: 13s; }

        /* Relief Masjid Mewah Berkilau di Sudut Frame */
        .mosque-frame-container {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: -1;
            overflow: hidden;
        }

        .mosque-corner {
            position: absolute;
            pointer-events: none;
            opacity: 0.85;
            filter: drop-shadow(0 0 12px rgba(245, 158, 11, 0.45));
        }

        .mosque-top-left {
            top: -10px;
            left: -10px;
            width: 260px;
            height: 260px;
            animation: shimmer-glow 4s infinite alternate ease-in-out;
        }

        .mosque-top-right {
            top: -10px;
            right: -10px;
            width: 260px;
            height: 260px;
            transform: scaleX(-1);
            animation: shimmer-glow 4.5s infinite alternate ease-in-out;
        }

        .mosque-bottom-left {
            bottom: -10px;
            left: -10px;
            width: 240px;
            height: 240px;
            transform: scaleY(-1);
            animation: shimmer-glow 5s infinite alternate ease-in-out;
        }

        .mosque-bottom-right {
            bottom: -10px;
            right: -10px;
            width: 240px;
            height: 240px;
            transform: scale(-1, -1);
            animation: shimmer-glow 3.8s infinite alternate ease-in-out;
        }

        @keyframes shimmer-glow {
            0% {
                filter: drop-shadow(0 0 8px rgba(245, 158, 11, 0.3)) brightness(0.95);
            }
            100% {
                filter: drop-shadow(0 0 20px rgba(253, 224, 71, 0.85)) brightness(1.15);
            }
        }
    </style>
</head>
<body class="welcome-bg text-amber-50 h-screen flex flex-col items-center justify-center p-3 selection:bg-amber-400 selection:text-stone-950 relative">

    <!-- Cinematic Background Elements -->
    <div class="cinematic-bg-container">
        <img src="{{ asset('images/cinematic_quran_bg.png') }}" class="cinematic-bg-image" alt="Cinematic Al-Quran Background">
    </div>
    
    <div class="cinematic-overlay"></div>

    <!-- Mewah Relief Masjid Berkilau di Sudut Sudut Frame -->
    <div class="mosque-frame-container">
        <!-- Top Left Mosque Relief -->
        <svg class="mosque-corner mosque-top-left" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M10 10 L150 10 C150 70 120 120 70 150 L10 150 Z" fill="url(#gold-frame-grad)" opacity="0.15" />
            <!-- Kubah Utama & Menara Berkilau -->
            <path d="M50 80 Q 65 50 80 80 Q 95 50 110 80 L115 140 L45 140 Z" fill="url(#gold-relief)" stroke="#fde047" stroke-width="1.5" />
            <path d="M72 80 Q 80 35 88 80 Z" fill="url(#gold-sparkle)" />
            <circle cx="80" cy="30" r="3" fill="#ffffff" />
            <path d="M80 25 L80 35 M75 30 L85 30" stroke="#fde047" stroke-width="1.5" />
            <!-- Pilar & Lengkungan Relief -->
            <path d="M20 140 L20 60 Q 35 50 50 60 L50 140 Z" fill="url(#gold-relief)" stroke="#f59e0b" stroke-width="1" />
            <path d="M110 140 L110 60 Q 125 50 140 60 L140 140 Z" fill="url(#gold-relief)" stroke="#f59e0b" stroke-width="1" />
            <path d="M10 10 L160 10 L160 20 L20 20 L20 160 L10 160 Z" fill="url(#gold-frame-grad)" stroke="#fde047" stroke-width="2" />
            <defs>
                <linearGradient id="gold-relief" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#fde047" />
                    <stop offset="50%" stop-color="#d97706" />
                    <stop offset="100%" stop-color="#b45309" />
                </linearGradient>
                <linearGradient id="gold-sparkle" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" stop-color="#ffffff" />
                    <stop offset="100%" stop-color="#f59e0b" />
                </linearGradient>
                <linearGradient id="gold-frame-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#fbbf24" />
                    <stop offset="100%" stop-color="#78350f" />
                </linearGradient>
            </defs>
        </svg>

        <!-- Top Right Mosque Relief -->
        <svg class="mosque-corner mosque-top-right" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M50 80 Q 65 50 80 80 Q 95 50 110 80 L115 140 L45 140 Z" fill="url(#gold-relief)" stroke="#fde047" stroke-width="1.5" />
            <path d="M72 80 Q 80 35 88 80 Z" fill="url(#gold-sparkle)" />
            <circle cx="80" cy="30" r="3" fill="#ffffff" />
            <path d="M80 25 L80 35 M75 30 L85 30" stroke="#fde047" stroke-width="1.5" />
            <path d="M20 140 L20 60 Q 35 50 50 60 L50 140 Z" fill="url(#gold-relief)" stroke="#f59e0b" stroke-width="1" />
            <path d="M110 140 L110 60 Q 125 50 140 60 L140 140 Z" fill="url(#gold-relief)" stroke="#f59e0b" stroke-width="1" />
            <path d="M10 10 L160 10 L160 20 L20 20 L20 160 L10 160 Z" fill="url(#gold-frame-grad)" stroke="#fde047" stroke-width="2" />
        </svg>

        <!-- Bottom Left Mosque Relief -->
        <svg class="mosque-corner mosque-bottom-left" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M50 80 Q 65 50 80 80 Q 95 50 110 80 L115 140 L45 140 Z" fill="url(#gold-relief)" stroke="#fde047" stroke-width="1.5" />
            <path d="M72 80 Q 80 35 88 80 Z" fill="url(#gold-sparkle)" />
            <circle cx="80" cy="30" r="3" fill="#ffffff" />
            <path d="M80 25 L80 35 M75 30 L85 30" stroke="#fde047" stroke-width="1.5" />
            <path d="M20 140 L20 60 Q 35 50 50 60 L50 140 Z" fill="url(#gold-relief)" stroke="#f59e0b" stroke-width="1" />
            <path d="M110 140 L110 60 Q 125 50 140 60 L140 140 Z" fill="url(#gold-relief)" stroke="#f59e0b" stroke-width="1" />
            <path d="M10 10 L160 10 L160 20 L20 20 L20 160 L10 160 Z" fill="url(#gold-frame-grad)" stroke="#fde047" stroke-width="2" />
        </svg>

        <!-- Bottom Right Mosque Relief -->
        <svg class="mosque-corner mosque-bottom-right" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M50 80 Q 65 50 80 80 Q 95 50 110 80 L115 140 L45 140 Z" fill="url(#gold-relief)" stroke="#fde047" stroke-width="1.5" />
            <path d="M72 80 Q 80 35 88 80 Z" fill="url(#gold-sparkle)" />
            <circle cx="80" cy="30" r="3" fill="#ffffff" />
            <path d="M80 25 L80 35 M75 30 L85 30" stroke="#fde047" stroke-width="1.5" />
            <path d="M20 140 L20 60 Q 35 50 50 60 L50 140 Z" fill="url(#gold-relief)" stroke="#f59e0b" stroke-width="1" />
            <path d="M110 140 L110 60 Q 125 50 140 60 L140 140 Z" fill="url(#gold-relief)" stroke="#f59e0b" stroke-width="1" />
            <path d="M10 10 L160 10 L160 20 L20 20 L20 160 L10 160 Z" fill="url(#gold-frame-grad)" stroke="#fde047" stroke-width="2" />
        </svg>
    </div>

    <!-- Canvas Interactive Shooting Stars & Sparkles Sky -->
    <canvas id="cinematic-canvas" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1; pointer-events: none;"></canvas>

    <div class="particles-container">
        <div class="particle p1"></div>
        <div class="particle p2"></div>
        <div class="particle p3"></div>
        <div class="particle p4"></div>
        <div class="particle p5"></div>
        <div class="particle p6"></div>
        <div class="particle p7"></div>
        <div class="particle p8"></div>
        <div class="particle p9"></div>
        <div class="particle p10"></div>
    </div>

    <!-- Kotak Konten Utama dengan Bingkai Corak Batik -->
    <div class="max-w-lg w-full text-center space-y-5 p-6 md:p-8 rounded-2xl quran-card relative overflow-hidden">
        
        <!-- Ornamen Cahaya Background -->
        <div class="absolute -top-20 -left-20 w-40 h-40 bg-amber-500/15 rounded-full blur-2xl pointer-events-none"></div>
        <div class="absolute -bottom-20 -right-20 w-40 h-40 bg-yellow-600/15 rounded-full blur-2xl pointer-events-none"></div>

        <!-- Ornamen Bingkai Atas -->
        <div class="space-y-2 relative z-10">
            <div class="inline-block">
                <span class="px-4 py-1 rounded-full text-[11px] font-extrabold tracking-widest uppercase bg-amber-500/15 text-amber-300 border border-amber-500/40 shadow-inner">
                    MUSHAF AL-QUR'AN AL-KARIM 
                </span>
            </div>
            
            <!-- Nama Agung Allah & Rasulullah -->
            <div class="space-y-0.5">
                <p class="font-arabic text-amber-300 text-base md:text-lg tracking-wider font-bold drop-shadow-md">
                    جَلَّ جَلالُهُ &nbsp;•&nbsp; بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ &nbsp;•&nbsp; صَلَّى اللَّهُ عَلَيْهِ وَسَلَّمَ
                </p>
            </div>
        </div>

        <!-- Judul Utama Kitab Suci -->
        <div class="space-y-2 relative z-10">
            <h1 class="font-arabic text-4xl md:text-6xl text-transparent bg-clip-text bg-gradient-to-r from-amber-200 via-yellow-400 to-amber-500 font-bold drop-shadow-lg py-1">
                القرآن الكريم
            </h1>
            <h2 class="text-lg md:text-xl font-extrabold tracking-wider text-amber-100">
                Al-Qur'an Digital Mushaf Original
            </h2>
            <p class="text-amber-200/70 text-xs font-light max-w-sm mx-auto leading-relaxed">
                Membaca dan mendengarkan murottal suci Al-Qur'an lengkap 30 Juz dengan tampilan elegan bernuansa khas Nusantara.
            </p>
        </div>

        <!-- Tombol Masuk Beranda -->
        <div class="pt-2 relative z-10">
            <a href="/surat" class="btn-quran inline-flex items-center justify-center space-x-2 text-amber-50 font-extrabold text-xs md:text-sm px-6 py-3 rounded-xl w-full md:w-auto tracking-wider uppercase border border-amber-400/40">
                <span>BUKA DAFTAR SURAT</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 animate-pulse text-amber-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
        </div>

        <!-- Footer Kecil -->
        <div class="text-[10px] text-amber-400/50 tracking-wider pt-2 border-t border-amber-900/40 relative z-10">
            <p>&copy; 2026 • Mushaf Al-Qur'an Digital Original</p>
        </div>

    </div>

    <!-- Script Cinematic Canvas Animation -->
    <script>
        (function() {
            const canvas = document.getElementById('cinematic-canvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            
            // Strict Anti-Scroll Event Handlers
            window.addEventListener('wheel', function(e) { e.preventDefault(); }, { passive: false });
            window.addEventListener('touchmove', function(e) { e.preventDefault(); }, { passive: false });
            window.addEventListener('keydown', function(e) {
                if (['Space', 'PageUp', 'PageDown', 'End', 'Home', 'ArrowUp', 'ArrowDown'].includes(e.code)) {
                    e.preventDefault();
                }
            });

            let w, h;
            function resize() {
                w = canvas.width = window.innerWidth;
                h = canvas.height = window.innerHeight;
            }
            window.addEventListener('resize', resize);
            resize();

            // Stars Initialization
            const stars = [];
            for (let i = 0; i < 140; i++) {
                stars.push({
                    x: Math.random() * w,
                    y: Math.random() * h,
                    radius: Math.random() * 1.5 + 0.3,
                    alpha: Math.random(),
                    speed: Math.random() * 0.015 + 0.005,
                    direction: Math.random() < 0.5 ? 1 : -1
                });
            }

            // Floating Golden Dust Particles
            const particles = [];
            for (let i = 0; i < 35; i++) {
                particles.push({
                    x: Math.random() * w,
                    y: Math.random() * h,
                    radius: Math.random() * 2 + 1,
                    speedY: Math.random() * 0.3 + 0.1,
                    speedX: (Math.random() - 0.5) * 0.2,
                    alpha: Math.random() * 0.5 + 0.2
                });
            }

            // Shooting Stars Generator
            const shootingStars = [];
            function spawnShootingStar() {
                shootingStars.push({
                    x: Math.random() * w * 0.9,
                    y: Math.random() * h * 0.4,
                    length: Math.random() * 90 + 50,
                    speed: Math.random() * 9 + 4,
                    angle: Math.PI / 4 + (Math.random() - 0.5) * 0.2,
                    opacity: 1
                });
            }
            
            setInterval(() => {
                if (Math.random() < 0.65) spawnShootingStar();
            }, 2500);

            function animate() {
                ctx.clearRect(0, 0, w, h);

                // Soft Center Radial Ambient Glow
                const gradient = ctx.createRadialGradient(w / 2, h * 0.45, 10, w / 2, h * 0.45, Math.max(w, h) * 0.55);
                gradient.addColorStop(0, 'rgba(217, 119, 6, 0.14)');
                gradient.addColorStop(0.6, 'rgba(180, 83, 9, 0.03)');
                gradient.addColorStop(1, 'rgba(0, 0, 0, 0)');
                ctx.fillStyle = gradient;
                ctx.fillRect(0, 0, w, h);

                // Draw Twinkling Stars
                stars.forEach(s => {
                    s.alpha += s.speed * s.direction;
                    if (s.alpha >= 1) { s.alpha = 1; s.direction = -1; }
                    if (s.alpha <= 0.1) { s.alpha = 0.1; s.direction = 1; }
                    
                    ctx.beginPath();
                    ctx.arc(s.x, s.y, s.radius, 0, Math.PI * 2);
                    ctx.fillStyle = `rgba(253, 224, 71, ${s.alpha * 0.85})`;
                    ctx.fill();
                });

                // Draw Floating Golden Dust Motes
                particles.forEach(p => {
                    p.y -= p.speedY;
                    p.x += p.speedX;
                    if (p.y < -10) {
                        p.y = h + 10;
                        p.x = Math.random() * w;
                    }
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
                    ctx.fillStyle = `rgba(245, 158, 11, ${p.alpha})`;
                    ctx.shadowBlur = 6;
                    ctx.shadowColor = '#f59e0b';
                    ctx.fill();
                    ctx.shadowBlur = 0;
                });

                // Draw Shooting Stars (Bintang Jatuh)
                for (let i = shootingStars.length - 1; i >= 0; i--) {
                    const st = shootingStars[i];
                    const endX = st.x + Math.cos(st.angle) * st.length;
                    const endY = st.y + Math.sin(st.angle) * st.length;

                    const grad = ctx.createLinearGradient(st.x, st.y, endX, endY);
                    grad.addColorStop(0, `rgba(255, 255, 255, 0)`);
                    grad.addColorStop(1, `rgba(253, 224, 71, ${st.opacity})`);

                    ctx.beginPath();
                    ctx.moveTo(st.x, st.y);
                    ctx.lineTo(endX, endY);
                    ctx.strokeStyle = grad;
                    ctx.lineWidth = 1.8;
                    ctx.stroke();

                    st.x += Math.cos(st.angle) * st.speed;
                    st.y += Math.sin(st.angle) * st.speed;
                    st.opacity -= 0.016;

                    if (st.opacity <= 0) {
                        shootingStars.splice(i, 1);
                    }
                }

                requestAnimationFrame(animate);
            }

            animate();
        })();
    </script>
</body>
</html>