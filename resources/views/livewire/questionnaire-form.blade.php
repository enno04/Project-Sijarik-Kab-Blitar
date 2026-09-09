<div class="w-full min-h-screen flex flex-col">
    <script>
    window.clearErrorBadge = function(event) {
        const input = event.target;
        if (!input) return;

        // Jika text input/date/textarea, hanya bersihkan jika nilainya tidak kosong
        if ((input.type === 'text' || input.type === 'date' || input.tagName === 'TEXTAREA') && input.value.trim() === '') {
            return;
        }
        // Jika select dropdown, hanya bersihkan jika opsi yang dipilih bukan kosong
        if (input.tagName === 'SELECT' && input.value === '') {
            return;
        }

        // Hapus border merah langsung dari input/select itu sendiri
        input.classList.remove('border-red-500', 'border-red-300');

        // Cari container pertanyaan terdekat yang memiliki styling error merah
        let container = input.closest('.p-3, .pt-6, .p-3\\.5, .p-4, .p-2, label, div');
        while (container && container !== document.body && container.tagName !== 'FORM') {
            const hasRedBorder = container.classList.contains('border-red-300') || 
                                 container.classList.contains('border-red-500') || 
                                 container.classList.contains('border-red-400');
            const errorSpans = container.querySelectorAll('.text-red-500');

            if ((hasRedBorder || errorSpans.length > 0) && container.id !== 'block-violence-details') {
                // Hapus kelas merah pada container
                container.classList.remove('border-red-300', 'border-red-500', 'border-red-400');
                
                // Hapus kelas merah pada semua elemen di dalam container
                container.querySelectorAll('.border-red-500, .border-red-300, .border-red-400').forEach(el => {
                    el.classList.remove('border-red-500', 'border-red-300', 'border-red-400');
                });

                // Sembunyikan pesan error teks merah seketika
                errorSpans.forEach(el => {
                    el.style.display = 'none';
                    el.setAttribute('data-cleared', 'true');
                });
                break;
            }
            container = container.parentElement;
        }

        // Cek apakah masih ada isian bertanda merah yang tersisa di halaman aktif
        setTimeout(() => {
            const activeStep = document.querySelector('div[x-show*="step === 1"]:not([style*="display: none"]), div[x-show*="step === 2"]:not([style*="display: none"]), div[x-show*="step === 3"]:not([style*="display: none"]), div[x-show*="step === 4"]:not([style*="display: none"]), div[x-show*="step === 5"]:not([style*="display: none"])') || document.querySelector('form');

            if (activeStep) {
                const remainingErrors = activeStep.querySelectorAll('.text-red-500:not([style*="display: none"]):not([data-cleared="true"])');
                if (remainingErrors.length === 0) {
                    document.querySelectorAll('.step-error-banner, .nav-error-banner').forEach(b => {
                        b.style.display = 'none';
                    });
                }
            }
        }, 30);
    };

    // Pasang capturing event listener agar menangkap interaksi secara instan tanpa hambatan
    document.addEventListener('change', function(e) {
        if (e.target && e.target.closest('form')) {
            window.clearErrorBadge(e);
        }
    }, true);

    document.addEventListener('input', function(e) {
        if (e.target && e.target.closest('form')) {
            window.clearErrorBadge(e);
        }
    }, true);
