<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DECOR — Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#B5733A',
                        'primary-dark': '#8A5229',
                        secondary: '#E3DCD6',
                        lightbg: '#F8F6F4'
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        heading: ['"Poppins"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    @include('partials.typography')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(14px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up {
            animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .showcase-card.active {
            background: #FAF1E8;
            border-color: #B5733A;
            box-shadow: 0 4px 14px rgba(181, 115, 58, 0.14);
        }
    </style>
</head>
<body class="min-h-screen bg-[#F8F6F4] text-gray-800 antialiased relative flex items-center justify-center p-4 sm:p-6 lg:p-8 overflow-x-hidden">

    <!-- FULL-BLEED LIVE VIDEO (TANGGA) TANPA OVERLAY COKELAT GELAP -->
    <video id="loginBgVideo" autoplay muted loop playsinline
           poster="{{ asset('images/auth/register-designer.webp') }}"
           class="fixed inset-0 z-0 w-full h-full object-cover opacity-0 transition-opacity duration-700 brightness-110"
           oncanplay="this.classList.remove('opacity-0'); this.classList.add('opacity-100');"
           onerror="this.remove();">
        <source src="{{ asset('videos/decor-showcase.mp4') }}" type="video/mp4">
    </video>

    <!-- LIGHT CLEAN FROSTED VEIL (BUKAN COKELAT GELAP) -->
    <div class="fixed inset-0 z-0 bg-white/45 backdrop-blur-[2px] pointer-events-none"></div>

    <!-- FLOATING SNOW / LIGHT PARTICLES OVER BACKGROUND -->
    <canvas id="snowParticles" class="fixed inset-0 z-[1] w-full h-full pointer-events-none"></canvas>

    <!-- UNIFIED FLOATING CARD (LEFT BRIGHT WHITE FROSTED + RIGHT PURE WHITE FORM) -->
    <div class="relative z-10 w-full max-w-5xl rounded-3xl overflow-hidden shadow-[0_24px_70px_rgba(0,0,0,0.14)] border border-white/80 grid grid-cols-1 lg:grid-cols-12 animate-fade-up">

        <!-- LEFT SIDE: BRIGHT FROSTED WHITE SHOWCASE (NO BROWN) -->
        <aside class="lg:col-span-6 bg-white/80 backdrop-blur-md text-gray-900 p-7 sm:p-9 lg:p-10 flex flex-col justify-between gap-8 border-b lg:border-b-0 lg:border-r border-gray-200/70">
            <div class="flex items-center justify-between">
                <a href="{{ url('/') }}" title="Kembali ke Beranda" class="inline-flex items-center gap-3 group">
                    <div class="w-9 h-9 rounded-xl bg-primary text-white flex items-center justify-center shadow-md shadow-primary/25 group-hover:opacity-90 transition-opacity">
                        <i class="fa-solid fa-couch text-xs"></i>
                    </div>
                    <div>
                        <span class="font-heading text-lg font-bold tracking-[0.22em] text-gray-900 block leading-none">DECOR</span>
                        <span class="text-[10px] text-gray-400 tracking-widest uppercase">Interior Ecosystem</span>
                    </div>
                </a>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-gray-200 text-[11px] font-semibold text-gray-600 shadow-xs">
                    <i class="fa-solid fa-shield-halved text-primary text-[10px]"></i>
                    <span>Secure</span>
                </span>
            </div>

            <div class="space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#FAF1E8] border border-primary/25 text-[11px] font-semibold text-primary">
                    <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                    <span id="showcaseBadge">Untuk Customer</span>
                </div>
                <h2 id="showcaseTitle" class="text-2xl sm:text-3xl font-bold leading-snug tracking-tight text-gray-900">
                    Temukan Mebel &amp; Desain Ruang Impianmu.
                </h2>
                <p id="showcaseDesc" class="text-xs text-gray-600 leading-relaxed max-w-sm">
                    Belanja koleksi terkurasi, rancang ruangan di Design Lab, dan konsultasi langsung dengan desainer.
                </p>

                <div class="grid grid-cols-3 gap-2.5 pt-2">
                    <button type="button" onclick="setShowcase(0)" data-showcase-idx="0"
                        class="showcase-card active text-left bg-white/90 hover:bg-white border border-gray-200 rounded-xl p-3 transition-all cursor-pointer">
                        <i class="fa-solid fa-bag-shopping text-primary text-xs mb-1.5 block"></i>
                        <p class="text-[11px] font-bold text-gray-900">Customer</p>
                        <p class="text-[10px] text-gray-500 mt-0.5 truncate">Belanja &amp; Lab</p>
                    </button>
                    <button type="button" onclick="setShowcase(1)" data-showcase-idx="1"
                        class="showcase-card text-left bg-white/90 hover:bg-white border border-gray-200 rounded-xl p-3 transition-all cursor-pointer">
                        <i class="fa-solid fa-store text-primary text-xs mb-1.5 block"></i>
                        <p class="text-[11px] font-bold text-gray-900">Seller</p>
                        <p class="text-[10px] text-gray-500 mt-0.5 truncate">Katalog Mebel</p>
                    </button>
                    <button type="button" onclick="setShowcase(2)" data-showcase-idx="2"
                        class="showcase-card text-left bg-white/90 hover:bg-white border border-gray-200 rounded-xl p-3 transition-all cursor-pointer">
                        <i class="fa-solid fa-pen-ruler text-primary text-xs mb-1.5 block"></i>
                        <p class="text-[11px] font-bold text-gray-900">Designer</p>
                        <p class="text-[10px] text-gray-500 mt-0.5 truncate">Konsultasi 360°</p>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between text-[11px] text-gray-400 pt-4 border-t border-gray-200/80">
                <span>&copy; 2026 DECOR</span>
                <div class="flex items-center gap-1.5" aria-label="Showcase progress">
                    <span class="showcase-dot w-4 h-1.5 rounded-full bg-primary transition-all"></span>
                    <span class="showcase-dot w-1.5 h-1.5 rounded-full bg-gray-300 transition-all"></span>
                    <span class="showcase-dot w-1.5 h-1.5 rounded-full bg-gray-300 transition-all"></span>
                </div>
            </div>
        </aside>

        <!-- RIGHT SIDE: PURE WHITE LOGIN FORM -->
        <main class="lg:col-span-6 bg-white p-7 sm:p-9 lg:p-10 flex flex-col justify-center">
            <div class="space-y-5">
                <div class="space-y-1">
                    <p class="text-[10px] font-bold text-primary uppercase tracking-widest">Selamat Datang Kembali</p>
                    <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Masuk ke Akun</h1>
                    <p class="text-xs text-gray-500">Masukkan email dan password untuk melanjutkan.</p>
                </div>

                @if ($errors->any())
                    <div class="p-3.5 bg-red-50 border border-red-200 text-red-700 text-xs font-medium rounded-xl space-y-1">
                        @foreach ($errors->all() as $error)
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-circle-exclamation shrink-0"></i>
                                <span>{{ $error }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf
                    <div class="space-y-1.5">
                        <label for="email" class="block text-xs font-semibold text-gray-800">Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-500">
                                <i class="fa-regular fa-envelope text-sm"></i>
                            </span>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                class="w-full h-11 bg-white border border-gray-300 rounded-xl pl-10 pr-4 text-sm font-medium text-gray-900 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all"
                                placeholder="nama@email.com" required autofocus>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="password" class="block text-xs font-semibold text-gray-800">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-500">
                                <i class="fa-solid fa-lock text-sm"></i>
                            </span>
                            <input type="password" id="password" name="password"
                                class="w-full h-11 bg-white border border-gray-300 rounded-xl pl-10 pr-10 text-sm font-medium text-gray-900 placeholder-gray-400 tracking-[0.15em] focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all"
                                placeholder="••••••••••" required>
                            <button type="button" onclick="togglePassword()" aria-label="Tampilkan password"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-500 hover:text-primary transition-colors cursor-pointer">
                                <i class="fa-solid fa-eye-slash text-sm" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                        <div class="flex justify-end pt-0.5">
                            <a href="{{ route('password.request') }}" class="text-xs font-semibold text-primary hover:text-primary-dark hover:underline transition-colors">
                                Lupa password?
                            </a>
                        </div>
                    </div>

                    <button type="submit" id="loginSubmitBtn" class="w-full h-11 bg-primary hover:bg-primary-dark text-white font-semibold text-sm rounded-xl transition-all flex justify-center items-center gap-2 shadow-md shadow-primary/20 cursor-pointer">
                        <span id="loginBtnText">Masuk</span>
                        <i class="fa-solid fa-arrow-right text-[11px]" id="loginBtnIcon"></i>
                    </button>
                </form>

                <!-- Demo Credentials (Compact 2x2 Click-to-Fill) -->
                <div class="pt-4 border-t border-gray-100 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Akses Demo Cepat</span>
                        <span id="demoFillStatus" class="text-[10px] text-gray-400 transition-colors">Klik untuk isi otomatis</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" onclick="fillDemo('admin@decor.com', 'admin123', this)"
                            class="demo-card text-left p-2.5 rounded-xl bg-gray-50 hover:bg-[#FAF1E8] border border-gray-200/80 hover:border-primary/40 transition-all group cursor-pointer">
                            <span class="block text-[10px] font-bold text-primary">Administrator</span>
                            <span class="block text-[11px] font-mono text-gray-600 truncate mt-0.5">admin@decor.com</span>
                        </button>
                        <button type="button" onclick="fillDemo('customer@decor.com', 'password', this)"
                            class="demo-card text-left p-2.5 rounded-xl bg-gray-50 hover:bg-[#FAF1E8] border border-gray-200/80 hover:border-primary/40 transition-all group cursor-pointer">
                            <span class="block text-[10px] font-bold text-gray-700 group-hover:text-primary">Customer</span>
                            <span class="block text-[11px] font-mono text-gray-600 truncate mt-0.5">customer@decor.com</span>
                        </button>
                        <button type="button" onclick="fillDemo('seller@decor.com', 'password', this)"
                            class="demo-card text-left p-2.5 rounded-xl bg-gray-50 hover:bg-[#FAF1E8] border border-gray-200/80 hover:border-primary/40 transition-all group cursor-pointer">
                            <span class="block text-[10px] font-bold text-gray-700 group-hover:text-primary">Seller Partner</span>
                            <span class="block text-[11px] font-mono text-gray-600 truncate mt-0.5">seller@decor.com</span>
                        </button>
                        <button type="button" onclick="fillDemo('designer@decor.com', 'password', this)"
                            class="demo-card text-left p-2.5 rounded-xl bg-gray-50 hover:bg-[#FAF1E8] border border-gray-200/80 hover:border-primary/40 transition-all group cursor-pointer">
                            <span class="block text-[10px] font-bold text-gray-700 group-hover:text-primary">Interior Designer</span>
                            <span class="block text-[11px] font-mono text-gray-600 truncate mt-0.5">designer@decor.com</span>
                        </button>
                    </div>
                </div>

                <div class="pt-3 border-t border-gray-100 text-center">
                    <p class="text-xs text-gray-500">
                        Belum punya akun?
                        <a href="{{ route('role.selection') }}" class="font-semibold text-primary hover:underline ml-1">
                            Daftar Sekarang <i class="fa-solid fa-arrow-right text-[10px] ml-0.5"></i>
                        </a>
                    </p>
                </div>
            </div>
        </main>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('togglePasswordIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordInput.classList.remove('tracking-[0.15em]');
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            } else {
                passwordInput.type = 'password';
                passwordInput.classList.add('tracking-[0.15em]');
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            }
        }

        function fillDemo(email, password, cardEl) {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const statusEl = document.getElementById('demoFillStatus');
            if (emailInput && passwordInput) {
                emailInput.value = email;
                passwordInput.value = password;
                emailInput.focus();
            }
            document.querySelectorAll('.demo-card').forEach(el => {
                el.classList.remove('border-primary', 'bg-[#FAF1E8]');
            });
            if (cardEl) {
                cardEl.classList.add('border-primary', 'bg-[#FAF1E8]');
            }
            if (statusEl) {
                statusEl.textContent = 'Akun siap login!';
                statusEl.classList.remove('text-gray-400');
                statusEl.classList.add('text-primary', 'font-semibold');
            }
        }

        const showcaseItems = [
            {
                badge: 'Untuk Customer',
                title: 'Temukan Mebel & Desain Ruang Impianmu.',
                desc: 'Belanja koleksi terkurasi, rancang ruangan di Design Lab, dan konsultasi langsung dengan desainer.'
            },
            {
                badge: 'Untuk Seller Partner',
                title: 'Kelola Katalog & Penjualan Lebih Rapi.',
                desc: 'Pantau pesanan, atur promo voucher, dan jangkau pelanggan maupun proyek interior.'
            },
            {
                badge: 'Untuk Interior Designer',
                title: 'Tampilkan Portofolio 360° & Kelola Klien.',
                desc: 'Terima konsultasi, susun RAB proyek, dan kolaborasi langsung bersama pelanggan.'
            }
        ];

        let currentShowcase = 0;
        function setShowcase(idx) {
            currentShowcase = idx;
            const item = showcaseItems[idx];
            const badgeEl = document.getElementById('showcaseBadge');
            const titleEl = document.getElementById('showcaseTitle');
            const descEl = document.getElementById('showcaseDesc');
            if (badgeEl && titleEl && descEl && item) {
                badgeEl.textContent = item.badge;
                titleEl.textContent = item.title;
                descEl.textContent = item.desc;
            }
            document.querySelectorAll('.showcase-card').forEach((card, i) => {
                card.classList.toggle('active', i === idx);
            });
            document.querySelectorAll('.showcase-dot').forEach((dot, i) => {
                dot.classList.toggle('w-4', i === idx);
                dot.classList.toggle('w-1.5', i !== idx);
                dot.classList.toggle('bg-primary', i === idx);
                dot.classList.toggle('bg-gray-300', i !== idx);
            });
        }

        setInterval(() => {
            setShowcase((currentShowcase + 1) % showcaseItems.length);
        }, 5000);

        document.querySelector('form[action="{{ route('login') }}"]')?.addEventListener('submit', function() {
            const btn = document.getElementById('loginSubmitBtn');
            const txt = document.getElementById('loginBtnText');
            const icon = document.getElementById('loginBtnIcon');
            if (btn && txt && icon) {
                btn.disabled = true;
                btn.classList.add('opacity-80', 'cursor-wait');
                txt.textContent = 'Memproses...';
                icon.className = 'fa-solid fa-circle-notch fa-spin text-xs';
            }
        });

        // Floating Snow Particles (60 FPS smooth)
        (function() {
            const canvas = document.getElementById('snowParticles');
            if (!canvas) return;
            if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            const ctx = canvas.getContext('2d');
            let w, h, flakes = [];

            function resize() {
                w = canvas.width = window.innerWidth;
                h = canvas.height = window.innerHeight;
            }

            function init() {
                resize();
                const count = Math.min(85, Math.max(45, Math.floor(w / 18)));
                flakes = Array.from({ length: count }, () => ({
                    x: Math.random() * w,
                    y: Math.random() * h,
                    r: 1.6 + Math.random() * 2.8,
                    vy: 0.35 + Math.random() * 0.65,
                    vx: (Math.random() - 0.5) * 0.35,
                    drift: Math.random() * Math.PI * 2,
                    alpha: 0.55 + Math.random() * 0.4
                }));
            }

            function draw() {
                ctx.clearRect(0, 0, w, h);
                for (const f of flakes) {
                    f.drift += 0.014;
                    f.y += f.vy;
                    f.x += f.vx + Math.sin(f.drift) * 0.3;
                    if (f.y > h + 10) { f.y = -10; f.x = Math.random() * w; }
                    if (f.x > w + 10) f.x = -10;
                    if (f.x < -10) f.x = w + 10;

                    ctx.beginPath();
                    ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2);
                    ctx.fillStyle = `rgba(255, 255, 255, ${f.alpha})`;
                    ctx.fill();
                }
                requestAnimationFrame(draw);
            }

            window.addEventListener('resize', resize);
            init();
            draw();
        })();
    </script>
</body>
</html>
