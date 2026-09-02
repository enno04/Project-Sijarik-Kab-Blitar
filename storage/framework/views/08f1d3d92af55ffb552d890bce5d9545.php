<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SI JARIK - Sistem Jaring Aspirasi Anak se-Blitar Raya</title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('logos/kota-blitar.png')); ?>">
    
    <!-- Fonts: Inter (Sans-serif) & Merriweather (Serif) -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900|merriweather:400,400i,700,700i,900&display=swap" rel="stylesheet" />
    
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>
        html, body {
            overflow-x: clip !important;
            max-width: 100% !important;
            width: 100% !important;
            scroll-behavior: smooth;
            touch-action: pan-y;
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
                target.scrollIntoView({ behavior: 'smooth' });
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
</head>
<body class="antialiased min-h-screen flex flex-col selection:bg-[#1E715B] selection:text-white w-full max-w-full overflow-x-hidden m-0 p-0">

    <!-- Top Navigation -->
    <nav class="w-full bg-[#F2ECE4]/95 backdrop-blur-md border-b border-[#EAE5D9] sticky top-0 z-50">
        <div class="max-w-5xl mx-auto px-4 md:px-6 py-2.5 flex justify-between items-center relative">
            <!-- Left Side: Bappeda Logo and Text -->
            <div class="flex items-center gap-2.5 md:gap-3.5 shrink-0 overflow-hidden">
                <img src="<?php echo e(asset('logos/bappeda.png')); ?>" alt="Bappeda" class="h-9 md:h-11 w-auto max-w-[60px] md:max-w-[80px] object-contain shrink-0">
                <img src="<?php echo e(asset('logos/kota-blitar.png')); ?>" alt="Blitar Raya" class="h-8 md:h-10 w-auto max-w-[60px] md:max-w-[80px] object-contain shrink-0">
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
                    <a href="#fokus" onclick="scrollToSection(event, 'fokus')" class="px-2.5 py-1.5 rounded-sm hover:text-[#1E715B] hover:bg-[#EAE5D9] transition-all">Fokus Hak</a>
                    <a href="#alur" onclick="scrollToSection(event, 'alur')" class="px-2.5 py-1.5 rounded-sm hover:text-[#1E715B] hover:bg-[#EAE5D9] transition-all">Alur Pengisian</a>
                    <div class="h-4 w-px bg-[#D4CFC6] mx-2"></div>
                    <a href="#mulai-isi" onclick="scrollToSection(event, 'mulai-isi')" class="px-4 py-2 bg-[#1E715B] text-white rounded-sm font-sans font-bold text-xs border-2 border-[#1C1917] shadow-[3px_3px_0px_0px_#1C1917] hover:shadow-[4px_4px_0px_0px_#1C1917] hover:-translate-y-0.5 active:translate-x-0.5 active:translate-y-0.5 active:shadow-[1px_1px_0px_0px_#1C1917] transition-all duration-200 flex items-center gap-2">
                        <span>Isi Kuesioner</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="m19 12-7 7-7-7"/></svg>
                    </a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="px-4 py-2 bg-gray-900 text-white rounded-sm font-sans font-bold text-xs border-2 border-gray-900 shadow-[3px_3px_0px_0px_#1C1917] hover:shadow-[4px_4px_0px_0px_#1C1917] hover:-translate-y-0.5 active:translate-x-0.5 active:translate-y-0.5 active:shadow-[1px_1px_0px_0px_#1C1917] transition-all duration-200 flex items-center gap-2 ml-1">
                        <span>Admin</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 25s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
            <a href="#fokus" onclick="scrollToSection(event, 'fokus'); toggleMobileMenu();" class="block text-gray-700 py-1.5 hover:text-[#1E715B] transition-colors">Fokus & Hak Anak</a>
            <a href="#alur" onclick="scrollToSection(event, 'alur'); toggleMobileMenu();" class="block text-gray-700 py-1.5 hover:text-[#1E715B] transition-colors">Alur Kuesioner</a>
            <div class="pt-2 border-t border-[#EAE5D9]">
                <a href="#mulai-isi" onclick="scrollToSection(event, 'mulai-isi'); toggleMobileMenu();" class="block w-full text-center px-4 py-2.5 bg-[#1E715B] text-white rounded-sm font-sans font-bold text-xs border-2 border-[#1C1917] shadow-[3px_3px_0px_0px_#1C1917] hover:shadow-[4px_4px_0px_0px_#1C1917] active:translate-x-0.5 active:translate-y-0.5 active:shadow-[1px_1px_0px_0px_#1C1917] transition-all">
                    Mulai Isi Kuesioner &darr;
                </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="block w-full mt-3 text-center px-4 py-2.5 bg-gray-900 text-white rounded-sm font-sans font-bold text-xs border-2 border-gray-900 shadow-[3px_3px_0px_0px_#1C1917] hover:shadow-[4px_4px_0px_0px_#1C1917] active:translate-x-0.5 active:translate-y-0.5 active:shadow-[1px_1px_0px_0px_#1C1917] transition-all">
                    Panel Admin &rarr;
                </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Banner -->
    <div class="w-full bg-[#FFFBF0] border-b border-[#F3E8C3] py-3 px-4 text-center text-sm text-[#927F43]">
        <span class="inline-block mr-1">&bull;</span> Kuesioner penjaringan aspirasi anak dibuka hingga <strong>31 Desember 2026</strong>. Ayo suarakan pendapatmu!
    </div>

    <!-- Main Content -->
    <main class="flex-1 w-full max-w-5xl mx-auto px-6 pt-8 md:pt-10 pb-16 md:pb-24">
        
        <!-- Pre-title separator -->
        <div class="flex items-center justify-center gap-6 mb-8 md:mb-10 opacity-80">
            <div class="h-[1px] bg-[#EAE5D9] flex-1"></div>
            <span class="text-xs font-bold tracking-[0.25em] text-[#1E715B] uppercase text-center">Sistem Informasi Jaring Aspirasi Anak</span>
            <div class="h-[1px] bg-[#EAE5D9] flex-1"></div>
        </div>

        <!-- Hero Section -->
        <div class="max-w-4xl">
            <h1 class="text-5xl md:text-[4rem] font-black leading-[1.1] tracking-tight mb-8 text-[#1C1917]">
                Bantu rancang ulang <br>
                <span class="text-[#1E715B] italic font-serif">Masa Depan</span> untuk <br>
                Blitar Raya
            </h1>

            <p class="text-lg md:text-xl text-gray-600 leading-relaxed max-w-2xl mb-14 font-medium">
                SI JARIK adalah wadah khusus untuk mendengarkan suara anak usia 10-18 tahun. Ceritakan pengalamanmu tentang sekolah, keluarga, kesehatan, hingga ruang bermain yang ramah anak.
            </p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 bg-white border border-[#EAE5D9] shadow-sm mb-8 rounded-sm">
            <div class="p-6 md:p-8 border-b md:border-b-0 border-r border-[#EAE5D9]">
                <div class="text-sm font-mono text-gray-400 mb-2">Usia Target</div>
                <div class="text-3xl font-bold font-serif text-[#1c1917]">10-18<span class="text-xl text-gray-400 font-sans ml-1">th</span></div>
            </div>
            <div class="p-6 md:p-8 border-b md:border-b-0 border-r border-[#EAE5D9]">
                <div class="text-sm font-mono text-gray-400 mb-2">Kecamatan</div>
                <div class="text-3xl font-bold font-serif text-[#1c1917]">25</div>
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

        <!-- Section 01: Core Values -->
        <div id="fokus" class="flex items-center gap-6 mb-8 relative pt-20 -mt-20">
            <div class="text-sm font-mono text-gray-400 font-bold tracking-widest">01</div>
            <div class="h-[1px] bg-[#EAE5D9] flex-1"></div>
        </div>

        <div class="grid md:grid-cols-2 gap-8 mb-24">
            <div class="bg-white border border-[#EAE5D9] shadow-[4px_4px_0px_0px_#EAE5D9] rounded-sm p-8 md:p-10 transition-transform hover:-translate-y-1 duration-300">
                <div class="text-[11px] font-bold tracking-[0.2em] text-[#1E715B] uppercase mb-5">Fokus 01</div>
                <h3 class="text-2xl font-bold font-serif mb-4 text-[#1C1917]">Pemenuhan Hak Anak</h3>
                <p class="text-gray-500 text-sm leading-relaxed">
                    Kami ingin memastikan setiap anak memiliki hak identitas (Akta Kelahiran), hak untuk berpartisipasi dan didengar pendapatnya, serta mendapatkan fasilitas pendidikan yang aman dan nyaman.
                </p>
            </div>
            <div class="bg-[#F2ECE4]/60 border border-[#EAE5D9] shadow-[4px_4px_0px_0px_#EAE5D9] rounded-sm p-8 md:p-10 transition-transform hover:-translate-y-1 duration-300">
                <div class="text-[11px] font-bold tracking-[0.2em] text-[#1E715B] uppercase mb-5">Fokus 02</div>
                <h3 class="text-2xl font-bold font-serif mb-4 text-[#1C1917]">Perlindungan & Kesejahteraan</h3>
                <p class="text-gray-500 text-sm leading-relaxed">
                    Menjaring masukan secara langsung terkait isu kesehatan anak, pola asuh di lingkungan keluarga, pencegahan perkawinan dini, dan keamanan ruang publik maupun aktivitas di internet.
                </p>
            </div>
        </div>

        <!-- Section 02: Fokus & Latar Belakang -->
        <div class="bg-[#FCF5F5] border border-[#F3E6E6] rounded-sm p-8 md:p-10 mb-24 shadow-sm">
            <div class="text-[11px] font-bold tracking-[0.2em] text-[#9B5C5C] uppercase mb-8">Latar Belakang Penjaringan</div>
            <ul class="space-y-5 text-[#7A4B4B] text-base">
                <li class="flex items-start gap-4">
                    <span class="text-[#D4A3A3] font-sans font-bold text-xl mt-[-4px]">&bull;</span> 
                    <span>Pentingnya mendengar langsung suara dan partisipasi anak-anak dari 25 kecamatan di seluruh Blitar Raya.</span>
                </li>
                <li class="flex items-start gap-4">
                    <span class="text-[#D4A3A3] font-sans font-bold text-xl mt-[-4px]">&bull;</span> 
                    <span>Mengidentifikasi kendala nyata terkait akses pendidikan, angka putus sekolah, dan kurangnya ruang bermain yang aman.</span>
                </li>
                <li class="flex items-start gap-4">
                    <span class="text-[#D4A3A3] font-sans font-bold text-xl mt-[-4px]">&bull;</span> 
                    <span>Mengevaluasi jangkauan program hak perlindungan sipil, kesejahteraan mental, dan pencegahan kekerasan/perundungan pada anak.</span>
                </li>
            </ul>
        </div>

        <!-- Section 03: Peran & Tata Cara -->
        <div id="alur" class="flex items-center gap-6 mb-8 relative pt-20 -mt-20">
            <div class="text-sm font-mono text-gray-400 font-bold tracking-widest">02</div>
            <div class="h-[1px] bg-[#EAE5D9] flex-1"></div>
        </div>

        <div class="max-w-3xl mb-12">
            <h2 class="text-3xl md:text-4xl font-bold mb-6 text-[#1c1917]">Bagaimana kuesioner ini bekerja?</h2>
            <p class="text-gray-600 leading-relaxed text-lg">
                Masukan yang kamu berikan akan direkam dan dipelajari untuk memperbaiki fasilitas dan kebijakan yang berkaitan dengan keseharianmu.
            </p>
        </div>

        <div class="bg-white border border-[#EAE5D9] rounded-sm mb-16 shadow-sm">
            <!-- Step 1 -->
            <div class="p-6 md:p-8 border-b border-[#EAE5D9] flex gap-6 md:gap-8 items-start">
                <div class="text-sm font-mono text-gray-300 font-bold mt-1">01</div>
                <div>
                    <h4 class="text-lg font-bold font-serif mb-2">Ceritakan Profilmu</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">Sistem akan meminta data dasar seperti asal kecamatan dan desa, usia, serta status sekolahmu saat ini (bersekolah, putus sekolah, atau belum sekolah).</p>
                </div>
            </div>
            <!-- Step 2 -->
            <div class="p-6 md:p-8 border-b border-[#EAE5D9] flex gap-6 md:gap-8 items-start bg-[#F8FAF9]">
                <div class="text-sm font-mono text-[#1E715B]/50 font-bold mt-1">02</div>
                <div>
                    <h4 class="text-lg font-bold font-serif mb-2 text-[#1E715B] flex items-center gap-3">
                        Bagikan Pengalamanmu <span class="text-[9px] bg-[#1E715B] text-white px-2 py-1 rounded-sm uppercase tracking-widest font-sans font-bold">Mulai Dari Sini</span>
                    </h4>
                    <p class="text-gray-600 text-sm leading-relaxed">Jawab dengan jujur tentang keseharianmu. Apakah kamu merasa aman di internet? Apakah ada fasilitas bermain di sekitarmu? Semua pertanyaan didesain sesuai hak-hak anak.</p>
                </div>
            </div>
            <!-- Step 3 -->
            <div class="p-6 md:p-8 flex gap-6 md:gap-8 items-start">
                <div class="text-sm font-mono text-gray-300 font-bold mt-1">03</div>
                <div>
                    <h4 class="text-lg font-bold font-serif mb-2">Evaluasi Pemerintah</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">Hasil survei akan digunakan oleh Bappeda Kabupaten dan Kota Blitar sebagai rujukan kuat dalam merancang program pembangunan daerah di masa mendatang.</p>
                </div>
            </div>
        </div>

        <!-- Large CTA Section -->
        <div id="mulai-isi" class="flex items-center gap-6 mb-6 mt-8 relative pt-20 -mt-20">
            <div class="text-sm font-mono text-gray-400 font-bold tracking-widest">03</div>
            <div class="h-[1px] bg-[#EAE5D9] flex-1"></div>
        </div>

        <div class="bg-white border-2 border-[#1C1917] shadow-[8px_8px_0px_0px_#1C1917] rounded-sm p-10 md:p-16 flex flex-col md:flex-row items-center justify-between gap-12 mt-2 transition-transform hover:-translate-y-1 duration-300">
            <div class="flex-1">
                <div class="flex items-center gap-4 mb-6">
                    <div class="h-[2px] bg-[#1E715B] w-12"></div>
                    <span class="text-[11px] font-bold tracking-[0.2em] text-[#1E715B] uppercase">Mulai Berpartisipasi</span>
                </div>
                <h2 class="text-4xl md:text-5xl font-black mb-6 leading-tight">
                    Siap membagikan <br><span class="text-[#1E715B] font-serif italic">ceritamu?</span>
                </h2>
                <p class="text-gray-600 text-base mb-8 max-w-md leading-relaxed">
                    Luangkan sekitar 5-10 menit saja. Ingat, tidak ada jawaban yang salah. Jawabanmu dijaga kerahasiaannya dengan sangat aman oleh sistem.
                </p>
                
                <div class="flex flex-wrap gap-3 mb-10">
                    <span class="px-3 py-1.5 bg-gray-50 border border-gray-200 text-xs font-mono text-gray-600 rounded-sm">Hanya 5 Menit</span>
                    <span class="px-3 py-1.5 bg-gray-50 border border-gray-200 text-xs font-mono text-gray-600 rounded-sm">Kerahasiaan Data Terjamin</span>
                </div>

                <a href="/kuesioner" class="group inline-flex items-center justify-center gap-2 sm:gap-3 px-5 sm:px-8 py-3.5 sm:py-4 text-sm sm:text-base bg-[#1E715B] text-white font-bold hover:bg-[#155a47] transition-all rounded-sm shadow-md whitespace-nowrap w-full sm:w-auto">
                    Buka Kuesioner Sekarang
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="group-hover:translate-x-1 transition-transform"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>
            
            <div class="hidden md:block w-px h-64 bg-gray-200"></div>

            <div class="w-full md:w-1/3 bg-gray-50 p-6 border border-gray-200 rounded-sm text-sm text-gray-500 leading-relaxed font-mono">
                <strong class="text-gray-800 block mb-2 font-sans">Perhatian Khusus:</strong>
                Kuesioner ini dibuat agar Bappeda bisa mendengarkan langsung permasalahan yang dialami anak di rumah, sekolah, maupun di lingkungan masyarakat. Sistem Jaring Aspirasi Anak ini ditujukan semata-mata untuk merancang kebijakan daerah yang benar-benar ramah anak.
            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="w-full border-t border-[#EAE5D9] bg-[#F2ECE4]/90 mt-auto py-8 md:py-6">
        <div class="max-w-5xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-6 md:gap-4 text-xs text-gray-500 font-mono">
            
            <!-- Branding Section -->
            <div class="flex flex-col sm:flex-row items-center gap-4 sm:gap-4 flex-wrap justify-center text-center sm:text-left">
                <!-- Logos -->
                <div class="flex items-center justify-center gap-4">
                    <img src="<?php echo e(asset('logos/bappeda.png')); ?>" alt="Bappeda" class="h-9 sm:h-10 w-auto object-contain drop-shadow-sm">
                    <img src="<?php echo e(asset('logos/kota-blitar.png')); ?>" alt="Blitar Raya" class="h-9 sm:h-10 w-auto object-contain drop-shadow-sm">
                </div>
                
                <!-- Divider (Desktop Only) -->
                <div class="h-8 w-px bg-[#D4CFC6] mx-2 hidden sm:block"></div>
                
                <!-- Text -->
                <div class="flex flex-col">
                    <span class="font-serif italic text-gray-800 font-bold text-base leading-tight">SI JARIK</span> 
                    <span class="text-[11px] font-sans tracking-wide mt-0.5">Bappeda Kabupaten & Kota Blitar</span>
                </div>
            </div>
            
            <!-- Contact Section -->
            <div class="flex flex-col sm:flex-row items-center gap-3 sm:gap-6 text-center w-full md:w-auto pt-6 border-t border-[#D4CFC6]/50 md:border-0 md:pt-0">
                <a href="mailto:bappeda@blitarkab.go.id" class="hover:text-[#1E715B] transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    bappeda@blitarkab.go.id
                </a>
                <span class="text-[#D4CFC6] hidden sm:inline">|</span> 
                <a href="#" class="hover:text-[#1E715B] transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    Hubungi +62 9999-9999-9999
                </a>
            </div>
            
        </div>
    </footer>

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

</body>
</html>










<?php /**PATH D:\KodingProject\Project-Sijarik-Kab-Blitar\resources\views/landing.blade.php ENDPATH**/ ?>