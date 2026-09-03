<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ $title ?? 'SI JARIK Kuesioner' }}</title>
        <link rel="icon" type="image/png" href="{{ asset('logos/kota-blitar.png') }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900|merriweather:400,400i,700,700i,900&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
                <style>
            html, body {
                overflow-x: hidden !important;
                max-width: 100vw !important;
                width: 100% !important;
                scroll-behavior: smooth;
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
                transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.15s ease;
            }
            .input-smooth:focus {
                transform: scale(1.005);
            }
        </style>
        @livewireStyles
    </head>
    <body class="antialiased min-h-screen flex flex-col selection:bg-[#1E715B] selection:text-white w-full max-w-full overflow-x-hidden m-0 p-0">
        {{ $slot }}
        @livewireScripts
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script>
            document.addEventListener('livewire:initialized', () => {
                function scrollToFirstError() {
                    setTimeout(() => {
                        // Cari seluruh elemen input/select/radio/span bertanda merah yang sedang terlihat di halaman aktif
                        const errorSelectors = [
                            'input.border-red-500',
                            'select.border-red-500',
                            'textarea.border-red-500',
                            '.border-red-500',
                            'span.text-red-500'
                        ];
                        const elements = document.querySelectorAll(errorSelectors.join(', '));
                        let firstVisible = null;

                        for (let el of elements) {
                            // Pastikan elemen berada di langkah yang sedang tampil (tidak di-hidden oleh x-show)
                            if (el.offsetParent !== null || el.getBoundingClientRect().height > 0) {
                                firstVisible = el;
                                break;
                            }
                        }

                        if (firstVisible) {
                            // Cari pembungkus pertanyaan atau field terdekat agar heading pertanyaan juga terlihat
                            const container = firstVisible.closest('.space-y-6, .grid > div, div') || firstVisible;
                            const target = (container && container !== document.body && container.getBoundingClientRect().top !== 0) 
                                ? container 
                                : firstVisible;

                            target.scrollIntoView({
                                behavior: 'smooth',
                                block: 'center'
                            });

                            // Berikan efek highlight kedip halus sesaat
                            firstVisible.classList.add('ring-2', 'ring-rose-500', 'ring-offset-2');
                            setTimeout(() => {
                                firstVisible.classList.remove('ring-2', 'ring-rose-500', 'ring-offset-2');
                            }, 2000);

                            // Fokuskan kursor ke input jika memungkinkan
                            if (typeof firstVisible.focus === 'function') {
                                firstVisible.focus({ preventScroll: true });
                            }
                        }
                    }, 120);
                }

                Livewire.on('show-error', (event) => {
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
                        customClass: {
                            popup: 'bg-[#FDFCF8] border-2 border-[#1C1917] shadow-[6px_6px_0px_0px_#1C1917] rounded-sm p-6 sm:p-8 max-w-md',
                            confirmButton: 'px-6 py-2.5 bg-[#1E715B] hover:bg-[#165b49] text-white font-bold text-sm rounded-sm border-2 border-[#1C1917] shadow-[3px_3px_0px_0px_#1C1917] hover:shadow-[1px_1px_0px_0px_#1C1917] hover:translate-x-[2px] hover:translate-y-[2px] active:shadow-none transition-all cursor-pointer'
                        }
                    }).then(() => {
                        // Otomatis smooth scroll ke field paling atas yang bertanda merah!
                        scrollToFirstError();
                    });
                });

                Livewire.on('show-duplicate-error', (event) => {
                    const data = Array.isArray(event) ? event[0] : event;
                    const name = data.name || '-';
                    const dob = data.dob || '-';
                    const location = data.location || '-';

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
                        customClass: {
                            popup: 'bg-[#FDFCF8] border-2 border-[#1C1917] shadow-[6px_6px_0px_0px_#1C1917] rounded-sm p-6 sm:p-8 max-w-md',
                            confirmButton: 'px-6 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-sm rounded-sm border-2 border-[#1C1917] shadow-[3px_3px_0px_0px_#1C1917] hover:shadow-[1px_1px_0px_0px_#1C1917] hover:translate-x-[2px] hover:translate-y-[2px] active:shadow-none transition-all cursor-pointer'
                        }
                    }).then(() => { scrollToFirstError(); });
                });

                // Smooth scroll to top ONLY when explicitly changing step
                Livewire.on('step-changed', () => {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });

                // Clear persisted form storage upon successful submission
                Livewire.on('form-submitted', () => {
                    ['step', 'name', 'dob', 'gender', 'district_id', 'village_id', 'profile', 'civil_rights', 'family_environment', 'health_and_welfare', 'special_protection'].forEach(k => {
                        localStorage.removeItem('_x_' + k);
                    });
                });
            });
        </script>
    </body>
</html>
