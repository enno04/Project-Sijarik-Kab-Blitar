<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, shrink-to-fit=no">
        <title>{{ $title ?? 'SI JARIK Kuesioner' }}</title>
        <x-favicon />
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900|merriweather:400,400i,700,700i,900&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            html {
                scroll-behavior: smooth !important;
            }
            html, body {
                overflow-x: clip !important;
                max-width: 100vw !important;
                width: 100% !important;
                scroll-behavior: smooth !important;
                touch-action: pan-y;
            }
            body {
                background-color: #FDFCF8;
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
            .form-radio:checked { background-color: #1E715B; border-color: #1E715B; }
            .form-checkbox:checked { background-color: #1E715B; border-color: #1E715B; }

            /* Smooth Step Transitions */
            [x-cloak] { display: none !important; }
            
            .input-smooth {
                transition: border-color 0.2s ease, box-shadow 0.2s ease;
            }

            /* Cegah auto-zoom di HP (iOS Safari & Android) saat mengetik / memilih opsi */
            @media screen and (max-width: 768px) {
                input, select, textarea {
                    font-size: 16px !important;
                }
            }

            /* Cegah double-tap zoom pada tombol dan opsi */
            button, a, label, input, select, textarea {
                touch-action: manipulation;
            }

            /* Izinkan background page tetap dapat di-scroll saat SweetAlert aktif */
            body.swal2-shown:not(.swal2-no-backdrop):not(.swal2-toast-shown) {
                overflow-y: auto !important;
            }

            /* Floating Nav Active Scroll Elevation */
            #questionnaire-nav.scrolled {
                box-shadow: 0 8px 24px -4px rgba(28, 25, 23, 0.08), 0 2px 6px -2px rgba(28, 25, 23, 0.04) !important;
                border-bottom-color: #D4CFC6 !important;
                background-color: rgba(255, 255, 255, 0.98) !important;
            }
        </style>
        @livewireStyles
    </head>
    <body class="antialiased min-h-screen flex flex-col selection:bg-[#1E715B] selection:text-white w-full max-w-full overflow-x-clip m-0 p-0">
        {{ $slot }}
        @livewireScripts
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            // Cegah multi-touch pinch-to-zoom (2 jari) di layar HP
            document.addEventListener('touchstart', function(e) {
                if (e.touches && e.touches.length > 1) {
                    e.preventDefault();
                }
            }, { passive: false });

            // Cegah gesture pinch zoom di iOS Safari agar layar tetap statis
            document.addEventListener('gesturestart', function(e) { e.preventDefault(); });
            document.addEventListener('gesturechange', function(e) { e.preventDefault(); });
            document.addEventListener('gestureend', function(e) { e.preventDefault(); });

            // Cegah double tap to zoom yang tidak disengaja tanpa mengganggu klik input/tombol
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

            document.addEventListener('DOMContentLoaded', () => {
                const nav = document.getElementById('questionnaire-nav');
                const handleNavScroll = () => {
                    if (!nav) return;
                    if (window.scrollY > 15) {
                        nav.classList.add('scrolled');
                    } else {
                        nav.classList.remove('scrolled');
                    }
                };
                window.addEventListener('scroll', handleNavScroll, { passive: true });
                handleNavScroll();
            });

            document.addEventListener('livewire:initialized', () => {
                function findFirstErrorElement() {
                    // Cari container langkah formulir yang sedang aktif dan terlihat di layar
                    const activeStep = document.querySelector(
                        'div[x-show*="step === 1"]:not([style*="display: none"]), ' +
                        'div[x-show*="step === 2"]:not([style*="display: none"]), ' +
                        'div[x-show*="step === 3"]:not([style*="display: none"]), ' +
                        'div[x-show*="step === 4"]:not([style*="display: none"]), ' +
                        'div[x-show*="step === 5"]:not([style*="display: none"])'
                    ) || document.querySelector('form') || document;

                    // Seluruh penanda isian error dari Langkah 1 hingga Langkah 5
                    const selectors = [
                        '.text-red-500',
                        '.text-rose-600.font-bold',
                        'div.border-red-300',
                        'div.border-red-400',
                        'div.border-red-500',
                        'input.border-red-500',
                        'select.border-red-500',
                        'textarea.border-red-500',
                        'label.border-red-500'
                    ];

                    const elements = activeStep.querySelectorAll(selectors.join(', '));

                    for (let el of elements) {
                        // Lewati banner ringkasan di paling atas agar tidak keliru men-scroll ke judul halaman
                        if (el.closest('.step-error-banner') || el.closest('.nav-error-banner')) {
                            continue;
                        }

                        // Lewati pesan error yang sudah dibersihkan saat user memilih opsi
                        if (el.getAttribute('data-cleared') === 'true' || el.style.display === 'none') {
                            continue;
                        }

                        // Pastikan elemen tidak tersembunyi oleh logika bercabang Alpine x-show
                        if (el.offsetParent === null && el.getBoundingClientRect().height === 0) {
                            continue;
                        }

                        // Cek apakah ada parent di dalam activeStep yang memiliki display none
                        let parent = el;
                        let isHidden = false;
                        while (parent && parent !== activeStep && parent !== document.body) {
                            if (window.getComputedStyle(parent).display === 'none') {
                                isHidden = true;
                                break;
                            }
                            parent = parent.parentElement;
                        }
                        if (isHidden) continue;

                        // Cari container pembungkus pertanyaan utama agar nomor pertanyaan dan labelnya terlihat utuh
                        const questionContainer = el.closest('.border-red-300, .border-red-400, .border-red-500, .pt-6, .p-3, .p-4, .space-y-1, .space-y-2');
                        if (questionContainer && !questionContainer.classList.contains('step-error-banner') && !questionContainer.classList.contains('nav-error-banner') && questionContainer.id !== 'block-violence-details') {
                            return questionContainer;
                        }

                        return el;
                    }

                    return null;
                }

                function scrollToFirstError(delay = 60) {
                    setTimeout(() => {
                        const target = findFirstErrorElement();
                        if (!target) return;

                        // Perhitungkan tinggi sticky navbar agar elemen tidak tertutup bilah menu atas
                        const nav = document.querySelector('nav');
                        const navHeight = nav ? nav.offsetHeight : 70;
                        const rect = target.getBoundingClientRect();
                        const currentScroll = window.pageYOffset || document.documentElement.scrollTop;
                        const targetY = currentScroll + rect.top - navHeight - 25;

                        // Smooth scroll tepat di bawah navbar
                        window.scrollTo({
                            top: Math.max(0, targetY),
                            behavior: 'smooth'
                        });

                        // Highlight kedip halus agar mata responden langsung tertuju pada isian yang terlewat
                        target.classList.add('ring-2', 'ring-rose-500', 'ring-offset-2', 'transition-all', 'duration-300');
                        setTimeout(() => {
                            target.classList.remove('ring-2', 'ring-rose-500', 'ring-offset-2');
                        }, 2500);

                        // Fokuskan input text/select jika ada (hindari radio sr-only agar tidak loncat)
                        const focusInput = target.querySelector('input:not(.sr-only), select, textarea');
                        if (focusInput && typeof focusInput.focus === 'function') {
                            focusInput.focus({ preventScroll: true });
                        }
                    }, delay);
                }

                // Dengarkan event scroll langsung dari Livewire
                Livewire.on('scroll-to-first-error', () => {
                    scrollToFirstError(50);
                });

                Livewire.on('show-error', (event) => {
                    // Otomatis langsung scroll up ke isian bertanda merah pertama seketika tombol lanjut ditekan!
                    scrollToFirstError(50);

                    const msg = (typeof event === 'object' && event !== null) 
                        ? (event.message || (event[0] && event[0].message) || 'Terdapat isian wajib yang belum Anda lengkapi. Silakan periksa kembali formulir.') 
                        : event;

                    Swal.fire({
                        title: '<div class="font-serif font-black text-2xl text-[#1C1917] tracking-tight">Perhatian</div>',
                        html: `
                            <div class="text-sm text-gray-600 leading-relaxed mt-2 text-left space-y-3">
                                <p>${msg}</p>
                                <div class="p-3 bg-rose-50 border-2 border-rose-200 rounded-sm text-rose-900 text-xs font-mono flex items-center gap-2">
                                    <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    <span>Lengkapi isian bertanda merah sebelum berpindah halaman.</span>
                                </div>
                            </div>
                        `,
                        icon: 'warning',
                        iconColor: '#E11D48',
                        confirmButtonText: 'Saya Mengerti',
                        buttonsStyling: false,
                        returnFocus: false, // JANGAN kembalikan fokus ke tombol Lanjut di bawah
                        heightAuto: false,  // JANGAN set height: auto !important pada html/body
                        scrollbarPadding: false,
                        didClose: () => {
                            // Pastikan posisi scroll tetap terpusat di pertanyaan error setelah modal ditutup
                            scrollToFirstError(80);
                        },
                        customClass: {
                            popup: 'bg-[#FDFCF8] border-2 border-[#1C1917] shadow-[6px_6px_0px_0px_#1C1917] rounded-sm p-6 sm:p-8 max-w-md',
                            confirmButton: 'px-6 py-2.5 bg-[#1E715B] hover:bg-[#165b49] text-white font-bold text-sm rounded-sm border-2 border-[#1C1917] shadow-[3px_3px_0px_0px_#1C1917] hover:shadow-[1px_1px_0px_0px_#1C1917] hover:translate-x-[2px] hover:translate-y-[2px] active:shadow-none transition-all cursor-pointer'
                        }
                    }).then(() => {
                        scrollToFirstError(100);
                    });
                });

                let _dismissedDuplicateKey = null;
                let _isDuplicateModalActive = false;

                const handleDuplicateError = (event) => {
                    let data = event;
                    if (event && event.detail) {
                        data = event.detail;
                    }
                    while (Array.isArray(data)) {
                        data = data[0];
                    }
                    if (data && typeof data === 'object' && data[0] && typeof data[0] === 'object') {
                        data = data[0];
                    }
                    data = data || {};

                    const name = data.name || '-';
                    const dob = data.dob || '-';
                    const location = data.location || '-';
                    const key = data.key || (name + '|' + location);
                    const force = Boolean(data.force);

                    // 1. Jika modal SweetAlert sedang terbuka/aktif di layar, jangan buka lagi
                    if (typeof Swal !== 'undefined' && (Swal.isVisible() || _isDuplicateModalActive)) {
                        return;
                    }

                    // 2. Jika modal untuk data duplikat ini sudah pernah ditutup oleh pengguna,
                    // dan pengguna sedang mengetik/mengedit (bukan dipaksa tombol 'Lanjutkan'):
                    // JANGAN munculkan modal lagi agar tidak mengganggu proses pengetikan nama baru!
                    if (!force && _dismissedDuplicateKey === key) {
                        return;
                    }

                    // 3. Jika pengguna saat ini sedang fokus aktif di input nama (sedang mengetik):
                    // dan bukan dipaksa oleh tombol 'Lanjutkan' (force == false):
                    // Jangan merebut fokus pengguna dengan modal pop-up!
                    const activeEl = document.activeElement;
                    if (!force && activeEl && activeEl.tagName === 'INPUT' && (activeEl.getAttribute('wire:model') || '').includes('name')) {
                        return;
                    }

                    // 4. Debounce minimal 800ms
                    if (window._lastDuplicateAlertTime && (Date.now() - window._lastDuplicateAlertTime < 800)) {
                        return;
                    }
                    window._lastDuplicateAlertTime = Date.now();
                    _isDuplicateModalActive = true;

                    scrollToFirstError(50);

                    Swal.fire({
                        title: '<div class="font-serif font-black text-2xl text-rose-700 tracking-tight">Data Sudah Pernah Terdaftar!</div>',
                        html: `
                            <div class="text-sm text-gray-700 leading-relaxed mt-3 text-left space-y-3">
                                <p class="text-xs text-gray-500 font-medium">Sistem mendeteksi bahwa kuesioner untuk data identitas anak berikut sudah pernah diisi dan tersimpan:</p>
                                
                                <div class="p-3.5 bg-rose-50 border-2 border-rose-200 rounded-sm space-y-2 text-xs font-mono">
                                    <div class="flex justify-between border-b border-rose-100 pb-1.5">
                                        <span class="text-gray-500 font-semibold">Nama:</span>
                                        <span class="font-bold text-[#1C1917]">${name}</span>
                                    </div>
                                    <div class="flex justify-between border-b border-rose-100 pb-1.5">
                                        <span class="text-gray-500 font-semibold">Tanggal Lahir:</span>
                                        <span class="font-bold text-[#1C1917]">${dob}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500 font-semibold">Wilayah:</span>
                                        <span class="font-bold text-[#1C1917]">${location}</span>
                                    </div>
                                </div>

                                <div class="p-3 bg-amber-50 border border-amber-200 rounded-sm text-amber-900 text-xs flex items-center gap-2 font-medium">
                                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    <span>Setiap anak hanya diperbolehkan mengisi kuesioner sebanyak 1 kali.</span>
                                </div>
                            </div>
                        `,
                        icon: 'error',
                        iconColor: '#E11D48',
                        confirmButtonText: 'Periksa Kembali Data',
                        buttonsStyling: false,
                        returnFocus: false,
                        heightAuto: false,
                        scrollbarPadding: false,
                        didClose: () => {
                            _isDuplicateModalActive = false;
                            _dismissedDuplicateKey = key;
                            scrollToFirstError(80);
                            setTimeout(() => {
                                const nameInput = document.querySelector('input[wire\\:model*="name"]');
                                if (nameInput) {
                                    nameInput.focus();
                                    try { nameInput.select(); } catch (e) {}
                                }
                            }, 100);
                        },
                        customClass: {
                            popup: 'bg-[#FDFCF8] border-2 border-[#1C1917] shadow-[6px_6px_0px_0px_#1C1917] rounded-sm p-6 sm:p-8 max-w-md',
                            confirmButton: 'px-6 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-sm rounded-sm border-2 border-[#1C1917] shadow-[3px_3px_0px_0px_#1C1917] hover:shadow-[1px_1px_0px_0px_#1C1917] hover:translate-x-[2px] hover:translate-y-[2px] active:shadow-none transition-all cursor-pointer'
                        }
                    }).then(() => {
                        _isDuplicateModalActive = false;
                        _dismissedDuplicateKey = key;
                        scrollToFirstError(100);
                        setTimeout(() => {
                            const nameInput = document.querySelector('input[wire\\:model*="name"]');
                            if (nameInput) {
                                nameInput.focus();
                                try { nameInput.select(); } catch (e) {}
                            }
                        }, 100);
                    });
                };

                Livewire.on('show-duplicate-error', handleDuplicateError);
                window.addEventListener('show-duplicate-error', handleDuplicateError);

                Livewire.on('clear-duplicate-state', () => {
                    _dismissedDuplicateKey = null;
                });
                window.addEventListener('clear-duplicate-state', () => {
                    _dismissedDuplicateKey = null;
                });

                // Smooth scroll to top when changing step
                Livewire.on('step-changed', () => {
                    requestAnimationFrame(() => {
                        setTimeout(() => {
                            window.scrollTo({ top: 0, behavior: 'smooth' });
                        }, 35);
                    });
                });

                // Clear persisted form storage upon successful submission
                Livewire.on('form-submitted', () => {
                    try {
                        sessionStorage.setItem('sijarik_return_to_top', 'true');
                    } catch (e) {}
                    if (typeof window.clearAllQuestionnaireData === 'function') {
                        window.clearAllQuestionnaireData();
                    }
                });
            });

            // Global helper untuk membersihkan seluruh data kuesioner dari browser storage (localStorage & sessionStorage)
            window.clearAllQuestionnaireData = function() {
                try {
                    // 1. Hapus semua key localStorage yang terkait Alpine persist (_x_*) dan kuesioner
                    const keysToRemove = [];
                    for (let i = 0; i < localStorage.length; i++) {
                        const key = localStorage.key(i);
                        if (!key) continue;
                        if (
                            key.startsWith('_x_') ||
                            key.includes('questionnaire') ||
                            key.includes('step') ||
                            key.includes('profile') ||
                            key.includes('civil_rights') ||
                            key.includes('child_participation') ||
                            key.includes('family_environment') ||
                            key.includes('early_marriage') ||
                            key.includes('child_friendly') ||
                            key.includes('health_and_welfare') ||
                            key.includes('education_and_culture') ||
                            key.includes('special_protection') ||
                            key.includes('aspiration') ||
                            ['name', 'dob', 'gender', 'district_id', 'village_id'].includes(key)
                        ) {
                            keysToRemove.push(key);
                        }
                    }
                    keysToRemove.forEach(k => {
                        try { localStorage.removeItem(k); } catch (e) {}
                    });

                    // 2. Hapus daftar key eksplisit dari localStorage & sessionStorage
                    const explicitKeys = [
                        'step', 'name', 'dob', 'gender', 'district_id', 'village_id',
                        'profile', 'civil_rights', 'child_participation', 'family_environment',
                        'early_marriage_prevention', 'child_friendly_public_space',
                        'health_and_welfare', 'education_and_culture', 'special_protection'
                    ];
                    explicitKeys.forEach(k => {
                        try {
                            localStorage.removeItem(k);
                            localStorage.removeItem('_x_' + k);
                            sessionStorage.removeItem(k);
                            sessionStorage.removeItem('_x_' + k);
                        } catch (e) {}
                    });
                } catch (err) {
                    console.warn('Gagal membersihkan penyimpanan kuesioner:', err);
                }
            };

            // Global smooth scroll helper
            window.smoothScrollToTop = function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            };

            // Floating Scroll-to-Top Button Toggle on scroll with Smart Footer Collision Detection
            document.addEventListener('DOMContentLoaded', () => {
                const scrollBtn = document.getElementById('scrollToTopBtn');
                if (scrollBtn) {
                    let isScrollBtnVisible = false;
                    let isTicking = false;

                    const updateScrollBtn = () => {
                        const scrolled = window.pageYOffset || document.documentElement.scrollTop;
                        
                        // 1. Tampilkan jika sudah scroll melewati 260px
                        if (scrolled > 260) {
                            if (!isScrollBtnVisible) {
                                scrollBtn.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-3');
                                scrollBtn.classList.add('opacity-100', 'pointer-events-auto', 'translate-y-0');
                                isScrollBtnVisible = true;
                            }
                        } else {
                            if (isScrollBtnVisible) {
                                scrollBtn.classList.remove('opacity-100', 'pointer-events-auto', 'translate-y-0');
                                scrollBtn.classList.add('opacity-0', 'pointer-events-none', 'translate-y-3');
                                isScrollBtnVisible = false;
                            }
                        }

                        // 2. Pada Layar Desktop (>= 640px): Angkat tombol jika footer terlihat agar melayang rapi di atas footer
                        if (window.innerWidth >= 640) {
                            const footer = document.querySelector('footer');
                            if (footer) {
                                const footerRect = footer.getBoundingClientRect();
                                const windowHeight = window.innerHeight;
                                
                                if (footerRect.top < windowHeight) {
                                    const footerVisibleHeight = windowHeight - footerRect.top;
                                    scrollBtn.style.bottom = `${Math.max(24, footerVisibleHeight + 16)}px`;
                                } else {
                                    scrollBtn.style.bottom = '24px';
                                }
                            } else {
                                scrollBtn.style.bottom = '24px';
                            }
                        } else {
                            // Pada Layar HP (< 640px): Tetap berada di posisi bawah (area footer) dan TIDAK terangkat ke atas pagination!
                            scrollBtn.style.bottom = '16px';
                        }
                    };

                    window.addEventListener('scroll', () => {
                        if (!isTicking) {
                            window.requestAnimationFrame(() => {
                                updateScrollBtn();
                                isTicking = false;
                            });
                            isTicking = true;
                        }
                    }, { passive: true });

                    window.addEventListener('resize', () => {
                        if (!isTicking) {
                            window.requestAnimationFrame(() => {
                                updateScrollBtn();
                                isTicking = false;
                            });
                            isTicking = true;
                        }
                    }, { passive: true });

                    // Jalankan kalkulasi awal jika halaman di-reload saat posisi scroll sudah di bawah
                    updateScrollBtn();
                }
            });
        </script>

        <!-- Floating Smooth Scroll to Top Button (Aktif di HP & Desktop) -->
        <div id="scrollToTopBtn" 
             class="fixed bottom-4 sm:bottom-6 right-4 sm:right-8 z-40 opacity-0 pointer-events-none translate-y-3 transition-all duration-200 ease-out flex items-center">
            <button type="button" 
                    onclick="window.smoothScrollToTop()" 
                    aria-label="Kembali ke atas"
                    title="Kembali ke atas formulir"
                    class="group flex items-center justify-center gap-1.5 sm:gap-2 w-10 h-10 sm:w-auto sm:h-auto px-0 sm:px-4 py-0 sm:py-2.5 bg-[#1E715B] text-white font-sans font-bold text-xs sm:text-sm border-2 border-[#1C1917] rounded-sm shadow-[3px_3px_0px_0px_#1C1917] hover:shadow-[1px_1px_0px_0px_#1C1917] hover:translate-x-[2px] hover:translate-y-[2px] active:translate-x-[3px] active:translate-y-[3px] active:shadow-none hover:bg-[#165b49] transition-all cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="group-hover:-translate-y-0.5 transition-transform duration-150 shrink-0">
                    <path d="m18 15-6-6-6 6"/>
                </svg>
                <span class="hidden sm:inline tracking-tight font-serif">Ke Atas</span>
            </button>
        </div>
    </body>
</html>
