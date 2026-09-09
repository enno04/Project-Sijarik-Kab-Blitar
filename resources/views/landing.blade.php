<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, shrink-to-fit=no">
    <title>SI JARIK - Sistem Jaring Aspirasi Anak Kabupaten Blitar</title>
    <x-favicon />
    
    <!-- Fonts: Inter (Sans-serif) & Merriweather (Serif) -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900|merriweather:400,400i,700,700i,900&display=swap" rel="stylesheet" />
    
    <!-- Alpine Plugins -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/persist@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html, body {
            overflow-x: clip !important;
            max-width: 100% !important;
            width: 100% !important;
            scroll-behavior: smooth;
            touch-action: pan-y;
        }
        @media screen and (max-width: 768px) {
            input, select, textarea {
                font-size: 16px !important;
            }
        }
        button, a, label, input, select, textarea {
            touch-action: manipulation;
        }
        body {
            background-color: #FDFCF8;
            /* Grid Paper Effect */
            background-image: 
                linear-gradient(to right, rgba(0,0,0,0.03) 1px, transparent 1px), 
                linear-gradient(to bottom, rgba(0,0,0,0.03) 1px, transparent 1px);
            background-size: 32px 32px;
            background-position: center top;
            font-family: 'Inter', sans-serif;
            color: #1C1917;
            margin: 0 !important;
            padding: 0 !important;
        }
        h1, h2, h3, h4, h5, h6, .font-serif {
            font-family: 'Merriweather', serif;
        }

        /* Scroll-Triggered Reveal Animations */
        .reveal-on-scroll {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.7s cubic-bezier(0.16, 1, 0.3, 1), transform 0.7s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .reveal-on-scroll.revealed {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-delay-100 { transition-delay: 0.1s; }
        .reveal-delay-200 { transition-delay: 0.2s; }
        .reveal-delay-300 { transition-delay: 0.3s; }

        .hover-card {
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .hover-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 28px -10px rgba(0,0,0,0.08);
        }

        .cta-card {
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s cubic-bezier(0.16, 1, 0.3, 1) !important;
            will-change: transform, box-shadow;
        }
        .cta-card:hover {
            transform: translateY(-5px) translateZ(0) !important;
            box-shadow: 8px 8px 0px 0px #1C1917, 0 16px 30px -10px rgba(0, 0, 0, 0.1) !important;
        }

        /* Scroll Reveal Animations */
        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.65s cubic-bezier(0.16, 1, 0.3, 1),
                        transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }
        .reveal-delay-1 { transition-delay: 0.1s; }
        .reveal-delay-2 { transition-delay: 0.2s; }
        .reveal-delay-3 { transition-delay: 0.3s; }
        .reveal-delay-4 { transition-delay: 0.4s; }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Floating Nav Active Scroll Elevation */
        #main-nav.scrolled {
            box-shadow: 0 8px 24px -4px rgba(28, 25, 23, 0.08), 0 2px 6px -2px rgba(28, 25, 23, 0.04);
            border-bottom-color: #D4CFC6;
            background-color: rgba(242, 236, 228, 0.98);
        }
    </style>
    <script>
        function toggleMobileMenu() {
            var menu = document.getElementById('mobile-menu');
            var burger = document.getElementById('burger-icon');
            var close = document.getElementById('close-icon');
            if (menu) {
                if (menu.classList.contains('hidden')) {
                    menu.classList.remove('hidden');
                    if (burger) burger.classList.add('hidden');
                    if (close) close.classList.remove('hidden');
                } else {
                    menu.classList.add('hidden');
                    if (burger) burger.classList.remove('hidden');
                    if (close) close.classList.add('hidden');
                }
            }
        }
    </script>
    <script>
        function scrollToSection(e, targetId) {
            if (e) e.preventDefault();
            const target = document.getElementById(targetId);
            if (target) {
                const nav = document.querySelector('nav');
                const navHeight = nav ? nav.offsetHeight : 65;
                const offsetPadding = 20;
                const elementPosition = target.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - navHeight - offsetPadding;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });

                // Clean URL bar from #hash
                if (window.location.hash) {
                    history.replaceState(null, null, window.location.pathname);
                }
            }
        }

        // Clean any existing #hash when landing page loads
        if (window.location.hash) {
            history.replaceState(null, null, window.location.pathname);
        }

        // Smooth scroll ke paling atas saat kembali ke beranda setelah submit formulir (baik via tombol maupun browser back)
        (function() {
            function handleReturnScrollToTop() {
                try {
                    const isFromSubmit = sessionStorage.getItem('sijarik_return_to_top') === 'true'
                        || window.location.search.includes('ref=submit')
                        || window.location.search.includes('submitted');

                    if (!isFromSubmit) return;

                    // Bersihkan flag agar tidak berulang saat navigasi atau refresh berikutnya
                    sessionStorage.removeItem('sijarik_return_to_top');

                    // Bersihkan URL bar jika terdapat query string tanpa reload halaman
                    if (window.location.search.includes('ref=submit') || window.location.search.includes('submitted')) {
                        history.replaceState(null, null, window.location.pathname);
                    }

                    // Atur history scroll restoration ke manual agar browser tidak memaksa posisi lama
                    if ('scrollRestoration' in history) {
                        history.scrollRestoration = 'manual';
                    }

                    const doSmoothScroll = () => {
                        window.scrollTo({
                            top: 0,
                            left: 0,
                            behavior: 'smooth'
                        });
                    };

                    // Jalankan smooth scroll seketika dan beri toleransi mikro-frame
                    doSmoothScroll();
                    requestAnimationFrame(doSmoothScroll);
                    setTimeout(doSmoothScroll, 50);
                    setTimeout(doSmoothScroll, 150);
                } catch (err) {
                    console.warn('Scroll to top handler error:', err);
                }
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', handleReturnScrollToTop);
            } else {
                handleReturnScrollToTop();
            }

            window.addEventListener('pageshow', function() {
                handleReturnScrollToTop();
            });

            window.addEventListener('popstate', function() {
                handleReturnScrollToTop();
            });
        })();

        // Cegah multi-touch pinch-to-zoom (2 jari) di layar HP
        document.addEventListener('touchstart', function(e) {
            if (e.touches && e.touches.length > 1) {
                e.preventDefault();
            }
        }, { passive: false });

        // Cegah gesture pinch zoom di iOS Safari
        document.addEventListener('gesturestart', function(e) { e.preventDefault(); });
        document.addEventListener('gesturechange', function(e) { e.preventDefault(); });
        document.addEventListener('gestureend', function(e) { e.preventDefault(); });

        // Cegah double tap to zoom yang tidak disengaja tanpa mengganggu klik tautan/tombol
        let lastTouchEnd = 0;
        document.addEventListener('touchend', function(e) {
            const now = Date.now();
            if (now - lastTouchEnd <= 300) {
                const isInteractive = e.target && e.target.closest && e.target.closest('button, a, label, input, select, textarea, [role="button"]');
                if (!isInteractive) {
                    e.preventDefault();
                }
            }
            lastTouchEnd = now;
        }, { passive: false });

        // IntersectionObserver Scroll Reveal
        document.addEventListener('DOMContentLoaded', () => {
            const observerOptions = {
                root: null,
                rootMargin: '0px 0px -40px 0px',
                threshold: 0.08
            };

            const revealObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('revealed');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.reveal-on-scroll').forEach(el => {
                revealObserver.observe(el);
            });
        });
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="antialiased min-h-screen flex flex-col selection:bg-[#1E715B] selection:text-white w-full max-w-full overflow-x-clip m-0 p-0">

    <!-- Top Navigation -->
    <nav id="main-nav" class="w-full bg-[#F2ECE4]/95 backdrop-blur-md border-b border-[#EAE5D9] sticky top-0 z-50 transition-all duration-300">
        <div class="max-w-5xl mx-auto px-4 md:px-6 py-2.5 flex justify-between items-center relative">
            <!-- Left Side: Bappeda Logo and Text -->
            <div class="flex items-center gap-2.5 md:gap-3.5 shrink-0 overflow-hidden">
                <img src="{{ asset('logos/bappeda.png') }}" alt="Bappeda" class="h-9 md:h-11 w-auto max-w-[60px] md:max-w-[80px] object-contain shrink-0">
                <img src="{{ asset('logos/kab-blitar.png') }}" alt="Kabupaten Blitar" class="h-8 md:h-10 w-auto max-w-[60px] md:max-w-[80px] object-contain shrink-0">
                <div class="h-7 w-[1px] bg-[#D4CFC6] hidden sm:block"></div>
                <div class="flex flex-col">
                    <span class="font-bold font-serif text-sm md:text-base tracking-tight text-[#1c1917] leading-tight">SI JARIK</span>
                    <span class="text-[10px] md:text-xs text-gray-500 font-sans leading-tight">Sistem Informasi Jaring Aspirasi Anak</span>
                </div>
            </div>
            
            <!-- Right Side: Desktop Navigation Links & Mobile Burger Button -->
            <div class="flex items-center gap-4">
                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center gap-1.5 text-xs font-mono font-medium text-gray-600">
                    @if(\App\Models\SiteSetting::get('show_fokus', true))
                    <a href="#fokus" onclick="scrollToSection(event, 'fokus')" class="px-2.5 py-1.5 rounded-sm hover:text-[#1E715B] hover:bg-[#EAE5D9] transition-all">Fokus Hak</a>
                    @endif
                    @if(\App\Models\SiteSetting::get('show_alur', false))
                    <a href="#alur" onclick="scrollToSection(event, 'alur')" class="px-2.5 py-1.5 rounded-sm hover:text-[#1E715B] hover:bg-[#EAE5D9] transition-all">Alur Pengisian</a>
                    @endif
                    <div class="h-4 w-px bg-[#D4CFC6] mx-2"></div>
                    @if(\App\Models\SiteSetting::get('questionnaire_status', true))
                    <a href="#mulai-isi" onclick="scrollToSection(event, 'mulai-isi')" class="px-4 py-2 bg-[#1E715B] text-white rounded-sm font-sans font-bold text-xs border-2 border-[#1C1917] shadow-[3px_3px_0px_0px_#1C1917] hover:shadow-[4px_4px_0px_0px_#1C1917] hover:-translate-y-0.5 active:translate-x-0.5 active:translate-y-0.5 active:shadow-[1px_1px_0px_0px_#1C1917] transition-all duration-200 flex items-center gap-2">
                        <span>Isi Kuesioner</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="m19 12-7 7-7-7"/></svg>
                    </a>
                    @endif
                    @auth
                    <div x-data="{ open: false }" class="relative ml-1">
                        <button @click="open = !open" type="button" class="px-4 py-2 bg-gray-900 text-white rounded-sm font-sans font-bold text-xs border-2 border-gray-900 shadow-[3px_3px_0px_0px_#1C1917] hover:shadow-[4px_4px_0px_0px_#1C1917] hover:-translate-y-0.5 active:translate-x-0.5 active:translate-y-0.5 active:shadow-[1px_1px_0px_0px_#1C1917] transition-all duration-200 flex items-center gap-2">
                            <span>Admin</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="open" @click.away="open = false" style="display: none;" class="absolute right-0 mt-2 w-48 bg-white border-2 border-[#1C1917] rounded-sm shadow-[4px_4px_0px_0px_#1C1917] overflow-hidden flex flex-col z-50">
                            <a href="{{ route('admin.dashboard') }}" class="px-4 py-3 text-xs font-bold text-[#1C1917] hover:bg-[#F9F8F6] hover:text-[#1E715B] border-b border-gray-100 flex items-center gap-2">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                                Masuk Dashboard
                            </a>
                                                          <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-3 text-xs font-bold text-red-600 hover:bg-red-50 flex items-center gap-2">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                                    Keluar Admin
                                </button>
                            </form>
                        </div>
                    </div>
                    @endauth
                </div>

                <!-- Mobile Burger Button -->
                <button type="button" id="mobile-menu-btn" onclick="toggleMobileMenu()" class="md:hidden p-2 text-gray-700 hover:bg-[#EAE5D9] rounded-sm transition-colors focus:outline-none flex items-center justify-center border border-[#D4CFC6]" aria-label="Menu">
                    <svg id="burger-icon" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg id="close-icon" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Dropdown Menu -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-[#EAE5D9] bg-[#F2ECE4] px-6 py-4 space-y-3 font-mono text-xs shadow-lg">
            @if(\App\Models\SiteSetting::get('show_fokus', true))
            <a href="#fokus" onclick="scrollToSection(event, 'fokus'); toggleMobileMenu();" class="block text-gray-700 py-1.5 hover:text-[#1E715B] transition-colors">Fokus & Hak Anak</a>
            @endif
            @if(\App\Models\SiteSetting::get('show_alur', false))
            <a href="#alur" onclick="scrollToSection(event, 'alur'); toggleMobileMenu();" class="block text-gray-700 py-1.5 hover:text-[#1E715B] transition-colors">Alur Kuesioner</a>
            @endif
            <div class="pt-2 border-t border-[#EAE5D9]">
                <a href="#mulai-isi" onclick="scrollToSection(event, 'mulai-isi'); toggleMobileMenu();" class="block w-full text-center px-4 py-2.5 bg-[#1E715B] text-white rounded-sm font-sans font-bold text-xs border-2 border-[#1C1917] shadow-[3px_3px_0px_0px_#1C1917] hover:shadow-[4px_4px_0px_0px_#1C1917] active:translate-x-0.5 active:translate-y-0.5 active:shadow-[1px_1px_0px_0px_#1C1917] transition-all">
                    Mulai Isi Kuesioner &darr;
                </a>
                @auth
                <div x-data="{ open: false }" class="mt-3 relative w-full text-left">
                    <button @click="open = !open" type="button" class="flex justify-between items-center w-full text-center px-4 py-2.5 bg-gray-900 text-white rounded-sm font-sans font-bold text-xs border-2 border-gray-900 shadow-[3px_3px_0px_0px_#1C1917] hover:shadow-[4px_4px_0px_0px_#1C1917] active:translate-x-0.5 active:translate-y-0.5 active:shadow-[1px_1px_0px_0px_#1C1917] transition-all">
                        <span>Panel Admin</span>
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="open" @click.away="open = false" style="display: none;" class="mt-2 w-full bg-white border-2 border-[#1C1917] rounded-sm shadow-[3px_3px_0px_0px_#1C1917] overflow-hidden flex flex-col z-50 relative text-left">
                        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 text-xs font-bold text-[#1C1917] hover:bg-[#F9F8F6] hover:text-[#1E715B] border-b border-gray-100">
                            Masuk ke Dashboard
                        </a>
                                                      <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-3 text-xs font-bold text-red-600 hover:bg-red-50">
                                Keluar Admin
                            </button>
                        </form>
                    </div>
                </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Banner -->
    @if(\App\Models\SiteSetting::get('questionnaire_status', true))
        <div class="w-full bg-[#FFFBF0] border-b border-[#F3E8C3] py-3 px-4 text-center text-sm text-[#927F43]">
            <span class="inline-block mr-1">&bull;</span> 
            @if(\App\Models\SiteSetting::get('questionnaire_deadline'))
                Kuesioner dibuka hingga <strong>{{ \Carbon\Carbon::parse(\App\Models\SiteSetting::get('questionnaire_deadline'))->translatedFormat('d F Y') }}</strong>. Ayo suarakan pendapatmu!
            @else
                Kuesioner penjaringan aspirasi anak sedang dibuka. Ayo suarakan pendapatmu untuk masa depan Kabupaten Blitar!
            @endif
        </div>
    @else
        <div class="w-full bg-red-50 border-b border-red-200 py-3 px-4 text-center text-sm text-red-600">
            <span class="inline-block mr-1">&bull;</span> <strong>Kuesioner Saat Ini Sedang Ditutup.</strong> Terima kasih atas partisipasi Anda.
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-1 w-full max-w-5xl mx-auto px-6 pt-8 md:pt-10 pb-16 md:pb-24 flex flex-col gap-12 md:gap-16">
        
        <!-- Pre-title separator -->
        <div class="flex items-center justify-center gap-6 opacity-80">
            <div class="h-[1px] bg-[#EAE5D9] flex-1"></div>
            <span class="text-xs font-bold tracking-[0.25em] text-[#1E715B] uppercase text-center">Sistem Informasi Jaring Aspirasi Anak</span>
            <div class="h-[1px] bg-[#EAE5D9] flex-1"></div>
        </div>

        <!-- Hero Section -->
        <div class="max-w-4xl -mt-1 md:-mt-1">
            <h1 class="text-3xl sm:text-5xl md:text-[4rem] font-black leading-[1.1] tracking-tight mb-6 sm:mb-8 text-[#1C1917] break-words">
                {!! \App\Models\SiteSetting::get('hero_title', 'Bantu rancang ulang <br> <span class="text-[#1E715B] italic font-serif">Masa Depan</span> untuk <br> Kabupaten Blitar') !!}
            </h1>

            <p class="text-lg md:text-xl text-gray-600 leading-relaxed max-w-2xl mb-14 font-medium">
                {{ \App\Models\SiteSetting::get('hero_subtitle', 'SI JARIK adalah wadah khusus untuk mendengarkan suara anak usia 10-18 tahun. Ceritakan pengalamanmu tentang sekolah, keluarga, kesehatan, hingga ruang bermain yang ramah anak.') }}
            </p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 bg-white border border-[#EAE5D9] shadow-sm mb-0 rounded-sm">
            <div class="p-6 md:p-8 border-b md:border-b-0 border-r border-[#EAE5D9]">
                <div class="text-sm font-mono text-gray-400 mb-2">Usia Target</div>
                <div class="text-3xl font-bold font-serif text-[#1c1917]">10-18<span class="text-xl text-gray-400 font-sans ml-1">th</span></div>
            </div>
            <div class="p-6 md:p-8 border-b md:border-b-0 border-r border-[#EAE5D9]">
                <div class="text-sm font-mono text-gray-400 mb-2">Kecamatan</div>
                <div class="text-3xl font-bold font-serif text-[#1c1917]">{{ \App\Models\District::count() ?: 22 }}</div>
            </div>
            <div class="p-6 md:p-8 border-r border-[#EAE5D9]">
                <div class="text-sm font-mono text-gray-400 mb-2">Kategori Hak</div>
                <div class="text-3xl font-bold font-serif text-[#1E715B]">5</div>
            </div>
            <div class="p-6 md:p-8">
                <div class="text-sm font-mono text-gray-400 mb-2">Kerahasiaan</div>
                <div class="text-3xl font-bold font-serif text-[#1c1917]">100%</div>
            </div>
        </div>

        @if(\App\Models\SiteSetting::get('show_fokus', true))
        <!-- Section 01: Core Values -->
        <div class="relative -mt-1 md:-mt-2">
            <hr class="border-[#EAE5D9] border-t">
        </div>

        <div id="fokus" class="grid md:grid-cols-2 gap-8 scroll-mt-24">
            <div class="bg-white border border-[#EAE5D9] shadow-[4px_4px_0px_0px_#EAE5D9] rounded-sm p-8 md:p-10 transition-transform hover:-translate-y-1 duration-300 reveal">
                <div class="text-[11px] font-bold tracking-[0.2em] text-[#1E715B] uppercase mb-5">Fokus 01</div>
                <h3 class="text-2xl font-bold font-serif mb-4 text-[#1C1917]">{{ \App\Models\SiteSetting::get('fokus_01_title', 'Pemenuhan Hak Anak') }}</h3>
                <p class="text-gray-500 text-sm leading-relaxed">
                    {{ \App\Models\SiteSetting::get('fokus_01_desc', 'Kami ingin memastikan setiap anak memiliki hak identitas, hak berpartisipasi, serta pendidikan yang aman.') }}
                </p>
            </div>
            <div class="bg-[#F2ECE4]/60 border border-[#EAE5D9] shadow-[4px_4px_0px_0px_#EAE5D9] rounded-sm p-8 md:p-10 transition-transform hover:-translate-y-1 duration-300 reveal reveal-delay-2">
                <div class="text-[11px] font-bold tracking-[0.2em] text-[#1E715B] uppercase mb-5">Fokus 02</div>
                <h3 class="text-2xl font-bold font-serif mb-4 text-[#1C1917]">{{ \App\Models\SiteSetting::get('fokus_02_title', 'Perlindungan & Kesejahteraan') }}</h3>
                <p class="text-gray-500 text-sm leading-relaxed">
                    {{ \App\Models\SiteSetting::get('fokus_02_desc', 'Menjaring masukan secara langsung terkait isu kesehatan anak, pola asuh, dan keamanan ruang publik.') }}
                </p>
            </div>
        </div>

        @endif



        @if(\App\Models\SiteSetting::get('show_latar_belakang', true))
        <!-- Section 02: Fokus & Latar Belakang -->
        <div class="bg-[#FCF5F5] border border-[#F3E6E6] rounded-sm p-8 md:p-10 shadow-sm reveal">
            <div class="text-[11px] font-bold tracking-[0.2em] text-[#9B5C5C] uppercase mb-8">{{ \App\Models\SiteSetting::get('latar_belakang_title', 'Latar Belakang Penjaringan') }}</div>
            <ul class="space-y-5 text-[#7A4B4B] text-base">
                <li class="flex items-start gap-4">
                    <span class="text-[#D4A3A3] font-sans font-bold text-xl mt-[-4px]">&bull;</span> 
                    <span>{{ \App\Models\SiteSetting::get('latar_belakang_1', 'Pentingnya mendengar langsung suara dan partisipasi anak-anak dari 22 kecamatan di seluruh Kabupaten Blitar.') }}</span>
                </li>
                <li class="flex items-start gap-4">
                    <span class="text-[#D4A3A3] font-sans font-bold text-xl mt-[-4px]">&bull;</span> 
                    <span>{{ \App\Models\SiteSetting::get('latar_belakang_2', 'Mengidentifikasi kendala nyata terkait akses pendidikan, angka putus sekolah, dan kurangnya ruang bermain yang aman.') }}</span>
                </li>
                <li class="flex items-start gap-4">
                    <span class="text-[#D4A3A3] font-sans font-bold text-xl mt-[-4px]">&bull;</span> 
                    <span>{{ \App\Models\SiteSetting::get('latar_belakang_3', 'Mengevaluasi jangkauan program hak perlindungan sipil, kesejahteraan mental, dan pencegahan kekerasan/perundungan pada anak.') }}</span>
                </li>
            </ul>
        </div>
        @endif




        @if(\App\Models\SiteSetting::get('show_alur', false))
        <!-- Section 03: Peran & Tata Cara -->
        <div class="relative">
            <hr class="border-[#EAE5D9] border-t">
        </div>

        <div id="alur" class="flex flex-col gap-8 reveal scroll-mt-24">
            <div class="max-w-3xl">
                <h2 class="text-3xl md:text-4xl font-bold mb-3 text-[#1c1917]">Bagaimana kuesioner ini bekerja?</h2>
                <p class="text-gray-600 leading-relaxed text-base">
                    Masukan yang kamu berikan akan direkam dan dipelajari untuk memperbaiki fasilitas dan kebijakan yang berkaitan dengan keseharianmu.
                </p>
            </div>

            <div class="bg-white border border-[#EAE5D9] rounded-sm shadow-sm">
            <!-- Step 1 -->
            <div class="p-6 md:p-8 border-b border-[#EAE5D9] flex gap-6 md:gap-8 items-start">
                <div class="text-sm font-mono text-gray-300 font-bold mt-1">01</div>
                <div>
                    <h4 class="text-lg font-bold font-serif mb-2">{{ \App\Models\SiteSetting::get('alur_01_title', 'Ceritakan Profilmu') }}</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ \App\Models\SiteSetting::get('alur_01_desc', 'Sistem akan meminta data dasar seperti asal kecamatan dan desa, usia, serta status sekolahmu saat ini (bersekolah, putus sekolah, atau belum sekolah).') }}</p>
                </div>
            </div>
            <!-- Step 2 -->
            <div class="p-6 md:p-8 border-b border-[#EAE5D9] flex gap-6 md:gap-8 items-start bg-[#F8FAF9]">
                <div class="text-sm font-mono text-[#1E715B]/50 font-bold mt-1">02</div>
                <div>
                    <h4 class="text-lg font-bold font-serif mb-2 text-[#1E715B] flex items-center gap-3">
                        {{ \App\Models\SiteSetting::get('alur_02_title', 'Bagikan Pengalamanmu') }} <span class="text-[9px] bg-[#1E715B] text-white px-2 py-1 rounded-sm uppercase tracking-widest font-sans font-bold">Mulai Dari Sini</span>
                    </h4>
                    <p class="text-gray-600 text-sm leading-relaxed">{{ \App\Models\SiteSetting::get('alur_02_desc', 'Jawab dengan jujur tentang keseharianmu. Apakah kamu merasa aman di internet? Apakah ada fasilitas bermain di sekitarmu? Semua pertanyaan didesain sesuai hak-hak anak.') }}</p>
                </div>
            </div>
            <!-- Step 3 -->
            <div class="p-6 md:p-8 flex gap-6 md:gap-8 items-start">
                <div class="text-sm font-mono text-gray-300 font-bold mt-1">03</div>
                <div>
                    <h4 class="text-lg font-bold font-serif mb-2">{{ \App\Models\SiteSetting::get('alur_03_title', 'Evaluasi Pemerintah') }}</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ \App\Models\SiteSetting::get('alur_03_desc', 'Hasil survei akan digunakan oleh Bappeda Kabupaten Blitar sebagai rujukan kuat dalam merancang program pembangunan daerah di masa mendatang.') }}</p>
                </div>
            </div>
        </div>
        </div>
        @endif



        <div class="relative">
            <hr class="border-[#EAE5D9] border-t">
        </div>

        <div id="mulai-isi" class="bg-white border-2 border-[#1C1917] shadow-[4px_4px_0px_0px_#1C1917] sm:shadow-[8px_8px_0px_0px_#1C1917] rounded-sm p-6 sm:p-10 md:p-16 flex flex-col md:flex-row items-center justify-between gap-8 md:gap-12 transition-transform hover:-translate-y-1 duration-300 reveal scroll-mt-24">
            <div class="flex-1">
                <div class="flex items-center gap-4 mb-6">
                    <div class="h-[2px] bg-[#1E715B] w-12"></div>
                    <span class="text-[11px] font-bold tracking-[0.2em] text-[#1E715B] uppercase">Mulai Berpartisipasi</span>
                </div>
                <h2 class="text-4xl md:text-5xl font-black mb-6 leading-tight">
                    Siap membagikan <br><span class="text-[#1E715B] font-serif italic">ceritamu?</span>
                </h2>
                <p class="text-gray-600 text-base mb-8 max-w-md leading-relaxed">
                    {{ \App\Models\SiteSetting::get('cta_desc', 'Luangkan sekitar 5-10 menit saja. Ingat, tidak ada jawaban yang salah. Jawabanmu dijaga kerahasiaannya dengan sangat aman oleh sistem.') }}
                </p>
                
                <div class="flex flex-wrap gap-3 mb-10">
                    <span class="px-3 py-1.5 bg-gray-50 border border-gray-200 text-xs font-mono text-gray-600 rounded-sm">{{ \App\Models\SiteSetting::get('cta_badge_1', 'Hanya 5 Menit') }}</span>
                    <span class="px-3 py-1.5 bg-gray-50 border border-gray-200 text-xs font-mono text-gray-600 rounded-sm">{{ \App\Models\SiteSetting::get('cta_badge_2', 'Kerahasiaan Data Terjamin') }}</span>
                </div>

                @if(\App\Models\SiteSetting::get('questionnaire_status', true))
                <a href="/kuesioner" class="group relative inline-flex items-center justify-center gap-3 px-6 sm:px-8 py-3.5 sm:py-4 text-sm sm:text-base bg-[#1E715B] text-white font-extrabold rounded-sm border-2 border-[#1C1917] shadow-[4px_4px_0px_0px_#1C1917] hover:shadow-[2px_2px_0px_0px_#1C1917] hover:translate-x-[2px] hover:translate-y-[2px] active:translate-x-[4px] active:translate-y-[4px] active:shadow-none hover:bg-[#155a47] transition-all duration-200 whitespace-nowrap w-full sm:w-auto cursor-pointer">
                    <span class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-300 animate-pulse shrink-0"></span>
                        <span>Buka Kuesioner Sekarang</span>
                    </span>
                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-white/15 group-hover:bg-white/25 transition-colors shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="group-hover:translate-x-0.5 transition-transform duration-200"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </span>
                </a>
                @else
                <div class="inline-flex items-center justify-center gap-3 px-6 sm:px-8 py-3.5 sm:py-4 text-sm sm:text-base bg-gray-200 text-gray-500 font-bold rounded-sm border-2 border-gray-400 shadow-[3px_3px_0px_0px_#1C1917] w-full sm:w-auto cursor-not-allowed">
                    <span>Kuesioner Ditutup</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                @endif
            </div>
            
            <div class="hidden md:block w-px h-64 bg-gray-200"></div>

            <div class="w-full md:w-1/3 bg-gray-50 p-6 border border-gray-200 rounded-sm text-sm text-gray-500 leading-relaxed font-mono">
                <strong class="text-gray-800 block mb-2 font-sans">Perhatian Khusus:</strong>
                {{ \App\Models\SiteSetting::get('cta_attention', 'Kuesioner ini dibuat agar Bappeda bisa mendengarkan langsung permasalahan yang dialami anak di rumah, sekolah, maupun di lingkungan masyarakat. Sistem Jaring Aspirasi Anak ini ditujukan semata-mata untuk merancang kebijakan daerah yang benar-benar ramah anak.') }}
            </div>
        </div>

    </main>

    <x-public-footer />

    <!-- Mobile Floating Action Button -->
    <div id="mobile-fab-wrapper" class="md:hidden fixed bottom-6 right-6 z-50 transition-all duration-500 ease-in-out opacity-100 translate-y-0">
        <a href="#mulai-isi" onclick="scrollToSection(event, 'mulai-isi')" class="flex items-center justify-center gap-2 px-5 py-3 bg-[#1E715B] text-white font-bold text-sm border-2 border-[#1C1917] rounded-sm shadow-[4px_4px_0px_0px_#1C1917] hover:shadow-[2px_2px_0px_0px_#1C1917] hover:translate-x-[2px] hover:translate-y-[2px] active:translate-x-[4px] active:translate-y-[4px] active:shadow-none transition-all duration-200 animate-bounce" aria-label="Mulai Kuesioner">
            <span>Isi Kuesioner</span>
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="m19 12-7 7-7-7"/></svg>
        </a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const fabWrapper = document.getElementById('mobile-fab-wrapper');
            const ctaSection = document.getElementById('mulai-isi');
            const mainNav = document.getElementById('main-nav');

            const handleNavScroll = () => {
                if (!mainNav) return;
                if (window.scrollY > 15) {
                    mainNav.classList.add('scrolled');
                } else {
                    mainNav.classList.remove('scrolled');
                }
            };
            window.addEventListener('scroll', handleNavScroll, { passive: true });
            handleNavScroll();

            if (fabWrapper && ctaSection) {
                window.addEventListener('scroll', () => {
                    const rect = ctaSection.getBoundingClientRect();
                    // rect.top is relative to viewport.
                    // If rect.top is less than window height (with some margin), the section is on screen or above screen (scrolled past).
                    // In both cases, we want the FAB hidden.
                    if (rect.top < window.innerHeight - 150) {
                        // Hide FAB
                        fabWrapper.classList.remove('opacity-100', 'translate-y-0');
                        fabWrapper.classList.add('opacity-0', 'translate-y-10', 'pointer-events-none');
                    } else {
                        // Show FAB
                        fabWrapper.classList.remove('opacity-0', 'translate-y-10', 'pointer-events-none');
                        fabWrapper.classList.add('opacity-100', 'translate-y-0');
                    }
                }, { passive: true });
            }
        });
    </script>


    <script>
        // Scroll Reveal via Intersection Observer
        (function() {
            const revealEls = document.querySelectorAll('.reveal');
            if (!revealEls.length) return;

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target); // animate once only
                    }
                });
            }, {
                threshold: 0.08,
                rootMargin: '0px 0px -40px 0px'
            });

            revealEls.forEach(function(el) {
                observer.observe(el);
            });
        })();
    </script>

    <!-- SweetAlert2 for Livewire Errors -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.addEventListener('show-error', event => {
            Swal.fire({
                icon: 'error',
                title: 'Data Tidak Valid',
                text: event.detail.message || event.detail[0]?.message || 'Pastikan semua kolom yang wajib sudah terisi.',
                confirmButtonColor: '#1C1917',
                confirmButtonText: 'Periksa Kembali'
            });
        });
    </script>
</body>
</html>