</script>
    <!-- Top Nav -->
    <nav id="questionnaire-nav" class="w-full bg-white/95 backdrop-blur-md border-b border-[#EAE5D9] sticky top-0 z-50 shadow-xs transition-all duration-300">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 py-3 flex justify-between items-center">
            <div class="flex items-center gap-2 sm:gap-3">
                <img src="{{ asset('logos/bappeda.png') }}" alt="Bappeda" class="h-7 sm:h-9 w-auto object-contain">
                <div class="h-5 sm:h-6 w-px bg-[#D4CFC6] mx-0.5"></div>
                <div class="flex flex-col">
                    <span class="font-bold font-serif text-xs sm:text-base tracking-tight text-[#1C1917] leading-none">SI JARIK</span>
                    <span class="text-[9px] sm:text-[10px] text-gray-500 font-sans leading-tight mt-0.5 hidden sm:block">Kuesioner Aspirasi</span>
                </div>

            </div>
            @if ($isSubmitted || session()->has('success'))
            <a href="/" onclick="if (typeof window.returnToLandingTop === 'function') { return window.returnToLandingTop(event); } else { try { sessionStorage.setItem('sijarik_return_to_top', 'true'); } catch(e){} window.location.replace('/'); return false; }" class="group text-xs font-bold text-[#1C1917] hover:text-[#1E715B] transition-all flex items-center gap-1.5 sm:gap-2 px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-sm border-2 border-[#1C1917] bg-[#FDFCF8] shadow-[2px_2px_0px_0px_#1C1917] hover:shadow-[3px_3px_0px_0px_#1C1917] hover:-translate-y-0.5 active:translate-x-[1px] active:translate-y-[1px] active:shadow-none duration-150 cursor-pointer shrink-0">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="group-hover:-translate-x-0.5 transition-transform duration-150"><path d="m15 18-6-6 6-6"/></svg>
                <span class="hidden sm:inline">Kembali ke Beranda</span>
                <span class="sm:hidden">Kembali</span>
            </a>
            @else
            <a href="/" onclick="confirmLeavePage(event)" class="group text-xs font-bold text-[#1C1917] hover:text-[#1E715B] transition-all flex items-center gap-1.5 sm:gap-2 px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-sm border-2 border-[#1C1917] bg-[#FDFCF8] shadow-[2px_2px_0px_0px_#1C1917] hover:shadow-[3px_3px_0px_0px_#1C1917] hover:-translate-y-0.5 active:translate-x-[1px] active:translate-y-[1px] active:shadow-none duration-150 cursor-pointer shrink-0">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="group-hover:-translate-x-0.5 transition-transform duration-150"><path d="m15 18-6-6 6-6"/></svg>
                <span class="hidden sm:inline">Kembali ke Halaman</span>
                <span class="sm:hidden">Kembali</span>
            </a>
            @endif
        </div>
        @if(!$isSubmitted && !session()->has('success'))
        <!-- Progress Bar -->
        <div class="w-full h-1 bg-[#EAE5D9]">
            <div class="h-full bg-[#1E715B] transition-all duration-300 ease-out" style="width: {{ ($step / $maxSteps) * 100 }}%;" :style="'width: ' + (step / {{ $maxSteps }}) * 100 + '%'"></div>
        </div>
        @endif
    </nav>

    <main class="w-full max-w-4xl mx-auto px-3.5 sm:px-6 py-6 sm:py-10 md:py-16">
        
        @if ($isSubmitted || session()->has('success'))
            <!-- SCRIPT PENCEGAH BACK BROWSER & PEMBERSIH INSTAN -->
            <script>
                // 1. Eksekusi pembersihan penyimpanan browser seketika saat halaman sukses tampil
                if (typeof window.clearAllQuestionnaireData === 'function') {
                    window.clearAllQuestionnaireData();
                }
                try {
                    sessionStorage.setItem('sijarik_return_to_top', 'true');
                } catch (e) {}

                // Helper kembali ke beranda dengan smooth scroll ke paling atas
                window.returnToLandingTop = function(event) {
                    if (event) event.preventDefault();
                    if (typeof window.clearAllQuestionnaireData === 'function') {
                        window.clearAllQuestionnaireData();
                    }
                    try {
                        sessionStorage.setItem('sijarik_return_to_top', 'true');
                    } catch (e) {}
                    window.location.replace('/');
                    return false;
                };

                // 2. Proteksi Tombol Back Browser: Jangan izinkan kembali ke formulir Halaman 5
                (function() {
                    try {
                        window.history.replaceState({ page: 'questionnaire_completed' }, document.title, window.location.href);
                        window.history.pushState({ page: 'questionnaire_trap' }, document.title, window.location.href);
                        
                        window.onpopstate = function(e) {
                            if (typeof window.clearAllQuestionnaireData === 'function') {
                                window.clearAllQuestionnaireData();
                            }
                            try {
                                sessionStorage.setItem('sijarik_return_to_top', 'true');
                            } catch (err) {}
                            // Pengguna menekan tombol Kembali di browser -> Langsung arahkan ke beranda dengan smooth scroll ke atas
                            window.location.replace('/');
                        };

                        // Mencegah cache browser (bfcache) menampilkan kembali halaman pengisian
                        window.addEventListener('pageshow', function(event) {
                            if (event.persisted) {
                                if (typeof window.clearAllQuestionnaireData === 'function') {
                                    window.clearAllQuestionnaireData();
                                }
                                try {
                                    sessionStorage.setItem('sijarik_return_to_top', 'true');
                                } catch (err) {}
                                window.location.replace('/');
                            }
                        });
                    } catch (err) {}
                })();
            </script>

            <!-- HALAMAN KHUSUS SUKSES PENGISIAN FORMULIR -->
            <div class="max-w-2xl mx-auto my-6 sm:my-12 p-8 sm:p-12 bg-white border-2 border-[#1C1917] shadow-[8px_8px_0px_0px_#1C1917] rounded-sm text-center animate-in fade-in zoom-in-95 duration-400">
                <!-- Big Badge with Animated Checkmark -->
                <div class="w-20 h-20 sm:w-24 sm:h-24 bg-emerald-100 border-2 border-[#1C1917] shadow-[4px_4px_0px_0px_#1C1917] rounded-full flex items-center justify-center mx-auto mb-6">
                    <x-lucide-check-circle class="w-10 h-10 sm:w-12 sm:h-12 text-[#1E715B]" />
                </div>
                
                <div class="inline-block px-3.5 py-1 bg-emerald-50 border border-emerald-300 text-[#1E715B] text-xs font-mono font-bold uppercase tracking-wider rounded-sm mb-3">
                    Pengisian Selesai & Terverifikasi
                </div>

                <h2 class="text-3xl sm:text-4xl font-black font-serif text-[#1C1917] mb-4">
                    Aspirasimu Berhasil Dikirim!
                </h2>
                
                <p class="text-gray-600 max-w-lg mx-auto text-sm sm:text-base leading-relaxed mb-6">
                    Terima kasih banyak atas partisipasimu dalam jaring aspirasi anak. Suara dan pandanganmu sangat berharga dan akan menjadi bahan evaluasi penting bagi pembangunan daerah Kabupaten Blitar yang ramah anak.
                </p>

                <!-- HANYA SATU TOMBOL: KEMBALI KE HALAMAN BERANDA -->
                <div class="mt-8">
                    <a href="/" onclick="return window.returnToLandingTop(event);" class="group inline-flex items-center justify-center gap-2.5 px-8 py-3.5 bg-[#1E715B] text-white font-bold text-sm sm:text-base border-2 border-[#1C1917] rounded-sm shadow-[4px_4px_0px_0px_#1C1917] hover:bg-[#165b49] hover:shadow-[5px_5px_0px_0px_#1C1917] hover:-translate-y-0.5 active:translate-x-[2px] active:translate-y-[2px] active:shadow-none transition-all duration-150 cursor-pointer">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="group-hover:-translate-x-1 transition-transform duration-200"><path d="m15 18-6-6 6-6"/></svg>
                        <span>Kembali ke Halaman Beranda</span>
                    </a>
                </div>
            </div>

            <!-- Catatan Keamanan Sistem di Luar Card (Paling Bawah) -->
            <div class="mt-6 sm:mt-8 max-w-lg mx-auto px-4 py-3 bg-[#FDFCF8] border border-[#EAE5D9] rounded-sm text-center shadow-xs flex items-center justify-center gap-2.5 text-xs text-gray-500 font-mono">
                <svg class="w-4 h-4 text-[#1E715B] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                <span>Data telah terkunci dan tersimpan aman. Setiap anak hanya dapat melakukan pengisian kuesioner sebanyak 1 kali.</span>
            </div>
        @elseif(\App\Models\SiteSetting::get('questionnaire_status', true))
        <form wire:submit.prevent="submit" class="relative"
    x-data="{
        step: @entangle('step').live,
        name: @entangle('name').live,
        dob: @entangle('dob').live,
        dob_day: '',
        dob_month: '',
        dob_year: '',
        gender: @entangle('gender').live,
        district_id: @entangle('district_id').live,
        village_id: @entangle('village_id').live,
        profile: @entangle('profile').live,
        civil_rights: @entangle('civil_rights').live,
        child_participation: @entangle('child_participation').live,
        family_environment: @entangle('family_environment').live,
        early_marriage_prevention: @entangle('early_marriage_prevention').live,
        child_friendly_public_space: @entangle('child_friendly_public_space').live,
        health_and_welfare: @entangle('health_and_welfare').live,
        education_and_culture: @entangle('education_and_culture').live,
        special_protection: @entangle('special_protection').live,
        initDob() {
            if (this.dob && typeof this.dob === 'string' && this.dob.includes('-')) {
                const parts = this.dob.split('-');
                if (parts.length === 3) {
                    const y = parseInt(parts[0], 10);
                    const minYear = {{ now()->subYears(19)->year }};
                    const maxYear = {{ now()->subYears(10)->year }};
                    if (y < minYear || y > maxYear) {
                        this.dob = '';
                        this.dob_year = '';
                        this.dob_month = '';
                        this.dob_day = '';
                        try { localStorage.removeItem('_x_dob'); } catch(e) {}
                        return;
                    }
                    this.dob_year = parts[0];
                    this.dob_month = parts[1].padStart(2, '0');
                    this.dob_day = parts[2].padStart(2, '0');
                }
            }
        },
        updateDob() {
            if (this.dob_day && this.dob_month && this.dob_year) {
                const y = parseInt(this.dob_year, 10);
                const m = parseInt(this.dob_month, 10);
                const maxDays = new Date(y, m, 0).getDate();
                let d = parseInt(this.dob_day, 10);
                if (d > maxDays) {
                    d = maxDays;
                    this.dob_day = String(d).padStart(2, '0');
                }
                this.dob = `${y}-${String(m).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
            } else {
                this.dob = '';
            }
        },
        formatDobDisplay(val) {
            if (!val || typeof val !== 'string' || !val.includes('-')) return '';
            const parts = val.split('-');
            if (parts.length !== 3) return '';
            const months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            const day = parseInt(parts[2], 10);
            const month = months[parseInt(parts[1], 10)] || '';
            const year = parseInt(parts[0], 10);
            const currentYear = {{ now()->year }};
            const age = currentYear - year;
            return `${day} ${month} ${year} (${age} tahun)`;
        },
        hasPhysicalYes() {
            const pv = this.special_protection?.physical_violence || {};
            return Object.values(pv).some(v => v === 'Ya');
        },
        hasPsychYes() {
            const psv = this.special_protection?.psychological_violence || {};
            return Object.values(psv).some(v => v === 'Ya');
        }
    }"
    x-init="
        initDob();
        $watch('dob', val => {
            if (!val) {
                dob_day = '';
                dob_month = '';
                dob_year = '';
            } else if (typeof val === 'string' && val.includes('-')) {
                const p = val.split('-');
                if (p.length === 3) {
                    dob_year = p[0];
                    dob_month = p[1].padStart(2, '0');
                    dob_day = p[2].padStart(2, '0');
                }
            }
        });
    ">
            <!-- STEP 1: PROFIL RESPONDEN -->
            <div x-show="step === 1" style="{{ $step === 1 ? '' : 'display: none;' }}">
                <div class="mb-6 border-b border-[#EAE5D9] pb-4">
                    <div class="text-xs font-mono text-[#1E715B] font-bold tracking-[0.2em] uppercase mb-1 sm:mb-2">Langkah 1 dari {{ $maxSteps }}</div>
                    <div class="text-xs sm:text-sm font-semibold tracking-wide text-gray-500 font-sans mb-1">Sistem Jaring Aspirasi Anak Blitar (SI JARIK)</div>
                    <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold font-serif text-[#1C1917]">Profil Responden</h2>
                    <p class="text-gray-500 mt-2 sm:mt-3 text-xs sm:text-sm font-medium leading-relaxed">Sistem akan membatasi pengisian hanya satu kali per data. Ditujukan untuk anak usia 10-18 tahun.</p>
                </div>

                @if($this->stepHasErrors(1))
                <div class="step-error-banner mb-6 p-4 bg-rose-50 border-2 border-rose-300 rounded-sm text-rose-900 animate-in fade-in flex items-start gap-3 shadow-xs">
                    <x-lucide-alert-triangle class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" />
                    <div>
                        <h4 class="font-bold text-sm text-rose-900">Perhatian: Formulir Belum Lengkap</h4>
                        <p class="text-xs text-rose-700 mt-0.5 leading-relaxed font-medium">
                            Lengkapi isian bertanda merah di bawah ini sebelum berpindah ke halaman selanjutnya.
                        </p>
                    </div>
                </div>
                @endif

                <div class="space-y-6 sm:space-y-8 bg-white p-4 sm:p-6 md:p-10 border border-[#EAE5D9] shadow-sm rounded-sm">
                    <!-- Nama & TTL -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-sm font-bold text-gray-800 mb-2">1. Nama Lengkap</label>
                            <input type="text" 
                                wire:model.live.debounce.300ms="name"
                                oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')"
                                placeholder="Contoh: Muhammad Rizki"
                                class="w-full min-w-0 max-w-full px-3.5 sm:px-4 py-2.5 sm:py-3 bg-[#FDFCF8] border rounded-sm focus:outline-none focus:ring-1 transition-all @error('name') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-[#EAE5D9] focus:border-[#1E715B] focus:ring-[#1E715B] @enderror">
                            @error('name') 
                                <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> 
                            @else
                                <p class="text-[10px] mt-2 text-gray-500 font-mono leading-tight">
                                    *Wajib mengisi dengan nama lengkap, tidak boleh nama panggilan atau nama depan saja.
                                </p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-800 mb-2">2. Tanggal Lahir</label>
                            
                            {{-- Dropdown Tanggal, Bulan, Tahun (Anti-Bug iOS Safari/Chrome WebKit) --}}
                            <div class="grid grid-cols-12 gap-1.5 sm:gap-2">
                                {{-- 1. Hari (1 - 31) --}}
                                <div class="col-span-3 sm:col-span-3">
                                    <select x-model="dob_day" 
                                            @change="updateDob()" 
                                            class="w-full min-w-0 max-w-full px-1.5 sm:px-3 py-2.5 sm:py-3 bg-[#FDFCF8] border rounded-sm focus:outline-none focus:ring-1 transition-all text-xs sm:text-sm text-gray-800 cursor-pointer @error('dob') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-[#EAE5D9] focus:border-[#1E715B] focus:ring-[#1E715B] @enderror">
                                        <option value="">Hari</option>
                                        @for($d = 1; $d <= 31; $d++)
                                            <option value="{{ sprintf('%02d', $d) }}">{{ $d }}</option>
                                        @endfor
                                    </select>
                                </div>

                                {{-- 2. Bulan (Januari - Desember) --}}
                                <div class="col-span-5 sm:col-span-5">
                                    <select x-model="dob_month" 
                                            @change="updateDob()" 
                                            class="w-full min-w-0 max-w-full px-1.5 sm:px-3 py-2.5 sm:py-3 bg-[#FDFCF8] border rounded-sm focus:outline-none focus:ring-1 transition-all text-xs sm:text-sm text-gray-800 cursor-pointer @error('dob') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-[#EAE5D9] focus:border-[#1E715B] focus:ring-[#1E715B] @enderror">
                                        <option value="">Bulan</option>
                                        @php
                                            $monthsList = [
                                                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                                                '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                                                '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                                                '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                                            ];
                                        @endphp
                                        @foreach($monthsList as $mCode => $mName)
                                            <option value="{{ $mCode }}">{{ $mName }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- 3. Tahun (Hanya 2007 s/d 2016 -> Rentang Usia 10 - 18 Tahun) --}}
                                <div class="col-span-4 sm:col-span-4">
                                    <select x-model="dob_year" 
                                            @change="updateDob()" 
                                            class="w-full min-w-0 max-w-full px-1 sm:px-2.5 py-2.5 sm:py-3 bg-[#FDFCF8] border rounded-sm focus:outline-none focus:ring-1 transition-all text-xs sm:text-sm text-gray-800 cursor-pointer @error('dob') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-[#EAE5D9] focus:border-[#1E715B] focus:ring-[#1E715B] @enderror">
                                        <option value="">Tahun</option>
                                        @php
                                            $maxYear = now()->subYears(10)->year;
                                            $minYear = now()->subYears(19)->year;
                                        @endphp
                                        @for($y = $maxYear; $y >= $minYear; $y--)
                                            <option value="{{ $y }}">{{ $y }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>

                            {{-- Livewire Hidden Field to keep data synchronized --}}
                            <input type="hidden" wire:model.live="dob" :value="dob">

                            {{-- Live Badge Preview Konfirmasi Tanggal Lahir & Usia --}}
                            <div x-show="dob" x-cloak class="mt-2 text-xs text-[#1E715B] font-semibold flex items-center gap-1.5 bg-[#1E715B]/5 border border-[#1E715B]/20 px-2.5 py-1.5 rounded-sm">
                                <x-lucide-check-circle-2 class="w-3.5 h-3.5 text-[#1E715B] shrink-0" />
                                <span>Terpilih: <strong x-text="formatDobDisplay(dob)"></strong></span>
                            </div>

                            @error('dob') 
                                <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> 
                            @else
                                <p x-show="!dob" class="text-[10px] mt-2 text-gray-400 font-mono uppercase tracking-wide">
                                    Pilih rentang usia 10 - 18 thn (Kelahiran {{ now()->subYears(19)->year }} - {{ now()->subYears(10)->year }}).
                                </p>
                            @enderror
                        </div>
                    </div>

                    <!-- Jenis Kelamin & Alamat -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-6 border-t border-[#EAE5D9]/50">
                        <div>
                            <label class="block text-sm font-bold text-gray-800 mb-3">3. Jenis Kelamin</label>
                            <div class="flex gap-4">
                                <label class="flex-1 flex items-center gap-3 p-3 border border-[#EAE5D9] bg-[#FDFCF8] rounded-sm cursor-pointer hover:bg-gray-50 has-[:checked]:border-[#1E715B] has-[:checked]:bg-[#1E715B]/5 transition-all @error('gender') border-red-500 @enderror">
                                    <input type="radio" id="gender-l" wire:model.live="gender" value="L" class="w-4 h-4 text-[#1E715B]"> Laki-laki
                                </label>
                                <label class="flex-1 flex items-center gap-3 p-3 border border-[#EAE5D9] bg-[#FDFCF8] rounded-sm cursor-pointer hover:bg-gray-50 has-[:checked]:border-[#1E715B] has-[:checked]:bg-[#1E715B]/5 transition-all @error('gender') border-red-500 @enderror">
                                    <input type="radio" id="gender-p" wire:model.live="gender" value="P" class="w-4 h-4 text-[#1E715B]"> Perempuan
                                </label>
                            </div>
                            @error('gender') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-800 mb-3">4a. Kecamatan</label>
                            <select wire:model.live="district_id" class="w-full min-w-0 max-w-full px-3.5 sm:px-4 py-2.5 sm:py-3 bg-[#FDFCF8] border rounded-sm focus:outline-none focus:ring-1 transition-all @error('district_id') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-[#EAE5D9] focus:border-[#1E715B] @enderror">
                                <option value="">Pilih Kecamatan...</option>
                                @foreach($districts as $district)
                                    <option value="{{ $district->id }}">{{ $district->name }}</option>
                                @endforeach
                            </select>
                            @error('district_id') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                        </div>
                    </div>

                    @if(!empty($villages))
                    <div class="animate-in fade-in slide-in-from-top-4 duration-300">
                        <label class="block text-sm font-bold text-gray-800 mb-3">4b. Desa/Kelurahan</label>
                        <select wire:model.live="village_id" class="w-full min-w-0 max-w-full px-3.5 sm:px-4 py-2.5 sm:py-3 bg-[#FDFCF8] border rounded-sm focus:outline-none focus:ring-1 transition-all @error('village_id') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-[#EAE5D9] focus:border-[#1E715B] @enderror">
                            <option value="">Pilih Desa/Kelurahan...</option>
                            @foreach($villages as $village)
                                <option value="{{ $village->id }}">{{ $village->name }}</option>
                            @endforeach
                        </select>
                        @error('village_id') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                    </div>
                    @endif

                    <!-- Pendidikan -->
                    <div class="pt-6 border-t border-[#EAE5D9]/50">
                        <label class="block text-sm font-bold text-gray-800 mb-3">5. Status pendidikan Ananda:</label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            @foreach(['Bersekolah', 'Belum pernah bersekolah', 'Putus sekolah'] as $status)
                                <label class="flex items-center gap-3 p-4 border border-[#EAE5D9] bg-[#FDFCF8] rounded-sm cursor-pointer hover:bg-gray-50 has-[:checked]:border-[#1E715B] has-[:checked]:bg-[#1E715B]/5 transition-all @error('profile.education_status') border-red-500 @enderror">
                                    <input type="radio" id="status-{{ \Illuminate\Support\Str::slug($status) }}" wire:model.live="profile.education_status" value="{{ $status }}" class="w-4 h-4 text-[#1E715B]"
                                        @click="profile.education_status = '{{ $status }}'; scrollToRevealed('block-' + ('{{ $status }}' === 'Bersekolah' ? 'bersekolah' : ('{{ $status }}' === 'Putus sekolah' ? 'putus-sekolah' : 'belum-sekolah')))"> <span class="font-medium">{{ $status }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('profile.education_status') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                    </div>

                    <!-- BERSEKOLAH -->
                    <div x-show="profile?.education_status === 'Bersekolah'" id="block-bersekolah" wire:key="block-bersekolah" class="p-3.5 sm:p-5 md:p-6 bg-[#FCF8F3] border @error('profile.education_type') border-red-500 @else border-[#E8D9C8] @enderror rounded-sm animate-in fade-in zoom-in-95 space-y-6">
                            <div>
                                <label class="block text-sm font-bold text-[#8C6D46] mb-4">a. Jenis pendidikan yang sedang diikuti:</label>
                                <div class="flex gap-4">
                                    <label class="flex items-center gap-3"><input type="radio" id="type-formal" wire:model.live="profile.education_type" value="Formal" class="w-4 h-4 text-[#1E715B]" @click="profile.education_type = 'Formal'; scrollToRevealed('block-formal')"> <span class="font-medium text-gray-800">Formal</span></label>
                                    <label class="flex items-center gap-3"><input type="radio" id="type-kesetaraan" wire:model.live="profile.education_type" value="Pendidikan Kesetaraan" class="w-4 h-4 text-[#1E715B]" @click="profile.education_type = 'Pendidikan Kesetaraan'; scrollToRevealed('block-kesetaraan')"> <span class="font-medium text-gray-800">Pendidikan Kesetaraan</span></label>
                                </div>
                                @error('profile.education_type') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                            </div>
                            
                            <div x-show="profile?.education_type === 'Formal'" id="block-formal" wire:key="block-formal" class="pt-6 border-t border-[#E8D9C8]/60">
                                <label class="block text-sm font-bold text-[#8C6D46] mb-3">b. Jenjang & Nama Sekolah</label>
                                <div class="flex flex-col sm:flex-row gap-4">
                                    <div class="flex-1">
                                        <select wire:model.live="profile.formal_level" class="w-full px-4 py-3 bg-white border @error('profile.formal_level') border-red-500 @else border-[#EAE5D9] @enderror rounded-sm focus:outline-none focus:border-[#1E715B]">
                                            <option value="">Pilih Jenjang...</option>
                                            <option value="SD/MI">SD/MI</option>
                                            <option value="SMP/MTs">SMP/MTs</option>
                                            <option value="SMA/SMK/MA">SMA/SMK/MA</option>
                                        </select>
                                        @error('profile.formal_level') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                                    </div>
                                    <div class="flex-1">
                                        <input type="text" wire:model.live.debounce.300ms="profile.school_name" class="w-full px-4 py-3 bg-white border border-[#EAE5D9] rounded-sm focus:outline-none focus:border-[#1E715B]" placeholder="Ketik nama sekolah (opsional)...">
                                    </div>
                                </div>
                            </div>

                            <div x-show="profile?.education_type === 'Pendidikan Kesetaraan'" id="block-kesetaraan" wire:key="block-kesetaraan" class="pt-6 border-t border-[#E8D9C8]/60">
                                <label class="block text-sm font-bold text-[#8C6D46] mb-3">c. Program Kesetaraan</label>
                                <div class="flex flex-wrap gap-6">
                                    @foreach(['Paket A', 'Paket B', 'Paket C'] as $paket)
                                    <label class="flex items-center gap-3">
                                        <input type="radio" id="paket-{{ \Illuminate\Support\Str::slug($paket) }}" wire:model.live="profile.equality_program" value="{{ $paket }}" class="w-4 h-4 text-[#1E715B]"> <span class="font-medium text-gray-800">{{ $paket }}</span>
                                    </label>
                                    @endforeach
                                </div>
                                @error('profile.equality_program') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                            </div>
                        </div>

                    <!-- BELUM PERNAH BERSEKOLAH -->
                    <div x-show="profile?.education_status === 'Belum pernah bersekolah'" id="block-belum-sekolah" wire:key="block-belum-sekolah" class="p-3.5 sm:p-5 md:p-6 bg-rose-50 border @error('profile.reason_never_school') border-red-500 @else border-rose-100 @enderror rounded-sm animate-in fade-in zoom-in-95 space-y-4">
                            <label class="block text-sm font-bold text-rose-800 mb-5">Mengapa Ananda belum pernah bersekolah? (Pilih satu yang paling sesuai)</label>
                            @php
                                $reasons = [
                                    'Orang tua/wali belum mendaftarkan saya ke sekolah.',
                                    'Saya tidak memiliki biaya untuk bersekolah.',
                                    'Sekolah terlalu jauh atau sulit dijangkau.',
                                    'Saya harus membantu orang tua bekerja atau mengurus keluarga.',
                                    'Kondisi kesehatan atau disabilitas membuat saya belum bisa bersekolah.',
                                    'Saya belum memiliki dokumen yang diperlukan (misalnya akta kelahiran, kartu identitas, atau kartu keluarga).',
                                    'Saya tidak diizinkan bersekolah.'
                                ];
                            @endphp
                            <div class="space-y-3">
                                @foreach($reasons as $reason)
                                    <label class="flex items-start gap-4 cursor-pointer hover:bg-white/50 p-3 rounded-sm transition-colors border border-transparent has-[:checked]:border-rose-200 has-[:checked]:bg-white">
                                        <input type="radio" id="reason-{{ \Illuminate\Support\Str::slug($reason) }}" wire:model.live="profile.reason_never_school" value="{{ $reason }}" class="mt-1 w-4 h-4 text-rose-600 focus:ring-rose-500"> 
                                        <span class="text-gray-800 text-sm leading-relaxed font-medium">{{ $reason }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('profile.reason_never_school') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                        </div>

                    <!-- PUTUS SEKOLAH -->
                    <div x-show="profile?.education_status === 'Putus sekolah'" id="block-putus-sekolah" wire:key="block-putus-sekolah" class="p-3.5 sm:p-5 md:p-6 bg-rose-50 border border-rose-100 rounded-sm animate-in fade-in zoom-in-95 space-y-6 shadow-sm">
                            <div>
                                <label class="block text-sm font-bold text-rose-800 mb-4">a. Jenjang terakhir yang pernah ditempuh:</label>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                    @foreach(['PAUD/ TK', 'SD/MI', 'SMP/MTs', 'SMA/SMK/MA', 'Paket A', 'Paket B', 'Paket C'] as $lvl)
                                    <label class="flex items-center gap-3 p-3 bg-white border border-rose-200 rounded-sm cursor-pointer hover:bg-rose-100 has-[:checked]:border-rose-500 has-[:checked]:bg-rose-100 transition-colors @error('profile.last_level') border-red-500 @enderror">
                                        <input type="radio" id="lvl-{{ \Illuminate\Support\Str::slug($lvl) }}" wire:model.live="profile.last_level" value="{{ $lvl }}" class="w-4 h-4 text-rose-600 focus:ring-rose-500" @click="profile.last_level = '{{ $lvl }}'; profile.last_class = ''; $wire.set('profile.last_class', ''); scrollToRevealed('block-last-class')">
                                        <span class="text-sm font-semibold text-gray-800">{{ $lvl }}</span>
                                    </label>
                                    @endforeach
                                </div>
                                @error('profile.last_level') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                            </div>
                            
                            @php
                                $kelasMap = [
                                    'SD/MI' => ['Kelas 1', 'Kelas 2', 'Kelas 3', 'Kelas 4', 'Kelas 5', 'Kelas 6'],
                                    'SMP/MTs' => ['Kelas 7', 'Kelas 8', 'Kelas 9'],
                                    'SMA/SMK/MA' => ['Kelas 10', 'Kelas 11', 'Kelas 12'],
                                    'Paket A' => ['Kelas 5', 'Kelas 6'],
                                    'Paket B' => ['Kelas 7', 'Kelas 8', 'Kelas 9'],
                                    'Paket C' => ['Kelas 10', 'Kelas 11', 'Kelas 12']
                                ];
                            @endphp

                            <div x-show="profile?.last_level" id="block-last-class" class="pt-6 border-t border-rose-200/60 animate-in fade-in duration-300">
                                <label class="block text-sm font-bold text-rose-800 mb-3">b. Kelas terakhir yang pernah ditempuh (sesuai jenjang):</label>
                                
                                @foreach($kelasMap as $lvl => $classes)
                                    <div x-show="profile?.last_level === '{{ $lvl }}'" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-2.5">
                                        @foreach($classes as $kls)
                                            <label class="flex items-center justify-center p-3 bg-white border border-rose-200 rounded-sm cursor-pointer hover:bg-rose-100 has-[:checked]:border-rose-600 has-[:checked]:bg-rose-100 has-[:checked]:font-bold transition-all text-center">
                                                <input type="radio" 
                                                       wire:model.live="profile.last_class" 
                                                       name="last_class_{{ \Illuminate\Support\Str::slug($lvl) }}"
                                                       value="{{ $kls }}" 
                                                       @click="profile.last_class = '{{ $kls }}'"
                                                       class="sr-only">
                                                <span class="text-xs sm:text-sm text-gray-800">{{ $kls }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                @endforeach

                                <div x-show="profile?.last_level === 'PAUD/ TK'" class="p-3 bg-white border border-rose-200 rounded-sm text-xs text-gray-700">
                                    <label class="flex items-center gap-2.5 cursor-pointer font-bold">
                                        <input type="radio" 
                                               wire:model.live="profile.last_class" 
                                               name="last_class_paud_tk"
                                               value="PAUD/ TK" 
                                               @click="profile.last_class = 'PAUD/ TK'" 
                                               class="w-4 h-4 text-rose-600 focus:ring-rose-500">
                                        <span>Tingkat PAUD/TK (Belum menempuh jenjang SD)</span>
                                    </label>
                                </div>

                                @error('profile.last_class') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                            </div>

                            <div class="pt-6 border-t border-rose-200/60">
                                <label class="block text-sm font-bold text-rose-800 mb-4">c. Mengapa Ananda berhenti sekolah? (Pilih satu jawaban)</label>
                                @php
                                    $dropoutReasons = [
                                        'Saya harus membantu orang tua bekerja atau mengurus keluarga.',
                                        'Orang tua/wali tidak mengizinkan saya melanjutkan sekolah.',
                                        'Biaya sekolah atau biaya pendukung sekolah terlalu berat bagi keluarga saya.',
                                        'Saya lebih memilih bekerja atau mencari penghasilan.',
                                        'Saya menikah atau harus mengurus keluarga.',
                                        'Saya sedang hamil atau memiliki anak.',
                                        'Saya sering sakit atau memiliki kondisi disabilitas sehingga tidak bisa melanjutkan sekolah.',
                                        'Sekolah terlalu jauh atau sulit dijangkau.',
                                        'Saya merasa tidak nyaman atau tidak aman di sekolah (misalnya karena dibully atau mengalami kekerasan).',
                                        'Saya kesulitan mengikuti pelajaran sehingga memilih berhenti sekolah.',
                                        'Saya tidak ingin melanjutkan sekolah.',
                                        'Saya tidak memiliki dokumen yang diperlukan untuk sekolah (misalnya akta kelahiran atau Kartu Keluarga).',
                                        'Sekolah saya tutup, pindah, atau ada alasan lain yang membuat saya tidak bisa melanjutkan sekolah.'
                                    ];
                                @endphp
                                <div class="space-y-3 @error('profile.reason_dropout') p-2 border border-red-500 rounded-sm @enderror">
                                    @foreach($dropoutReasons as $dr)
                                        <label class="flex items-start gap-4 cursor-pointer hover:bg-white/50 p-3 rounded-sm transition-colors border border-transparent has-[:checked]:border-rose-200 has-[:checked]:bg-white">
                                            <input type="radio" id="dr-{{ \Illuminate\Support\Str::slug($dr) }}" wire:model.live="profile.reason_dropout" value="{{ $dr }}" class="mt-1 w-4 h-4 text-rose-600 focus:ring-rose-500"> 
                                            <span class="text-gray-800 text-sm leading-relaxed font-medium">{{ $dr }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('profile.reason_dropout') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                            </div>
                        </div>
                </div>
            </div>

            <!-- STEP 2: KLASTER I -->
            <div x-show="step === 2" style="{{ $step === 2 ? '' : 'display: none;' }}">
                @include('livewire.questionnaire.step-2-civil-rights')
            </div>

            <!-- STEP 3: KLASTER II -->
            <div x-show="step === 3" style="{{ $step === 3 ? '' : 'display: none;' }}">
                @include('livewire.questionnaire.step-3-family-environment')
            </div>

            <!-- STEP 4: KLASTER III -->
            <div x-show="step === 4" style="{{ $step === 4 ? '' : 'display: none;' }}">
                @include('livewire.questionnaire.step-4-health-welfare')
            </div>

            <!-- STEP 5: KLASTER IV & V -->
            <div x-show="step === 5" style="{{ $step === 5 ? '' : 'display: none;' }}">
                @include('livewire.questionnaire.step-5-protection')
            </div>

            <!-- Navigation Buttons -->
            <div class="mt-4 sm:mt-5 pt-4 border-t border-[#EAE5D9]">
                <div class="flex items-center justify-between gap-2 sm:gap-4">
                    <!-- Left group: Kembali & Kosongkan -->
                    <div class="flex items-center gap-2 sm:gap-3">
                        @if($step > 1)
                            <button type="button" wire:click="prevStep" wire:loading.attr="disabled" wire:target="prevStep" 
                                class="group px-3.5 sm:px-5 py-2 sm:py-2.5 border-2 border-[#1C1917] bg-white text-[#1C1917] font-bold text-xs sm:text-sm rounded-sm shadow-[2px_2px_0px_0px_#1C1917] sm:shadow-[3px_3px_0px_0px_#1C1917] hover:bg-[#FDFCF8] hover:shadow-[3px_3px_0px_0px_#1C1917] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all duration-150 flex items-center gap-1.5 cursor-pointer disabled:opacity-80 disabled:cursor-wait">
                                <span wire:loading.remove wire:target="prevStep" class="flex items-center gap-1.5">
                                    <x-lucide-arrow-left class="w-3.5 h-3.5 sm:w-4 sm:h-4 group-hover:-translate-x-0.5 transition-transform" />
                                    <span>Kembali</span>
                                </span>
                                <span wire:loading.flex wire:target="prevStep" class="items-center gap-1.5">
                                    <x-lucide-loader-2 class="w-3.5 h-3.5 animate-spin text-[#1C1917]" />
                                    <span>Memproses...</span>
                                </span>
                            </button>
                        @endif

                        <button type="button" onclick="confirmResetFormModal()" 
                            class="group px-3 sm:px-4 py-2 sm:py-2.5 border-2 border-[#1C1917] bg-[#FFF1F2] text-rose-700 font-bold text-xs sm:text-sm rounded-sm shadow-[2px_2px_0px_0px_#1C1917] sm:shadow-[3px_3px_0px_0px_#1C1917] hover:bg-rose-100 active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all duration-150 flex items-center gap-1.5 cursor-pointer"
                            title="Kosongkan formulir">
                            <x-lucide-rotate-ccw class="w-3.5 h-3.5 text-rose-600 group-hover:-rotate-90 transition-transform duration-200" />
                            <span class="hidden sm:inline">Kosongkan Formulir</span>
                            <span class="sm:hidden">Kosongkan</span>
                        </button>
                    </div>

                    <!-- Right group: Lanjut / Kirim -->
                    <div>
                        @if($step < 5)
                            <button type="button" wire:click="nextStep" wire:loading.attr="disabled" wire:target="nextStep" 
                                class="group relative px-5 sm:px-7 py-2 sm:py-2.5 justify-center bg-[#1E715B] text-white font-bold text-xs sm:text-sm border-2 border-[#1C1917] rounded-sm shadow-[2px_2px_0px_0px_#1C1917] sm:shadow-[3px_3px_0px_0px_#1C1917] hover:bg-[#165b49] hover:shadow-[3px_3px_0px_0px_#1C1917] hover:-translate-x-0.5 hover:-translate-y-0.5 active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all duration-150 flex items-center gap-1.5 sm:gap-2 cursor-pointer disabled:opacity-80 disabled:cursor-wait">
                                <span wire:loading.remove wire:target="nextStep" class="flex items-center gap-1.5 sm:gap-2">
                                    <span>Lanjut</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="group-hover:translate-x-1 transition-transform"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                </span>
                                <span wire:loading.flex wire:target="nextStep" class="items-center gap-1.5">
                                    <x-lucide-loader-2 class="w-3.5 h-3.5 animate-spin" />
                                    <span>Memproses...</span>
                                </span>
                            </button>
                        @else
                            <button type="button" wire:click="requestFinalSubmit" wire:loading.attr="disabled" wire:target="requestFinalSubmit, submit"
                                class="group relative px-5 sm:px-7 py-2 sm:py-2.5 justify-center bg-[#1C1917] text-white font-bold text-xs sm:text-sm border-2 border-[#1C1917] rounded-sm shadow-[2px_2px_0px_0px_#1E715B] sm:shadow-[3px_3px_0px_0px_#1E715B] hover:bg-black hover:shadow-[3px_3px_0px_0px_#1E715B] hover:-translate-x-0.5 hover:-translate-y-0.5 active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all duration-150 flex items-center gap-1.5 sm:gap-2 cursor-pointer disabled:opacity-80 disabled:cursor-wait">
                                <span wire:loading.remove wire:target="requestFinalSubmit, submit" class="flex items-center gap-1.5 sm:gap-2">
                                    <span>Kirim Kuesioner</span>
                                    <x-lucide-send class="w-3.5 h-3.5 text-emerald-400 group-hover:translate-x-0.5 transition-transform" />
                                </span>
                                <span wire:loading.flex wire:target="requestFinalSubmit, submit" class="items-center gap-1.5">
                                    <x-lucide-loader-2 class="w-3.5 h-3.5 animate-spin text-emerald-400" />
                                    <span>Memeriksa...</span>
                                </span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>

@php
    $stepTitles = [
        1 => 'Profil',
        2 => 'Hak Sipil',
        3 => 'Keluarga',
        4 => 'Kesehatan',
        5 => 'Perlindungan'
    ];
@endphp

            <!-- STEP PAGINATION / KOTAK NAVIGASI LANGKAH -->
            <div class="mt-12 sm:mt-16 bg-white border-2 border-[#1C1917] shadow-[3px_3px_0px_0px_#1C1917] rounded-sm p-3 sm:p-4">
                <div class="flex items-center justify-between gap-1.5 sm:gap-2">
                    @for($i = 1; $i <= $maxSteps; $i++)
                        @php
                            $isCompleted = $this->isStepCompleted($i);
                        @endphp
                        <!-- Kotak Langkah Ke-{{ $i }} -->
                        <div class="flex-1 flex items-center">
                            <button type="button" 
                                wire:click="goToStep({{ $i }})"
                                class="group relative flex items-center justify-center gap-1 sm:gap-2 w-full py-2 px-1 sm:px-2.5 rounded-sm border-2 transition-all duration-150 cursor-pointer
                                    @if($step === $i)
                                        bg-[#1E715B] text-white border-[#1C1917] shadow-[2px_2px_0px_0px_#1C1917] font-black
                                    @elseif($isCompleted)
                                        bg-emerald-50 text-[#1E715B] border-[#1C1917] hover:bg-emerald-100 hover:shadow-[2px_2px_0px_0px_#1C1917] hover:-translate-y-0.5 active:translate-x-[1px] active:translate-y-[1px] active:shadow-none font-bold
                                    @else
                                        bg-gray-50 text-gray-400 border-gray-200 hover:border-gray-300 font-medium opacity-60 cursor-pointer
                                    @endif"
                                title="@if($isCompleted) Langkah {{ $i }} Selesai & Terisi @elseif($step === $i) Halaman Saat Ini @else Selesaikan Langkah {{ $i }} Terlebih Dahulu @endif"
                            >
                                <!-- Badge Nomor Langkah (Tanpa Icon Centang, Warna Hijau vs Abu-abu) -->
                                <span class="w-5 h-5 sm:w-6 sm:h-6 flex items-center justify-center rounded-sm text-xs sm:text-sm font-mono font-black shrink-0
                                    @if($step === $i)
                                        bg-white text-[#1E715B] shadow-xs
                                    @elseif($isCompleted)
                                        bg-[#1E715B] text-white
                                    @else
                                        bg-gray-200 text-gray-500
                                    @endif">
                                    {{ $i }}
                                </span>

                                <!-- Label Judul Langkah (Tampil di Layar Menengah ke Atas) -->
                                <span class="hidden md:inline text-xs font-serif tracking-tight truncate">
                                    {{ $stepTitles[$i] ?? 'Langkah ' . $i }}
                                </span>
                            </button>

                            <!-- Garis Penghubung antar-kotak -->
                            @if($i < $maxSteps)
                                <div class="hidden sm:block w-2 lg:w-4 h-[2px] mx-1 shrink-0
                                    @if($isCompleted) bg-[#1E715B] @else bg-[#EAE5D9] @endif">
                                </div>
                            @endif
                        </div>
                    @endfor
                </div>

                <!-- Status Bar Halaman Aktif -->
                <div class="mt-2.5 pt-2.5 border-t border-[#EAE5D9]/70 flex items-center justify-between text-[11px] text-gray-500 font-mono">
                    <span class="flex items-center gap-1.5 truncate">
                        <span class="inline-block w-2 h-2 rounded-full bg-[#1E715B] shrink-0 animate-pulse"></span>
                        <span class="font-bold text-[#1C1917]">Halaman Aktif:</span>
                        <span class="text-[#1E715B] font-bold">Langkah {{ $step }} &mdash; {{ $stepTitles[$step] ?? 'Langkah ' . $step }}</span>
                    </span>
                    <span class="hidden sm:inline text-gray-400 italic text-[10px]">
                        *Klik nomor kotak untuk melompat langsung antar halaman
                    </span>
                </div>
            </div>

        </form>
        @else
        <div class="bg-white p-10 md:p-16 border-2 border-gray-200 shadow-sm rounded-xl text-center flex flex-col items-center justify-center min-h-[40vh]">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="text-gray-400"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            </div>
            <h2 class="text-3xl md:text-4xl font-black font-serif text-[#1C1917] mb-4">Kuesioner Telah Ditutup</h2>
            <p class="text-gray-500 max-w-lg leading-relaxed text-lg">
                Mohon maaf, periode pengisian jaring aspirasi anak saat ini telah berakhir. Terima kasih atas partisipasi dan antusiasme Anda.
            </p>
            <a href="/" class="group mt-8 px-8 py-3.5 bg-[#1E715B] text-white font-bold text-base border-2 border-[#1C1917] rounded-sm shadow-[4px_4px_0px_0px_#1C1917] hover:bg-[#165b49] hover:shadow-[5px_5px_0px_0px_#1C1917] hover:-translate-y-0.5 active:translate-x-[2px] active:translate-y-[2px] active:shadow-none transition-all duration-150 flex items-center gap-2">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="group-hover:-translate-x-1 transition-transform duration-200"><path d="m15 18-6-6 6-6"/></svg>
                Kembali ke Beranda
            </a>
        </div>
        @endif
    </main>
    <x-public-footer />

    <script>
        function scrollToRevealed(elementId) {
            setTimeout(() => {
                const el = document.getElementById(elementId);
                if (el) {
                    const nav = document.querySelector('nav');
                    const navHeight = nav ? nav.offsetHeight : 70;
                    const rect = el.getBoundingClientRect();
                    // Scroll smoothly jika posisi elemen berada di bawah viewport atau terlalu dekat ke navbar
                    if (rect.bottom > window.innerHeight || rect.top < navHeight + 20) {
                        const currentScroll = window.pageYOffset || document.documentElement.scrollTop;
                        const targetY = currentScroll + rect.top - navHeight - 20;
                        window.scrollTo({
                            top: Math.max(0, targetY),
                            behavior: 'smooth'
                        });
                    }
                }
            }, 70);
        }
        window.scrollToRevealed = scrollToRevealed;

        function confirmResetFormModal() {
            const livewireEl = document.querySelector('[wire\\:id]');
            const lw = livewireEl && window.Livewire ? Livewire.find(livewireEl.getAttribute('wire:id')) : null;
            const currentStep = lw ? lw.get('step') : 1;

            const stepNames = {
                1: 'Profil Responden',
                2: 'I. Hak Sipil dan Kebebasan',
                3: 'II. Lingkungan Keluarga dan Pengasuhan Alternatif',
                4: 'III. Kesehatan dan Kesejahteraan Dasar',
                5: 'IV. Pendidikan & V. Perlindungan Khusus'
            };
            const currentStepName = stepNames[currentStep] || `Langkah ${currentStep}`;

            Swal.fire({
                title: `<div class="font-serif font-black text-2xl text-[#1C1917] tracking-tight">Kosongkan Formulir</div>`,
                html: `
                    <div class="text-sm text-gray-600 leading-relaxed mt-2 text-left">
                        <p class="mb-3 text-xs text-gray-500 font-medium">Pilih opsi data yang ingin Anda kosongkan:</p>
                        
                        <div class="space-y-3">
                            <label class="flex items-start gap-3 p-3.5 border-2 border-[#1C1917] bg-white rounded-sm cursor-pointer hover:bg-rose-50/40 has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50/30 transition-all">
                                <input type="radio" name="reset_scope" value="step" checked class="mt-1 w-4 h-4 text-rose-600 focus:ring-rose-500 cursor-pointer">
                                <div>
                                    <div class="font-bold text-sm text-[#1C1917]">Hanya Halaman Ini (Langkah ${currentStep})</div>
                                    <div class="text-xs text-gray-500 mt-0.5 leading-normal">Hanya menghapus isian di <strong>${currentStepName}</strong>. Data langkah lain tetap aman tersimpan.</div>
                                </div>
                            </label>

                            <label class="flex items-start gap-3 p-3.5 border-2 border-gray-200 bg-white rounded-sm cursor-pointer hover:bg-rose-50/40 has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50/30 transition-all">
                                <input type="radio" name="reset_scope" value="all" class="mt-1 w-4 h-4 text-rose-600 focus:ring-rose-500 cursor-pointer">
                                <div>
                                    <div class="font-bold text-sm text-rose-700">Seluruh Formulir (Semua Langkah)</div>
                                    <div class="text-xs text-gray-500 mt-0.5 leading-normal">Menghapus seluruh jawaban dari Langkah 1 s/d 5 dan kembali ke awal.</div>
                                </div>
                            </label>
                        </div>
                    </div>
                `,
                icon: 'warning',
                iconColor: '#E11D48',
                showCancelButton: true,
                confirmButtonText: 'Lanjutkan Kosongkan',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true,
                buttonsStyling: false,
                customClass: {
                    popup: 'bg-[#FDFCF8] border-2 border-[#1C1917] shadow-[6px_6px_0px_0px_#1C1917] rounded-sm p-6 sm:p-8 max-w-md',
                    confirmButton: 'px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-sm rounded-sm border-2 border-[#1C1917] shadow-[3px_3px_0px_0px_#1C1917] hover:shadow-[1px_1px_0px_0px_#1C1917] hover:translate-x-[2px] hover:translate-y-[2px] active:shadow-none transition-all cursor-pointer ml-3',
                    cancelButton: 'px-5 py-2.5 bg-white hover:bg-gray-100 text-gray-800 font-bold text-sm rounded-sm border-2 border-[#1C1917] shadow-[3px_3px_0px_0px_#1C1917] hover:shadow-[1px_1px_0px_0px_#1C1917] hover:translate-x-[2px] hover:translate-y-[2px] active:shadow-none transition-all cursor-pointer'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const selectedScope = document.querySelector('input[name="reset_scope"]:checked')?.value || 'step';
                    const formEl = document.querySelector('form');
                    const d = formEl && formEl._x_dataStack ? formEl._x_dataStack[0] : null;

                    if (selectedScope === 'step') {
                        // 1. Bersihkan localStorage & memori Alpine HANYA untuk langkah saat ini
                        if (currentStep === 1) {
                            ['name', 'dob', 'gender', 'district_id', 'village_id', 'profile'].forEach(k => localStorage.removeItem('_x_' + k));
                            if (d) {
                                d.name = '';
                                d.dob = '';
                                d.gender = '';
                                d.district_id = '';
                                d.village_id = '';
                                d.profile = { education_status: '' };
                            }
                        } else if (currentStep === 2) {
                            localStorage.removeItem('_x_civil_rights');
                            if (d) d.civil_rights = { has_akta: '' };
                        } else if (currentStep === 3) {
                            localStorage.removeItem('_x_family_environment');
                            if (d) d.family_environment = {};
                        } else if (currentStep === 4) {
                            localStorage.removeItem('_x_health_and_welfare');
                            if (d) d.health_and_welfare = {};
                        } else if (currentStep === 5) {
                            localStorage.removeItem('_x_special_protection');
                            if (d) d.special_protection = {};
                        }

                        // 2. Jalankan Livewire resetCurrentStep untuk langkah ini
                        if (lw) {
                            lw.call('resetCurrentStep');
                        }

                        // 3. Tampilkan toast sukses
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: `Langkah ${currentStep} berhasil dikosongkan`,
                            showConfirmButton: false,
                            timer: 2500,
                            timerProgressBar: true,
                            iconColor: '#1E715B',
                            customClass: {
                                popup: 'bg-white border-2 border-[#1C1917] shadow-[4px_4px_0px_0px_#1C1917] rounded-sm text-sm font-bold text-[#1C1917]'
                            }
                        });
                    } else {
                        // Bersihkan seluruh data isian, tetapi pertahankan pengguna tetap di halaman saat ini
                        ['name', 'dob', 'gender', 'district_id', 'village_id', 'profile', 'civil_rights', 'family_environment', 'health_and_welfare', 'special_protection'].forEach(k => {
                            localStorage.removeItem('_x_' + k);
                        });

                        if (d) {
                            d.name = '';
                            d.dob = '';
                            d.gender = '';
                            d.district_id = '';
                            d.village_id = '';
                            d.profile = { education_status: '' };
                            d.civil_rights = { has_akta: '' };
                            d.family_environment = {};
                            d.health_and_welfare = {};
                            d.special_protection = {};
                            d.step = currentStep; // Tetap di halaman saat ini
                        }

                        if (lw) {
                            lw.call('resetAllForm');
                        }

                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'Seluruh formulir berhasil dikosongkan',
                            showConfirmButton: false,
                            timer: 2500,
                            timerProgressBar: true,
                            iconColor: '#1E715B',
                            customClass: {
                                popup: 'bg-white border-2 border-[#1C1917] shadow-[4px_4px_0px_0px_#1C1917] rounded-sm text-sm font-bold text-[#1C1917]'
                            }
                        });
                    }
                }
            });
        }

        function confirmLeavePage(event) {
            // Cek apakah ada data yang sudah diisi
            const formEl = document.querySelector('form');
            const d = formEl && formEl._x_dataStack ? formEl._x_dataStack[0] : null;

            let hasData = false;
            if (d) {
                if (d.name || d.dob || d.gender || d.district_id || (d.profile && d.profile.education_status)) {
                    hasData = true;
                }
            }
            if (!hasData) {
                if (localStorage.getItem('_x_name') || localStorage.getItem('_x_profile') || localStorage.getItem('_x_dob')) {
                    hasData = true;
                }
            }

            if (hasData) {
                event.preventDefault();
                Swal.fire({
                    title: '<div class="font-serif font-black text-2xl text-[#1C1917] tracking-tight">Tinggalkan Halaman?</div>',
                    html: `
                        <div class="text-sm text-gray-600 leading-relaxed mt-2 text-left space-y-3">
                            <p>Anda telah melakukan pengisian data pada formulir kuesioner ini.</p>
                            <div class="p-3.5 bg-amber-50 border-2 border-amber-200 rounded-sm text-amber-900 text-xs font-mono flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                <span>Data yang belum dikirimkan akan tetap tersimpan sebagai draf di perangkat Anda. Apakah Anda yakin ingin kembali ke beranda?</span>
                            </div>
                        </div>
                    `,
                    icon: 'warning',
                    iconColor: '#E11D48',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Kembali ke Halaman',
                    cancelButtonText: 'Tetap di Sini',
                    reverseButtons: true,
                    focusCancel: true,
                    buttonsStyling: false,
                    customClass: {
                        popup: 'bg-[#FDFCF8] border-2 border-[#1C1917] shadow-[6px_6px_0px_0px_#1C1917] rounded-sm p-6 sm:p-8 max-w-md',
                        confirmButton: 'px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-sm rounded-sm border-2 border-[#1C1917] shadow-[3px_3px_0px_0px_#1C1917] hover:shadow-[1px_1px_0px_0px_#1C1917] hover:translate-x-[2px] hover:translate-y-[2px] active:shadow-none transition-all cursor-pointer ml-3',
                        cancelButton: 'px-5 py-2.5 bg-white hover:bg-gray-100 text-gray-800 font-bold text-sm rounded-sm border-2 border-[#1C1917] shadow-[3px_3px_0px_0px_#1C1917] hover:shadow-[1px_1px_0px_0px_#1C1917] hover:translate-x-[2px] hover:translate-y-[2px] active:shadow-none transition-all cursor-pointer'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '/';
                    }
                });
            }
        }

        window.addEventListener('prompt-final-confirmation', () => {
            confirmFinalSubmit();
        });
        document.addEventListener('livewire:initialized', () => {
            if (window.Livewire) {
                Livewire.on('prompt-final-confirmation', () => {
                    confirmFinalSubmit();
                });
            }
        });

        function confirmFinalSubmit() {

            Swal.fire({
                title: '<div class="font-serif font-black text-2xl text-[#1C1917] tracking-tight">Kirim Kuesioner?</div>',
                html: `
                    <div class="text-sm text-gray-600 leading-relaxed mt-2 text-left space-y-3">
                        <p>Apakah seluruh data dan jawaban yang Anda masukkan <strong>sudah sesuai</strong>?</p>
                        <div class="p-3.5 bg-rose-50 border-2 border-rose-200 rounded-sm text-rose-900 text-xs font-mono flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <div>
                                <strong class="block text-rose-900 font-bold mb-0.5">PERHATIAN PENTING:</strong>
                                Pengisian kuesioner ini <strong>hanya dapat dilakukan 1 kali</strong> per orang. Data yang sudah dikirimkan tidak dapat diubah kembali.
                            </div>
                        </div>
                    </div>
                `,
                icon: 'warning',
                iconColor: '#E11D48',
                showCancelButton: true,
                confirmButtonText: 'Ya, Kirim Sekarang',
                cancelButtonText: 'Periksa Kembali',
                reverseButtons: true,
                focusCancel: true,
                buttonsStyling: false,
                customClass: {
                    popup: 'bg-[#FDFCF8] border-2 border-[#1C1917] shadow-[6px_6px_0px_0px_#1C1917] rounded-sm p-6 sm:p-8 max-w-md',
                    confirmButton: 'px-5 py-2.5 bg-[#1E715B] hover:bg-[#165b49] text-white font-bold text-sm rounded-sm border-2 border-[#1C1917] shadow-[3px_3px_0px_0px_#1C1917] hover:shadow-[1px_1px_0px_0px_#1C1917] hover:translate-x-[2px] hover:translate-y-[2px] active:shadow-none transition-all cursor-pointer ml-3',
                    cancelButton: 'px-5 py-2.5 bg-white hover:bg-gray-100 text-gray-800 font-bold text-sm rounded-sm border-2 border-[#1C1917] shadow-[3px_3px_0px_0px_#1C1917] hover:shadow-[1px_1px_0px_0px_#1C1917] hover:translate-x-[2px] hover:translate-y-[2px] active:shadow-none transition-all cursor-pointer'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const livewireEl = document.querySelector('[wire\\:id]');
                    if (livewireEl && window.Livewire) {
                        Livewire.find(livewireEl.getAttribute('wire:id')).call('submit');
                    }
                }
            });
        }
    </script>
</div>

