<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DECOR — Pilih Peran</title>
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
            animation: fadeUp 0.55s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</head>
<body class="min-h-screen bg-[#F8F6F4] text-gray-800 antialiased relative flex flex-col overflow-x-hidden">

    <!-- FULL-BLEED LIVE VIDEO (MATCHES /login) TANPA OVERLAY COKELAT GELAP -->
    <video id="roleBgVideo" autoplay muted loop playsinline
           poster="{{ asset('images/auth/register-designer.webp') }}"
           class="fixed inset-0 z-0 w-full h-full object-cover opacity-0 transition-opacity duration-700 brightness-110"
           oncanplay="this.classList.remove('opacity-0'); this.classList.add('opacity-100');"
           onerror="this.remove();">
        <source src="{{ asset('videos/decor-showcase.mp4') }}" type="video/mp4">
    </video>

    <!-- LIGHT CLEAN FROSTED VEIL (MATCHES /login) -->
    <div class="fixed inset-0 z-0 bg-white/55 backdrop-blur-[2px] pointer-events-none"></div>

    <!-- FLOATING SNOW PARTICLES -->
    <canvas id="snowParticles" class="fixed inset-0 z-[1] w-full h-full pointer-events-none"></canvas>

    <!-- CONTENT WRAPPER -->
    <div class="relative z-10 w-full min-h-screen flex flex-col justify-between px-6 sm:px-10 lg:px-14 py-6">

        <!-- TOP BAR -->
        <header class="w-full max-w-6xl mx-auto flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" title="Kembali ke Beranda" class="inline-flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-xl bg-primary text-white flex items-center justify-center shadow-md shadow-primary/25 group-hover:opacity-90 transition-opacity">
                    <i class="fa-solid fa-couch text-xs"></i>
                </div>
                <div>
                    <span class="font-heading text-base font-bold tracking-[0.22em] text-gray-900 block leading-none">DECOR</span>
                    <span class="text-[10px] text-gray-600 tracking-widest uppercase">Furnitur &amp; Desain</span>
                </div>
            </a>

            <div class="flex items-center gap-3 text-xs">
                <span class="text-gray-700 font-medium hidden sm:inline">Sudah punya akun?</span>
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white/95 hover:bg-[#FAF1E8] border border-gray-200 hover:border-primary/40 text-gray-800 hover:text-primary font-semibold shadow-sm transition-all">
                    <span>Masuk</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </header>

        <!-- MAIN: CENTERED HEADING (NO BOX) + 3 PURE WHITE ROLE CARDS -->
        <main class="w-full max-w-5xl mx-auto my-10 space-y-9 animate-fade-up">
            <div class="text-center max-w-xl mx-auto space-y-2.5">
                <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-primary drop-shadow-[0_1px_6px_rgba(255,255,255,0.9)]">Pendaftaran Akun</p>
                <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight drop-shadow-[0_1px_10px_rgba(255,255,255,0.95)]">Pilih Peran Anda di DECOR</h1>
                <p class="text-sm font-medium text-gray-700 leading-relaxed drop-shadow-[0_1px_6px_rgba(255,255,255,0.9)]">
                    Sesuaikan jenis akun dengan kebutuhan belanja, toko, atau studio desain Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- CUSTOMER -->
                <div class="group bg-white/95 backdrop-blur-md rounded-2xl border border-white/80 hover:border-primary/50 shadow-[0_14px_40px_rgba(0,0,0,0.08)] hover:shadow-[0_20px_50px_rgba(181,115,58,0.16)] p-7 flex flex-col items-start text-left transition-all duration-300 hover:-translate-y-1">
                    <div class="w-12 h-12 rounded-xl bg-[#FAF1E8] text-primary group-hover:bg-primary group-hover:text-white flex items-center justify-center mb-5 transition-colors">
                        <i class="fa-solid fa-house-chimney text-base"></i>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900 tracking-tight mb-1.5">Customer</h2>
                    <p class="text-xs text-gray-500 leading-relaxed mb-7 flex-1">
                        Belanja mebel pilihan, coba tata ruang di Design Lab, dan konsultasi dengan desainer.
                    </p>
                    <a href="{{ route('register.role', 'customer') }}" class="w-full h-11 bg-primary hover:bg-primary-dark text-white rounded-xl font-semibold text-xs inline-flex items-center justify-center gap-2 shadow-sm shadow-primary/20 transition-all">
                        <span>Daftar Customer</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

                <!-- SELLER -->
                <div class="group bg-white/95 backdrop-blur-md rounded-2xl border border-white/80 hover:border-primary/50 shadow-[0_14px_40px_rgba(0,0,0,0.08)] hover:shadow-[0_20px_50px_rgba(181,115,58,0.16)] p-7 flex flex-col items-start text-left transition-all duration-300 hover:-translate-y-1">
                    <div class="w-12 h-12 rounded-xl bg-[#FAF1E8] text-primary group-hover:bg-primary group-hover:text-white flex items-center justify-center mb-5 transition-colors">
                        <i class="fa-solid fa-store text-base"></i>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900 tracking-tight mb-1.5">Seller</h2>
                    <p class="text-xs text-gray-500 leading-relaxed mb-7 flex-1">
                        Kelola katalog produk mebel, terima pesanan ritel, dan kerjakan proyek kustom dari desainer.
                    </p>
                    <a href="{{ route('register.role', 'seller') }}" class="w-full h-11 bg-primary hover:bg-primary-dark text-white rounded-xl font-semibold text-xs inline-flex items-center justify-center gap-2 shadow-sm shadow-primary/20 transition-all">
                        <span>Daftar Seller</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

                <!-- DESIGNER -->
                <div class="group bg-white/95 backdrop-blur-md rounded-2xl border border-white/80 hover:border-primary/50 shadow-[0_14px_40px_rgba(0,0,0,0.08)] hover:shadow-[0_20px_50px_rgba(181,115,58,0.16)] p-7 flex flex-col items-start text-left transition-all duration-300 hover:-translate-y-1">
                    <div class="w-12 h-12 rounded-xl bg-[#FAF1E8] text-primary group-hover:bg-primary group-hover:text-white flex items-center justify-center mb-5 transition-colors">
                        <i class="fa-solid fa-compass-drafting text-base"></i>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900 tracking-tight mb-1.5">Designer</h2>
                    <p class="text-xs text-gray-500 leading-relaxed mb-7 flex-1">
                        Pajang portofolio 360°, terima konsultasi klien, dan produksi furnitur bersama mitra workshop.
                    </p>
                    <a href="{{ route('register.role', 'designer') }}" class="w-full h-11 bg-primary hover:bg-primary-dark text-white rounded-xl font-semibold text-xs inline-flex items-center justify-center gap-2 shadow-sm shadow-primary/20 transition-all">
                        <span>Daftar Designer</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            </div>
        </main>

        <!-- FOOTER -->
        <footer class="w-full max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-gray-600 font-medium">
            <span>&copy; 2026 DECOR Marketplace.</span>
            <a href="{{ route('customer.help-center') }}" class="hover:text-primary transition-colors">Butuh bantuan? Pusat Bantuan</a>
        </footer>
    </div>

    <script>
        // Floating Snow Particles (60 FPS smooth — matches /login)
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
