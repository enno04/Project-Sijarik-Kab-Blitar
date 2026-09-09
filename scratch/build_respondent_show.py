import os

content = """<x-admin-layout title="Detail Responden & Aspirasi">
    <style>
        @media print {
            body {
                background-color: #ffffff !important;
                color: #111827 !important;
            }
            .print\\\\:hidden {
                display: none !important;
            }
            section {
                break-inside: avoid;
                box-shadow: none !important;
                border-color: #cbd5e1 !important;
                margin-bottom: 1.5rem !important;
            }
        }
    </style>

    {{-- TOP BAR: NAVIGASI KEMBALI & AKSI CETAK / HAPUS --}}
    <div class="mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 print:hidden">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <a href="{{ request()->routeIs('admin.aspirations.*') ? route('admin.aspirations.index') : route('admin.respondents.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-gray-500 hover:text-[#1E715B] transition-colors py-1 px-2 -ml-2 rounded-lg hover:bg-gray-100">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m15 18-6-6 6-6"/></svg>
                    <span>Kembali ke {{ request()->routeIs('admin.aspirations.*') ? 'Daftar Aspirasi' : 'Daftar Responden' }}</span>
                </a>
            </div>
            <h2 class="text-2xl sm:text-3xl font-black font-serif text-[#1C1917] tracking-tight">Detail Responden & Jawaban Kuesioner</h2>
            <div class="flex flex-wrap items-center gap-2 mt-1 text-xs text-gray-500 font-mono">
                <span class="px-2 py-0.5 bg-[#1E715B]/10 text-[#1E715B] font-bold rounded-md border border-[#1E715B]/20">ID #{{ $respondent->id }}</span>
                <span>&bull;</span>
                <span>Waktu Pengisian: <strong class="text-gray-700 font-sans">{{ $respondent->created_at->translatedFormat('d F Y, H:i') }} WIB</strong></span>
            </div>
        </div>

        <div class="flex items-center gap-2.5">
            <button onclick="window.print()" type="button" class="px-3.5 py-2.5 bg-white border border-[#EAE5D9] rounded-xl text-xs font-bold text-gray-700 hover:bg-gray-50 hover:border-gray-400 transition-all flex items-center gap-2 shadow-2xs cursor-pointer active:scale-95">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg>
                <span>Cetak / Simpan PDF</span>
            </button>
            <form action="{{ request()->routeIs('admin.aspirations.*') ? route('admin.aspirations.destroy', $respondent->aspiration) : route('admin.respondents.destroy', $respondent) }}" method="POST" class="inline delete-form" data-confirm="Apakah Anda yakin ingin menghapus data responden {{ $respondent->name }}? Seluruh data kuesioner dan aspirasi terkait akan dihapus permanen.">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3.5 py-2.5 bg-rose-50 border border-rose-200 rounded-xl text-xs font-bold text-rose-700 hover:bg-rose-100 transition-all flex items-center gap-2 shadow-2xs cursor-pointer active:scale-95">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                    <span>Hapus Data</span>
                </button>
            </form>
        </div>
    </div>

    @php
        $aspiration = $respondent->aspiration;
        $civilRights = $aspiration->civil_rights ?? [];
        $participation = $aspiration->child_participation ?? [];
        $familyEnv = $aspiration->family_environment ?? [];
        $earlyMarriage = $aspiration->early_marriage_prevention ?? [];
        $publicSpace = $aspiration->child_friendly_public_space ?? [];
        $health = $aspiration->health_and_welfare ?? [];
        $eduCulture = $aspiration->education_and_culture ?? [];
        $specialProt = $aspiration->special_protection ?? [];
        $age = !empty($respondent->dob) ? \\Carbon\\Carbon::parse($respondent->dob)->age : null;
        $wishText = $specialProt['wishes'] ?? $aspiration->additional_notes ?? null;
    @endphp

    {{-- INFORMASI PETUNJUK NAVIGASI --}}
    <div class="mb-2.5 flex items-center justify-between gap-3 px-1 text-xs text-gray-500 font-sans print:hidden">
        <div class="flex items-center gap-2 bg-[#FDFCF8] border border-[#EAE5D9] px-3.5 py-2 rounded-xl shadow-2xs text-xs">
            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-[#1E715B]/15 text-[#1E715B] shrink-0">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
            </span>
            <span class="text-gray-700">
                <strong class="text-[#1E715B]">Petunjuk:</strong> Klik Navigasi di bawah untuk langsung melompat ke bagian kuesioner yang diinginkan.
            </span>
        </div>
        <div class="hidden md:flex items-center gap-1.5 text-[11px] font-mono text-gray-400 bg-white border border-[#EAE5D9] px-2.5 py-1.5 rounded-xl">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span>7 Bagian Aktif</span>
        </div>
    </div>

    {{-- MODERN FLOATING QUICK JUMP NAV DOCK --}}
    <div x-data="{
        activeSection: 'profil',
        init() {
            const sections = ['profil', 'bagian-1', 'bagian-2', 'bagian-3', 'bagian-4', 'bagian-5', 'aspirasi'];
            const mainEl = document.querySelector('main');

            const updateActive = () => {
                const scrollPos = (mainEl ? mainEl.scrollTop : window.scrollY) + 160;
                for (let i = sections.length - 1; i >= 0; i--) {
                    const el = document.getElementById(sections[i]);
                    if (el) {
                        let itemTop = 0;
                        if (mainEl) {
                            const mainRect = mainEl.getBoundingClientRect();
                            const elRect = el.getBoundingClientRect();
                            itemTop = elRect.top - mainRect.top + mainEl.scrollTop;
                        } else {
                            itemTop = el.offsetTop;
                        }
                        if (itemTop <= scrollPos) {
                            this.activeSection = sections[i];
                            break;
                        }
                    }
                }
            };

            if (mainEl) {
                mainEl.addEventListener('scroll', updateActive, { passive: true });
            }
            window.addEventListener('scroll', updateActive, { passive: true });
            setTimeout(updateActive, 100);
        },
        scrollTo(id) {
            const el = document.getElementById(id);
            if (!el) return;
            
            const mainEl = document.querySelector('main');
            if (mainEl) {
                const mainRect = mainEl.getBoundingClientRect();
                const elRect = el.getBoundingClientRect();
                const relativeTop = elRect.top - mainRect.top + mainEl.scrollTop - 90;
                mainEl.scrollTo({ top: Math.max(0, relativeTop), behavior: 'smooth' });
            } else {
                try {
                    el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                } catch(e) {
                    window.scrollTo({ top: el.offsetTop - 90, behavior: 'smooth' });
                }
            }
            this.activeSection = id;
        },
        scrollToTop() {
            const mainEl = document.querySelector('main');
            if (mainEl) {
                mainEl.scrollTo({ top: 0, behavior: 'smooth' });
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
            this.activeSection = 'profil';
        }
    }" class="sticky top-0 z-30 mb-7 pt-1 pb-2 bg-[#FDFCF8]/95 backdrop-blur-md print:hidden">
        <div class="bg-white/95 backdrop-blur-md border-2 border-[#1C1917] rounded-2xl p-1.5 shadow-[0_8px_20px_rgba(0,0,0,0.06),3px_3px_0px_0px_#1C1917] flex items-center justify-between gap-2">
            {{-- Label Title --}}
            <div class="hidden lg:flex items-center gap-2 pl-3 pr-2.5 py-1.5 bg-[#1E715B]/10 border border-[#1E715B]/20 rounded-xl text-xs font-mono font-bold text-[#1E715B] shrink-0 shadow-2xs">
                <svg class="w-4 h-4 text-[#1E715B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                <span>KLIK BAGIAN:</span>
            </div>

            {{-- Segmented Scrollable Button Tabs --}}
            <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar py-0.5 px-0.5 flex-1 scroll-smooth">
                {{-- 1. Profil --}}
                <button type="button" @click="scrollTo('profil')" title="Klik untuk berpindah ke Profil Responden"
                        :class="activeSection === 'profil' 
                            ? 'bg-[#1E715B] text-white shadow-xs font-bold border-[#1E715B]' 
                            : 'bg-transparent text-gray-700 hover:bg-gray-100 hover:text-gray-900 border-transparent'"
                        class="px-3 py-2 text-xs rounded-xl border transition-all flex items-center gap-1.5 shrink-0 cursor-pointer active:scale-95">
                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <span>Profil</span>
                </button>

                {{-- 2. Hak Sipil --}}
                <button type="button" @click="scrollTo('bagian-1')" title="Klik untuk berpindah ke Bagian I. Hak Sipil & Kebebasan"
                        :class="activeSection === 'bagian-1' 
                            ? 'bg-amber-600 text-white shadow-xs font-bold border-amber-600' 
                            : 'bg-transparent text-gray-700 hover:bg-amber-50 hover:text-amber-900 border-transparent'"
                        class="px-3 py-2 text-xs rounded-xl border transition-all flex items-center gap-1.5 shrink-0 cursor-pointer active:scale-95">
                    <span class="w-4 h-4 rounded-md text-[10px] font-mono font-bold flex items-center justify-center shrink-0"
                          :class="activeSection === 'bagian-1' ? 'bg-amber-700 text-white' : 'bg-amber-100 text-amber-900'">I</span>
                    <span>Hak Sipil</span>
                </button>

                {{-- 3. Keluarga --}}
                <button type="button" @click="scrollTo('bagian-2')" title="Klik untuk berpindah ke Bagian II. Lingkungan Keluarga"
                        :class="activeSection === 'bagian-2' 
                            ? 'bg-sky-600 text-white shadow-xs font-bold border-sky-600' 
                            : 'bg-transparent text-gray-700 hover:bg-sky-50 hover:text-sky-900 border-transparent'"
                        class="px-3 py-2 text-xs rounded-xl border transition-all flex items-center gap-1.5 shrink-0 cursor-pointer active:scale-95">
                    <span class="w-4 h-4 rounded-md text-[10px] font-mono font-bold flex items-center justify-center shrink-0"
                          :class="activeSection === 'bagian-2' ? 'bg-sky-700 text-white' : 'bg-sky-100 text-sky-900'">II</span>
                    <span>Keluarga</span>
                </button>

                {{-- 4. Kesehatan --}}
                <button type="button" @click="scrollTo('bagian-3')" title="Klik untuk berpindah ke Bagian III. Kesehatan Dasar"
                        :class="activeSection === 'bagian-3' 
                            ? 'bg-emerald-600 text-white shadow-xs font-bold border-emerald-600' 
                            : 'bg-transparent text-gray-700 hover:bg-emerald-50 hover:text-emerald-900 border-transparent'"
                        class="px-3 py-2 text-xs rounded-xl border transition-all flex items-center gap-1.5 shrink-0 cursor-pointer active:scale-95">
                    <span class="w-4 h-4 rounded-md text-[10px] font-mono font-bold flex items-center justify-center shrink-0"
                          :class="activeSection === 'bagian-3' ? 'bg-emerald-700 text-white' : 'bg-emerald-100 text-emerald-900'">III</span>
                    <span>Kesehatan</span>
                </button>

                {{-- 5. Pendidikan --}}
                <button type="button" @click="scrollTo('bagian-4')" title="Klik untuk berpindah ke Bagian IV. Pendidikan & Budaya"
                        :class="activeSection === 'bagian-4' 
                            ? 'bg-indigo-600 text-white shadow-xs font-bold border-indigo-600' 
                            : 'bg-transparent text-gray-700 hover:bg-indigo-50 hover:text-indigo-900 border-transparent'"
                        class="px-3 py-2 text-xs rounded-xl border transition-all flex items-center gap-1.5 shrink-0 cursor-pointer active:scale-95">
                    <span class="w-4 h-4 rounded-md text-[10px] font-mono font-bold flex items-center justify-center shrink-0"
                          :class="activeSection === 'bagian-4' ? 'bg-indigo-700 text-white' : 'bg-indigo-100 text-indigo-900'">IV</span>
                    <span>Pendidikan</span>
                </button>

                {{-- 6. Perlindungan Khusus --}}
                <button type="button" @click="scrollTo('bagian-5')" title="Klik untuk berpindah ke Bagian V. Perlindungan Khusus"
                        :class="activeSection === 'bagian-5' 
                            ? 'bg-rose-600 text-white shadow-xs font-bold border-rose-600' 
                            : 'bg-transparent text-gray-700 hover:bg-rose-50 hover:text-rose-900 border-transparent'"
                        class="px-3 py-2 text-xs rounded-xl border transition-all flex items-center gap-1.5 shrink-0 cursor-pointer active:scale-95">
                    <span class="w-4 h-4 rounded-md text-[10px] font-mono font-bold flex items-center justify-center shrink-0"
                          :class="activeSection === 'bagian-5' ? 'bg-rose-700 text-white' : 'bg-rose-100 text-rose-900'">V</span>
                    <span>Perlindungan Khusus</span>
                </button>

                {{-- 7. Suara Anak (Aspirasi) --}}
                @if(!empty($wishText))
                <button type="button" @click="scrollTo('aspirasi')" title="Klik untuk berpindah ke Suara & Harapan Anak"
                        :class="activeSection === 'aspirasi' 
                            ? 'bg-amber-500 text-amber-950 shadow-xs font-bold border-amber-600 ring-2 ring-amber-300' 
                            : 'bg-amber-50 text-amber-900 hover:bg-amber-100 border-amber-200'"
                        class="px-3 py-2 text-xs rounded-xl border transition-all flex items-center gap-1.5 shrink-0 cursor-pointer font-bold active:scale-95">
                    <svg class="w-3.5 h-3.5 text-amber-600 shrink-0" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    <span>Suara Anak</span>
                </button>
                @endif
            </div>

            {{-- Button Back to Top --}}
            <button type="button" @click="scrollToTop()" title="Kembali ke Bagian Paling Atas"
                    class="flex items-center justify-center w-8 h-8 rounded-xl bg-[#FDFCF8] hover:bg-gray-100 text-gray-700 border border-[#EAE5D9] transition-all shrink-0 cursor-pointer active:scale-90 shadow-2xs">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m18 15-6-6-6 6"/></svg>
            </button>
        </div>
    </div>

    <div class="space-y-8">
        {{-- ==================== KARTU PROFIL DASAR & DEMOGRAFI ==================== --}}
        <section id="profil" class="scroll-mt-28 bg-white border-2 border-[#1C1917] rounded-2xl p-5 sm:p-7 shadow-[4px_4px_0px_0px_#1C1917] transition-all">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5 pb-6 border-b border-gray-100">
                <div class="flex items-start sm:items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl {{ $respondent->gender === 'Perempuan' ? 'bg-pink-600' : 'bg-[#1E715B]' }} text-white flex items-center justify-center font-bold text-2xl font-mono shadow-sm shrink-0 ring-4 {{ $respondent->gender === 'Perempuan' ? 'ring-pink-100' : 'ring-emerald-100' }}">
                        {{ strtoupper(substr($respondent->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <h3 class="text-xl sm:text-2xl font-bold font-serif text-[#1C1917] tracking-tight">{{ $respondent->name }}</h3>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-mono font-bold inline-flex items-center gap-1
                                {{ $respondent->gender === 'Laki-laki' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-pink-50 text-pink-700 border border-pink-200' }}">
                                <span>{{ $respondent->gender === 'Laki-laki' ? '♂' : '♀' }}</span>
                                <span>{{ $respondent->gender ?? 'Tidak Disebutkan' }}</span>
                            </span>
                        </div>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-gray-500 font-mono">
                            <span class="text-gray-800 font-bold font-sans bg-gray-100 px-2 py-0.5 rounded">{{ $age ? $age . ' Tahun' : '-' }}</span>
                            <span>&bull;</span>
                            <span>Lahir: {{ !empty($respondent->dob) ? \\Carbon\\Carbon::parse($respondent->dob)->translatedFormat('d F Y') : '-' }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-[#FDFCF8] text-gray-800 border border-[#EAE5D9] shadow-2xs">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#1E715B" stroke-width="2.5"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        <span>Kec. {{ $respondent->district->name ?? '-' }}, Desa/Kel. {{ $respondent->village->name ?? '-' }}</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold font-mono
                        {{ $respondent->education_status === 'Bersekolah' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : ($respondent->education_status === 'Putus sekolah' ? 'bg-rose-50 text-rose-800 border border-rose-200' : 'bg-amber-50 text-amber-800 border border-amber-200') }}">
                        <span class="w-2 h-2 rounded-full {{ $respondent->education_status === 'Bersekolah' ? 'bg-emerald-500' : ($respondent->education_status === 'Putus sekolah' ? 'bg-rose-500' : 'bg-amber-500') }}"></span>
                        <span>{{ $respondent->education_status ?? 'Status Pendidikan -' }}</span>
                    </span>
                </div>
            </div>

            {{-- Detail Riwayat Pendidikan --}}
            <div class="mt-6">
                <div class="text-[11px] font-mono font-bold text-gray-400 uppercase tracking-wider mb-3">Informasi Jalur & Lembaga Pendidikan</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                    <div class="p-3.5 bg-[#FDFCF8] border border-[#EAE5D9] rounded-xl">
                        <div class="text-gray-400 font-mono text-[10px] uppercase font-bold">Status / Jalur</div>
                        <div class="font-bold text-gray-800 text-sm mt-1">{{ $respondent->education_type ?? $respondent->education_status ?? '-' }}</div>
                    </div>
                    <div class="p-3.5 bg-[#FDFCF8] border border-[#EAE5D9] rounded-xl">
                        <div class="text-gray-400 font-mono text-[10px] uppercase font-bold">Jenjang / Program</div>
                        <div class="font-bold text-gray-800 text-sm mt-1">{{ $respondent->formal_level ?? $respondent->non_formal_level ?? ($respondent->last_level ?? '-') }}</div>
                    </div>
                    <div class="p-3.5 bg-[#FDFCF8] border border-[#EAE5D9] rounded-xl">
                        <div class="text-gray-400 font-mono text-[10px] uppercase font-bold">Tingkat / Kelas Terakhir</div>
                        <div class="font-bold text-gray-800 text-sm mt-1">{{ $respondent->last_grade ?? '-' }}</div>
                    </div>
                    <div class="p-3.5 bg-[#FDFCF8] border border-[#EAE5D9] rounded-xl">
                        <div class="text-gray-400 font-mono text-[10px] uppercase font-bold">Nama Sekolah / Lembaga</div>
                        <div class="font-bold text-gray-800 text-sm mt-1 truncate" title="{{ $respondent->school_name ?? '-' }}">{{ $respondent->school_name ?? '-' }}</div>
                    </div>
                </div>
            </div>

            @if($respondent->education_status === 'Putus sekolah' && $respondent->reason_dropout)
            <div class="mt-4 p-4 bg-rose-50 border border-rose-200 rounded-xl text-xs flex items-start gap-2.5">
                <span class="px-2 py-0.5 bg-rose-200 text-rose-900 font-mono font-bold rounded text-[10px] uppercase shrink-0">Alasan Putus Sekolah</span>
                <span class="text-rose-800 font-medium">{{ $respondent->reason_dropout }}</span>
            </div>
            @elseif($respondent->education_status === 'Belum pernah bersekolah' && $respondent->reason_never_school)
            <div class="mt-4 p-4 bg-amber-50 border border-amber-200 rounded-xl text-xs flex items-start gap-2.5">
                <span class="px-2 py-0.5 bg-amber-200 text-amber-900 font-mono font-bold rounded text-[10px] uppercase shrink-0">Alasan Belum Pernah Sekolah</span>
                <span class="text-amber-800 font-medium">{{ $respondent->reason_never_school }}</span>
            </div>
            @endif
        </section>

        {{-- ==================== BAGIAN I: HAK SIPIL DAN KEBEBASAN ==================== --}}
        <section id="bagian-1" class="scroll-mt-28 bg-white border border-[#EAE5D9] rounded-2xl shadow-sm overflow-hidden">
            <div class="bg-[#FDFCF8] p-5 sm:p-6 border-b border-[#EAE5D9] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 bg-amber-100 text-amber-900 font-mono font-black text-sm rounded-xl flex items-center justify-center border border-amber-300 shadow-2xs">I</span>
                    <div>
                        <h3 class="font-serif font-bold text-lg sm:text-xl text-gray-900">Bagian I. Hak Sipil dan Kebebasan</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Klaster I Konvensi Hak Anak: Identitas, Kebebasan Berserikat, dan Akses Informasi</p>
                    </div>
                </div>
                <span class="px-3 py-1 bg-amber-50 text-amber-800 text-xs font-mono font-bold rounded-full border border-amber-200 self-start sm:self-auto">Klaster I</span>
            </div>

            <div class="p-5 sm:p-7 space-y-7 text-xs">
                {{-- SUB-SECTION 1.1: HAK IDENTITAS ANAK --}}
                <div>
                    <div class="flex items-center gap-2.5 pb-2.5 border-b border-gray-100 mb-4">
                        <span class="px-2 py-0.5 bg-amber-100/80 text-amber-900 font-mono font-bold text-[11px] rounded-md">1.1</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">1.1 Hak Identitas Anak</h4>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">1. Memiliki Akta Kelahiran:</span>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full font-bold text-xs {{ ($civilRights['has_akta'] ?? '') === 'Ya' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                    {{ $civilRights['has_akta'] ?? '-' }}
                                </span>
                            </div>
                        </div>

                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">2. Kartu Identitas Anak (KIA / KTP):</span>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full font-bold text-xs {{ in_array($civilRights['id_card'] ?? '', ['KIA', 'KTP']) ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                    {{ $civilRights['id_card'] ?? '-' }}
                                </span>
                            </div>
                        </div>

                        @if(!empty($civilRights['reason_no_id']))
                        <div class="p-3.5 bg-amber-50/70 border border-amber-200 rounded-xl md:col-span-2">
                            <span class="font-bold text-amber-900 font-mono text-[11px] uppercase block mb-1">3. Alasan Belum Memiliki Akta / KIA:</span>
                            <p class="text-amber-800 font-medium text-xs">{{ $civilRights['reason_no_id'] }}</p>
                        </div>
                        @endif

                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">4. Urgensi Kepemilikan Akta & KIA:</span>
                            <span class="font-bold text-gray-800 text-xs px-2 py-0.5 bg-gray-100 rounded">{{ $civilRights['importance_level'] ?? '-' }}</span>
                        </div>

                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">5. Manfaat Akta Kelahiran & KIA Menurut Anak:</span>
                            <span class="font-bold text-gray-800 text-xs">{{ $civilRights['benefit'] ?? '-' }}</span>
                        </div>

                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl md:col-span-2">
                            <span class="text-gray-500 block mb-1">6 & 7. Sosialisasi / Edukasi Akta & KIA yang Pernah Diterima:</span>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-bold text-xs px-2.5 py-0.5 rounded-full {{ ($civilRights['got_explanation'] ?? '') === 'Ya' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $civilRights['got_explanation'] ?? '-' }}
                                </span>
                                @if(!empty($civilRights['who_explained']))
                                <span class="text-gray-600 font-medium">Diberikan oleh: <strong class="text-gray-800">{{ $civilRights['who_explained'] }}</strong></span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SUB-SECTION 1.2: PARTISIPASI ANAK --}}
                <div class="pt-6 border-t border-gray-100">
                    <div class="flex items-center gap-2.5 pb-2.5 border-b border-gray-100 mb-4">
                        <span class="px-2 py-0.5 bg-sky-100 text-sky-900 font-mono font-bold text-[11px] rounded-md">1.2</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">1.2 Partisipasi Anak & Aspirasi Pembangunan Daerah</h4>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">1. Mengetahui / Pernah Mendengar Forum Anak:</span>
                            <span class="px-2.5 py-0.5 rounded-full font-bold text-xs {{ ($participation['knows_forum_anak'] ?? '') === 'Ya' ? 'bg-sky-50 text-sky-800 border border-sky-200' : 'bg-gray-100 text-gray-600' }}">
                                {{ $participation['knows_forum_anak'] ?? '-' }}
                            </span>
                        </div>

                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">2. Terlibat Aktif dalam Organisasi Anak / Forum Anak:</span>
                            <span class="px-2.5 py-0.5 rounded-full font-bold text-xs {{ ($participation['active_in_org'] ?? '') === 'Ya' ? 'bg-sky-50 text-sky-800 border border-sky-200' : 'bg-gray-100 text-gray-600' }}">
                                {{ $participation['active_in_org'] ?? '-' }}
                            </span>
                        </div>

                        @if(($participation['active_in_org'] ?? '') === 'Ya')
                        <div class="p-3.5 bg-sky-50/60 border border-sky-200 rounded-xl md:col-span-2 grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <span class="text-sky-900 font-mono text-[10px] uppercase font-bold block">3. Lingkup Organisasi:</span>
                                <span class="font-bold text-gray-800 text-xs">{{ $participation['where_involved'] ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-sky-900 font-mono text-[10px] uppercase font-bold block">4. Bidang Organisasi:</span>
                                <span class="font-bold text-gray-800 text-xs">{{ $participation['org_field'] ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-sky-900 font-mono text-[10px] uppercase font-bold block">5. Nama Organisasi:</span>
                                <span class="font-bold text-gray-800 text-xs">{{ $participation['org_name'] ?? '-' }}</span>
                            </div>
                        </div>
                        @endif

                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">6. Kesempatan Menyampaikan Pendapat / Usulan:</span>
                            <span class="font-bold text-gray-800 text-xs px-2 py-0.5 bg-gray-100 rounded">{{ $participation['opinion_opportunity'] ?? '-' }}</span>
                        </div>

                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">7. Kanal Aspirasi Paling Diinginkan ke Pemkab:</span>
                            <span class="font-bold text-[#1E715B] text-xs px-2.5 py-1 bg-emerald-50 rounded-lg border border-emerald-200 inline-block">{{ $participation['desired_media'] ?? '-' }}</span>
                        </div>

                        <div class="p-3.5 bg-emerald-50/50 border border-emerald-200 rounded-xl md:col-span-2">
                            <span class="font-bold text-emerald-950 font-mono text-[10px] uppercase block mb-1">8. Prioritas Isu Perbaikan di Kab. Blitar agar Anak Semakin Nyaman & Bahagia:</span>
                            <p class="text-emerald-900 font-bold text-xs sm:text-sm">&ldquo;{{ $participation['priority_improvement'] ?? '-' }}&rdquo;</p>
                        </div>
                    </div>
                </div>

                {{-- SUB-SECTION 1.3: AKSESIBILITAS & INFORMASI LAYAK ANAK --}}
                <div class="pt-6 border-t border-gray-100">
                    <div class="flex items-center gap-2.5 pb-2.5 border-b border-gray-100 mb-4">
                        <span class="px-2 py-0.5 bg-teal-100 text-teal-900 font-mono font-bold text-[11px] rounded-md">1.3</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">1.3 Aksesibilitas Fasilitas Publik & Informasi Layak Anak</h4>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">9. Status Penyandang Disabilitas:</span>
                            <span class="px-2.5 py-0.5 rounded-full font-bold text-xs {{ ($participation['is_disabled'] ?? '') === 'Ya' ? 'bg-purple-100 text-purple-900 border border-purple-200' : 'bg-gray-100 text-gray-600' }}">
                                {{ $participation['is_disabled'] ?? '-' }}
                            </span>
                        </div>

                        @if(($participation['is_disabled'] ?? '') === 'Ya')
                        <div class="p-3.5 bg-purple-50/60 border border-purple-200 rounded-xl space-y-1">
                            <span class="text-purple-900 font-mono text-[10px] uppercase font-bold block">10. Kemudahan Akses Fasilitas Publik bagi Disabilitas:</span>
                            <span class="font-bold text-gray-800 text-xs">{{ $participation['public_access_good'] ?? '-' }}</span>
                        </div>
                        @if(!empty($participation['facility_to_improve']))
                        <div class="p-3.5 bg-purple-50/60 border border-purple-200 rounded-xl md:col-span-2">
                            <span class="text-purple-900 font-mono text-[10px] uppercase font-bold block mb-1">11. Fasilitas yang Perlu Diperbaiki untuk Akses Disabilitas:</span>
                            <span class="font-bold text-purple-950 text-xs">{{ $participation['facility_to_improve'] }}</span>
                        </div>
                        @endif
                        @endif

                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">1. Fasilitas Layanan Informasi Layak Anak yang Dimanfaatkan:</span>
                            <span class="font-bold text-gray-800 text-xs">{{ $participation['info_facility_used'] ?? '-' }}</span>
                        </div>

                        @if(!empty($participation['facility_condition']))
                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">2. Kondisi Fasilitas Informasi Layak Anak:</span>
                            <span class="font-bold text-gray-800 text-xs">{{ $participation['facility_condition'] }}</span>
                        </div>
                        @endif

                        @if(!empty($participation['info_needed']))
                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">3. Informasi yang Paling Dibutuhkan:</span>
                            <div class="font-bold text-gray-800 text-xs">
                                {{ is_array($participation['info_needed']) ? implode(', ', $participation['info_needed']) : $participation['info_needed'] }}
                            </div>
                        </div>
                        @endif

                        @if(!empty($participation['info_source']))
                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">4. Sumber Informasi Utama:</span>
                            <div class="font-bold text-gray-800 text-xs">
                                {{ is_array($participation['info_source']) ? implode(', ', $participation['info_source']) : $participation['info_source'] }}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- ==================== BAGIAN II: LINGKUNGAN KELUARGA & PENGASUHAN ALTERNATIF ==================== --}}
        <section id="bagian-2" class="scroll-mt-28 bg-white border border-[#EAE5D9] rounded-2xl shadow-sm overflow-hidden">
            <div class="bg-[#FDFCF8] p-5 sm:p-6 border-b border-[#EAE5D9] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 bg-sky-100 text-sky-900 font-mono font-black text-sm rounded-xl flex items-center justify-center border border-sky-300 shadow-2xs">II</span>
                    <div>
                        <h3 class="font-serif font-bold text-lg sm:text-xl text-gray-900">Bagian II. Lingkungan Keluarga &amp; Pengasuhan Alternatif</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Klaster II Konvensi Hak Anak: Kesejahteraan Keluarga, Pencegahan Pernikahan Dini, &amp; Ruang Publik</p>
                    </div>
                </div>
                <span class="px-3 py-1 bg-sky-50 text-sky-800 text-xs font-mono font-bold rounded-full border border-sky-200 self-start sm:self-auto">Klaster II</span>
            </div>

            <div class="p-5 sm:p-7 space-y-7 text-xs">
                {{-- SUB-SECTION 2.1: PENGASUHAN KELUARGA --}}
                <div>
                    <div class="flex items-center gap-2.5 pb-2.5 border-b border-gray-100 mb-4">
                        <span class="px-2 py-0.5 bg-sky-100 text-sky-900 font-mono font-bold text-[11px] rounded-md">2.1</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">2.1 Pengasuhan Keluarga &amp; Kesejahteraan Emosional Anak</h4>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">1. Tinggal Bersama Saat Ini:</span>
                            <span class="font-bold text-gray-800 text-xs">{{ $familyEnv['lives_with'] ?? '-' }}</span>
                        </div>

                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">2. Rasa Aman &amp; Nyaman di Keluarga:</span>
                            <span class="px-2.5 py-0.5 rounded-full font-bold text-xs {{ in_array($familyEnv['feel_comfortable'] ?? '', ['Sangat nyaman', 'Nyaman']) ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-rose-50 text-rose-800 border border-rose-200' }}">
                                {{ $familyEnv['feel_comfortable'] ?? '-' }}
                            </span>
                        </div>

                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">3. Teman Curhat / Bercerita Masalah:</span>
                            <span class="font-bold text-gray-800 text-xs">{{ $familyEnv['confide_to'] ?? '-' }}</span>
                        </div>

                        @if(!empty($familyEnv['parent_knowledge_needed']))
                        <div class="p-3.5 bg-sky-50/50 border border-sky-200 rounded-xl sm:col-span-2 lg:col-span-3">
                            <span class="font-bold text-sky-950 font-mono text-[10px] uppercase block mb-1">4. Pengetahuan Pengasuhan yang Paling Dibutuhkan Orang Tua:</span>
                            <p class="text-sky-900 font-bold text-xs">{{ is_array($familyEnv['parent_knowledge_needed']) ? implode(', ', $familyEnv['parent_knowledge_needed']) : $familyEnv['parent_knowledge_needed'] }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- SUB-SECTION 2.2: PENCEGAHAN PERKAWINAN ANAK --}}
                <div class="pt-6 border-t border-gray-100">
                    <div class="flex items-center gap-2.5 pb-2.5 border-b border-gray-100 mb-4">
                        <span class="px-2 py-0.5 bg-rose-100 text-rose-900 font-mono font-bold text-[11px] rounded-md">2.2</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">2.2 Pencegahan Perkawinan Anak &amp; Peran Pelopor Pelapor (2P)</h4>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">1. Usia Ideal Seseorang Menikah:</span>
                            <span class="font-bold text-gray-800 text-xs px-2.5 py-0.5 bg-gray-100 rounded">{{ $earlyMarriage['ideal_marriage_age'] ?? '-' }}</span>
                        </div>

                        @php
                            $causeMarriage = $earlyMarriage['cause_marriage'] ?? ($earlyMarriage['cause_child_marriage'] ?? null);
                        @endphp
                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">2. Penyebab Pernikahan Usia Dini Menurut Anak:</span>
                            <span class="font-bold text-gray-800 text-xs">{{ is_array($causeMarriage) ? implode(', ', $causeMarriage) : ($causeMarriage ?? '-') }}</span>
                        </div>

                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">3. Mengenal Istilah Pelopor dan Pelapor (2P):</span>
                            <span class="px-2.5 py-0.5 rounded-full font-bold text-xs {{ ($earlyMarriage['knows_2p'] ?? '') === 'Ya' ? 'bg-rose-50 text-rose-800 border border-rose-200' : 'bg-gray-100 text-gray-600' }}">
                                {{ $earlyMarriage['knows_2p'] ?? '-' }}
                            </span>
                        </div>

                        @if(($earlyMarriage['knows_2p'] ?? '') === 'Ya')
                        <div class="p-3.5 bg-rose-50/60 border border-rose-200 rounded-xl space-y-1">
                            <span class="text-rose-900 font-mono text-[10px] uppercase font-bold block">4. Terlibat Sebagai Pelopor dan Pelapor:</span>
                            <span class="font-bold text-rose-900 text-xs">{{ $earlyMarriage['involved_in_2p'] ?? '-' }}</span>
                        </div>
                        @if(!empty($earlyMarriage['activity_2p']))
                        <div class="p-3.5 bg-rose-50/60 border border-rose-200 rounded-xl md:col-span-2">
                            <span class="text-rose-900 font-mono text-[10px] uppercase font-bold block mb-1">5. Bentuk Keterlibatan Kegiatan 2P:</span>
                            <span class="font-bold text-rose-950 text-xs">{{ $earlyMarriage['activity_2p'] }}</span>
                        </div>
                        @endif
                        @endif

                        @if(!empty($earlyMarriage['effort_marriage']))
                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl md:col-span-2">
                            <span class="text-gray-500 block mb-1">Upaya Pencegahan Pernikahan Usia Dini:</span>
                            <span class="font-bold text-gray-800 text-xs">{{ is_array($earlyMarriage['effort_marriage']) ? implode(', ', $earlyMarriage['effort_marriage']) : $earlyMarriage['effort_marriage'] }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- SUB-SECTION 2.3: RUANG PUBLIK RAMAH ANAK --}}
                <div class="pt-6 border-t border-gray-100">
                    <div class="flex items-center gap-2.5 pb-2.5 border-b border-gray-100 mb-4">
                        <span class="px-2 py-0.5 bg-emerald-100 text-emerald-900 font-mono font-bold text-[11px] rounded-md">2.3</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">2.3 Ruang Publik &amp; Transportasi Ramah Anak Menuju Sekolah</h4>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">1. Ruang Bermain Publik Sudah Ramah &amp; Aman:</span>
                            <span class="px-2.5 py-0.5 rounded-full font-bold text-xs {{ ($publicSpace['is_play_space_friendly'] ?? '') === 'Ya' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-gray-100 text-gray-600' }}">
                                {{ $publicSpace['is_play_space_friendly'] ?? '-' }}
                            </span>
                        </div>

                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">2. Kondisi Sarana Prasarana Ruang Bermain:</span>
                            <span class="font-bold text-gray-800 text-xs">{{ $publicSpace['play_space_condition'] ?? '-' }}</span>
                        </div>

                        @if(!empty($publicSpace['play_space_input']))
                        <div class="p-3.5 bg-emerald-50/50 border border-emerald-200 rounded-xl md:col-span-2">
                            <span class="font-bold text-emerald-950 font-mono text-[10px] uppercase block mb-1">3. Masukan untuk Fasilitas Ruang Bermain Ramah Anak:</span>
                            <p class="text-emerald-900 font-medium text-xs">&ldquo;{{ $publicSpace['play_space_input'] }}&rdquo;</p>
                        </div>
                        @endif

                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">4. Moda Berangkat ke Sekolah:</span>
                            <span class="font-bold text-gray-800 text-xs px-2.5 py-0.5 bg-gray-100 rounded inline-block">{{ $publicSpace['transport_to_school'] ?? '-' }}</span>
                        </div>

                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">5. Petugas Penyeberangan di Sekitar Sekolah:</span>
                            <span class="px-2.5 py-0.5 rounded-full font-bold text-xs {{ ($publicSpace['has_crossing_officer'] ?? '') === 'Ya' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-rose-50 text-rose-800 border border-rose-200' }}">
                                {{ $publicSpace['has_crossing_officer'] ?? '-' }}
                            </span>
                        </div>

                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl md:col-span-2 space-y-1">
                            <span class="text-gray-500 block">6. Ketersediaan Fasilitas Pejalan Kaki (Trotoar) Aman:</span>
                            <span class="px-2.5 py-0.5 rounded-full font-bold text-xs {{ ($publicSpace['has_safe_sidewalk'] ?? '') === 'Ya' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-rose-50 text-rose-800 border border-rose-200' }}">
                                {{ $publicSpace['has_safe_sidewalk'] ?? '-' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ==================== BAGIAN III: KESEHATAN DASAR DAN KESEJAHTERAAN ==================== --}}
        <section id="bagian-3" class="scroll-mt-28 bg-white border border-[#EAE5D9] rounded-2xl shadow-sm overflow-hidden">
            <div class="bg-[#FDFCF8] p-5 sm:p-6 border-b border-[#EAE5D9] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 bg-emerald-100 text-emerald-900 font-mono font-black text-sm rounded-xl flex items-center justify-center border border-emerald-300 shadow-2xs">III</span>
                    <div>
                        <h3 class="font-serif font-bold text-lg sm:text-xl text-gray-900">Bagian III. Kesehatan Dasar dan Kesejahteraan</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Klaster III Konvensi Hak Anak: Layanan Kesehatan, Pola Asuh PHBS, &amp; Dukungan Tumbuh Kembang</p>
                    </div>
                </div>
                <span class="px-3 py-1 bg-emerald-50 text-emerald-800 text-xs font-mono font-bold rounded-full border border-emerald-200 self-start sm:self-auto">Klaster III</span>
            </div>

            <div class="p-5 sm:p-7 space-y-7 text-xs">
                {{-- SUB-SECTION 3.1: LAYANAN KESEHATAN --}}
                <div>
                    <div class="flex items-center gap-2.5 pb-2.5 border-b border-gray-100 mb-4">
                        <span class="px-2 py-0.5 bg-emerald-100 text-emerald-900 font-mono font-bold text-[11px] rounded-md">3.1</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">3.1 Akses &amp; Layanan Kesehatan Anak</h4>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">1. Kemudahan Akses Yankes:</span>
                            <span class="px-2.5 py-0.5 rounded-full font-bold text-xs {{ ($health['access_easy'] ?? '') === 'Ya' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-rose-50 text-rose-800 border border-rose-200' }}">
                                {{ $health['access_easy'] ?? '-' }}
                            </span>
                        </div>

                        <div class="p-3.5 bg-emerald-50/60 border border-emerald-200 rounded-xl space-y-1 sm:col-span-2">
                            <span class="text-emerald-950 font-mono text-[10px] uppercase font-bold block">2. Isu Kesehatan Paling Mengganggu Anak:</span>
                            <span class="font-bold text-emerald-900 text-xs">{{ $health['main_issue'] ?? '-' }}</span>
                        </div>

                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">Perilaku Merokok Anak:</span>
                            <span class="px-2.5 py-0.5 rounded-full font-bold text-xs {{ ($health['smokes'] ?? '') === 'Ya' ? 'bg-rose-100 text-rose-900 border border-rose-300' : 'bg-emerald-50 text-emerald-800 border border-emerald-200' }}">
                                {{ $health['smokes'] ?? '-' }}
                            </span>
                        </div>

                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl sm:col-span-2 lg:col-span-4 space-y-1">
                            <span class="text-gray-500 block">3. Layanan Kesehatan yang Paling Perlu Ditingkatkan:</span>
                            <span class="font-bold text-gray-800 text-xs">{{ $health['service_to_improve'] ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                {{-- SUB-SECTION 3.2: MATRIKS POLA ASUH TUMBUK KEMBANG --}}
                <div class="pt-6 border-t border-gray-100">
                    <div class="flex items-center gap-2.5 pb-2.5 border-b border-gray-100 mb-4">
                        <span class="px-2 py-0.5 bg-teal-100 text-teal-900 font-mono font-bold text-[11px] rounded-md">3.2</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">3.2 Pola Asuh &amp; Frekuensi Dukungan Orang Tua / Lingkungan</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        {{-- 4. PHBS --}}
                        <div class="p-4 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-2.5">
                            <span class="font-bold text-gray-800 block border-b border-gray-200 pb-1.5">4. Diingatkan PHBS (Cuci Tangan, Sikat Gigi, dll)</span>
                            @if(is_array($health['clean_habit_reminded'] ?? null))
                                <div class="space-y-1.5">
                                    @foreach($health['clean_habit_reminded'] as $person => $freq)
                                        <div class="flex items-center justify-between p-1.5 bg-white rounded border border-gray-200">
                                            <span class="text-gray-600 font-medium">{{ $person }}</span>
                                            <span class="font-bold {{ empty($freq) || $freq === 'Tidak Pernah' ? 'text-gray-400' : 'text-emerald-700' }}">{{ $freq ?: '-' }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span class="font-bold text-gray-700">{{ $health['clean_habit_reminded'] ?? '-' }}</span>
                            @endif
                        </div>

                        {{-- 6. Dukungan Belajar --}}
                        <div class="p-4 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-2.5">
                            <span class="font-bold text-gray-800 block border-b border-gray-200 pb-1.5">6. Dukungan Belajar &amp; Tugas Sekolah</span>
                            @if(is_array($health['study_support'] ?? null))
                                <div class="space-y-1.5">
                                    @foreach($health['study_support'] as $person => $freq)
                                        <div class="flex items-center justify-between p-1.5 bg-white rounded border border-gray-200">
                                            <span class="text-gray-600 font-medium">{{ $person }}</span>
                                            <span class="font-bold {{ empty($freq) || $freq === 'Tidak Pernah' ? 'text-gray-400' : 'text-teal-700' }}">{{ $freq ?: '-' }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span class="font-bold text-gray-700">{{ $health['study_support'] ?? '-' }}</span>
                            @endif
                        </div>

                        {{-- 7. Dukungan Minat/Bakat/Waktu Luang --}}
                        <div class="p-4 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-2.5">
                            <span class="font-bold text-gray-800 block border-b border-gray-200 pb-1.5">7. Dukungan Minat, Bakat, &amp; Waktu Luang</span>
                            @if(is_array($health['leisure_support'] ?? null))
                                <div class="space-y-1.5">
                                    @foreach($health['leisure_support'] as $person => $freq)
                                        <div class="flex items-center justify-between p-1.5 bg-white rounded border border-gray-200">
                                            <span class="text-gray-600 font-medium">{{ $person }}</span>
                                            <span class="font-bold {{ empty($freq) || $freq === 'Tidak Pernah' ? 'text-gray-400' : 'text-teal-700' }}">{{ $freq ?: '-' }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span class="font-bold text-gray-700">{{ $health['leisure_support'] ?? '-' }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- SUB-SECTION 3.3: BENTUK DUKUNGAN KONKRET & LINGKUNGAN SOSIAL --}}
                <div class="pt-6 border-t border-gray-100">
                    <div class="flex items-center gap-2.5 pb-2.5 border-b border-gray-100 mb-4">
                        <span class="px-2 py-0.5 bg-emerald-100 text-emerald-900 font-mono font-bold text-[11px] rounded-md">3.3</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">3.3 Bentuk Dukungan Konkret &amp; Pembiasaan Positif Anak</h4>
                    </div>

                    <div class="space-y-4">
                        {{-- 8. Bentuk Dukungan Diterima --}}
                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl">
                            <span class="text-gray-500 block mb-2 font-medium">8. Bentuk Dukungan yang Paling Sering Diterima Ananda (Maksimal 3):</span>
                            @if(!empty($health['support_types']))
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach((array)$health['support_types'] as $st)
                                        <span class="bg-teal-50 text-teal-800 px-3 py-1 rounded-lg border border-teal-200 text-xs font-bold">{{ $st }}</span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-gray-400 italic">Belum ada data</span>
                            @endif
                        </div>

                        {{-- 9, 10, 11: Ibadah, Pendapat, PR --}}
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-2">
                                <span class="font-bold text-gray-800 block text-xs border-b border-gray-200 pb-1">9. Dorongan Beribadah:</span>
                                @if(is_array($health['worship_encouraged'] ?? null))
                                    @foreach($health['worship_encouraged'] as $person => $freq)
                                        <div class="flex justify-between text-xs py-0.5">
                                            <span class="text-gray-600">{{ $person }}:</span>
                                            <span class="font-bold text-emerald-800">{{ $freq ?: '-' }}</span>
                                        </div>
                                    @endforeach
                                @else
                                    <span class="font-bold text-gray-700">{{ $health['worship_encouraged'] ?? '-' }}</span>
                                @endif
                            </div>

                            <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-2">
                                <span class="font-bold text-gray-800 block text-xs border-b border-gray-200 pb-1">10. Kesempatan Bersuara / Berpendapat:</span>
                                @if(is_array($health['opinion_encouraged'] ?? null))
                                    @foreach($health['opinion_encouraged'] as $person => $freq)
                                        <div class="flex justify-between text-xs py-0.5">
                                            <span class="text-gray-600">{{ $person }}:</span>
                                            <span class="font-bold text-emerald-800">{{ $freq ?: '-' }}</span>
                                        </div>
                                    @endforeach
                                @else
                                    <span class="font-bold text-gray-700">{{ $health['opinion_encouraged'] ?? '-' }}</span>
                                @endif
                            </div>

                            <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-2">
                                <span class="font-bold text-gray-800 block text-xs border-b border-gray-200 pb-1">11. Membantu Pekerjaan Rumah:</span>
                                @if(is_array($health['chores_encouraged'] ?? null))
                                    @foreach($health['chores_encouraged'] as $person => $freq)
                                        <div class="flex justify-between text-xs py-0.5">
                                            <span class="text-gray-600">{{ $person }}:</span>
                                            <span class="font-bold text-emerald-800">{{ $freq ?: '-' }}</span>
                                        </div>
                                    @endforeach
                                @else
                                    <span class="font-bold text-gray-700">{{ $health['chores_encouraged'] ?? '-' }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ==================== BAGIAN IV: PENDIDIKAN, PEMANFAATAN WAKTU LUANG & BUDAYA ==================== --}}
        <section id="bagian-4" class="scroll-mt-28 bg-white border border-[#EAE5D9] rounded-2xl shadow-sm overflow-hidden">
            <div class="bg-[#FDFCF8] p-5 sm:p-6 border-b border-[#EAE5D9] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 bg-indigo-100 text-indigo-900 font-mono font-black text-sm rounded-xl flex items-center justify-center border border-indigo-300 shadow-2xs">IV</span>
                    <div>
                        <h3 class="font-serif font-bold text-lg sm:text-xl text-gray-900">Bagian IV. Pendidikan, Pemanfaatan Waktu Luang &amp; Kegiatan Budaya</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Klaster IV Konvensi Hak Anak: Lingkungan Sekolah, Literasi Digital, Game Online, &amp; Seni Budaya</p>
                    </div>
                </div>
                <span class="px-3 py-1 bg-indigo-50 text-indigo-800 text-xs font-mono font-bold rounded-full border border-indigo-200 self-start sm:self-auto">Klaster IV</span>
            </div>

            <div class="p-5 sm:p-7 space-y-7 text-xs">
                {{-- SUB-SECTION 4.1: SEKOLAH --}}
                <div>
                    <div class="flex items-center gap-2.5 pb-2.5 border-b border-gray-100 mb-4">
                        <span class="px-2 py-0.5 bg-indigo-100 text-indigo-900 font-mono font-bold text-[11px] rounded-md">4.1</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">4.1 Fasilitas &amp; Lingkungan Belajar Sekolah</h4>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">1. Kenyamanan Belajar di Sekolah:</span>
                            <span class="px-2.5 py-0.5 rounded-full font-bold text-xs {{ ($eduCulture['comfortable_at_school'] ?? '') === 'Ya' ? 'bg-indigo-50 text-indigo-800 border border-indigo-200' : 'bg-rose-50 text-rose-800 border border-rose-200' }}">
                                {{ $eduCulture['comfortable_at_school'] ?? '-' }}
                            </span>
                        </div>

                        <div class="p-3.5 bg-indigo-50/50 border border-indigo-200 rounded-xl space-y-1">
                            <span class="text-indigo-950 font-mono text-[10px] uppercase font-bold block">2. Fasilitas Sekolah yang Paling Perlu Diperbaiki:</span>
                            <span class="font-bold text-indigo-900 text-xs px-2.5 py-0.5 bg-white rounded border border-indigo-200 inline-block">{{ $eduCulture['school_facility_to_improve'] ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                {{-- SUB-SECTION 4.2: GADGET & WAKTU LUANG --}}
                <div class="pt-6 border-t border-gray-100">
                    <div class="flex items-center gap-2.5 pb-2.5 border-b border-gray-100 mb-4">
                        <span class="px-2 py-0.5 bg-indigo-100 text-indigo-900 font-mono font-bold text-[11px] rounded-md">4.2</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">4.2 Penggunaan Gadget, Game Online, &amp; Aktivitas Waktu Luang</h4>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">3. Izin Menggunakan Gadget dari Orang Tua:</span>
                            <span class="px-2.5 py-0.5 rounded-full font-bold text-xs {{ ($eduCulture['gadget_allowed'] ?? '') === 'Ya' ? 'bg-indigo-50 text-indigo-800 border border-indigo-200' : 'bg-gray-100 text-gray-600' }}">
                                {{ $eduCulture['gadget_allowed'] ?? '-' }}
                            </span>
                        </div>

                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">4. Kepemilikan Gadget:</span>
                            <span class="font-bold text-gray-800 text-xs">{{ $eduCulture['gadget_ownership'] ?? '-' }}</span>
                        </div>

                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">6. Aktivitas Sering Dilakukan di Luar Jam Belajar:</span>
                            <span class="font-bold text-gray-800 text-xs">{{ $eduCulture['frequent_leisure_activity'] ?? '-' }}</span>
                        </div>

                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl sm:col-span-2 lg:col-span-3 space-y-1">
                            <span class="text-gray-500 block">7. Tujuan Utama Penggunaan Gadget:</span>
                            <span class="font-bold text-gray-800 text-xs">{{ $eduCulture['gadget_main_usage'] ?? '-' }}</span>
                        </div>

                        {{-- 5. Edukasi Manfaat & Bahaya Gadget --}}
                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl sm:col-span-2 lg:col-span-3 space-y-2">
                            <span class="font-bold text-gray-800 block text-xs border-b border-gray-200 pb-1">5. Edukasi Manfaat &amp; Dampak Negatif Gadget Diberikan oleh:</span>
                            @if(is_array($eduCulture['gadget_impact_explained'] ?? null))
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                    @foreach($eduCulture['gadget_impact_explained'] as $person => $freq)
                                        <div class="flex justify-between items-center p-2 bg-white rounded-lg border border-gray-200">
                                            <span class="text-gray-600 font-medium">{{ $person }}:</span>
                                            <span class="font-bold text-indigo-800">{{ $freq ?: '-' }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span class="font-bold text-gray-700">{{ $eduCulture['gadget_impact_explained'] ?? '-' }}</span>
                            @endif
                        </div>

                        {{-- 8. Genre Game Online --}}
                        @if(!empty($eduCulture['game_genres']))
                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl sm:col-span-2 lg:col-span-3 space-y-2">
                            <span class="text-gray-500 block font-medium">8. Genre Game Online yang Dimainkan:</span>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach((array)$eduCulture['game_genres'] as $gg)
                                    <span class="bg-indigo-50 text-indigo-800 px-3 py-1 rounded-lg border border-indigo-200 text-xs font-bold">{{ $gg }}</span>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- SUB-SECTION 4.3: MINAT BAKAT PEMKAB --}}
                <div class="pt-6 border-t border-gray-100">
                    <div class="flex items-center gap-2.5 pb-2.5 border-b border-gray-100 mb-4">
                        <span class="px-2 py-0.5 bg-indigo-100 text-indigo-900 font-mono font-bold text-[11px] rounded-md">4.3</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">4.3 Fasilitasi Minat &amp; Bakat Anak oleh Pemerintah Daerah</h4>
                    </div>
                    <div class="p-4 bg-indigo-50/50 border border-indigo-200 rounded-xl">
                        <span class="font-bold text-indigo-950 font-mono text-[10px] uppercase block mb-1">9. Kegiatan / Pelatihan yang Diharapkan Difasilitasi Pemkab Blitar:</span>
                        <p class="text-indigo-900 font-bold text-xs sm:text-sm">{{ $eduCulture['gov_activity_desired'] ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- ==================== BAGIAN V: PERLINDUNGAN KHUSUS ==================== --}}
        <section id="bagian-5" class="scroll-mt-28 bg-white border border-[#EAE5D9] rounded-2xl shadow-sm overflow-hidden">
            <div class="bg-[#FDFCF8] p-5 sm:p-6 border-b border-[#EAE5D9] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 bg-rose-100 text-rose-900 font-mono font-black text-sm rounded-xl flex items-center justify-center border border-rose-300 shadow-2xs">V</span>
                    <div>
                        <h3 class="font-serif font-bold text-lg sm:text-xl text-gray-900">Bagian V. Perlindungan Khusus</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Klaster V Konvensi Hak Anak: Rasa Aman, Cyber Safety, Pencegahan Kekerasan, &amp; Penanganan Korban</p>
                    </div>
                </div>
                <span class="px-3 py-1 bg-rose-50 text-rose-800 text-xs font-mono font-bold rounded-full border border-rose-200 self-start sm:self-auto">Klaster V</span>
            </div>

            <div class="p-5 sm:p-7 space-y-7 text-xs">
                {{-- SUB-SECTION 5.1: KEAMANAN LINGKUNGAN & PENGAWASAN DIGITAL --}}
                <div>
                    <div class="flex items-center gap-2.5 pb-2.5 border-b border-gray-100 mb-4">
                        <span class="px-2 py-0.5 bg-rose-100 text-rose-900 font-mono font-bold text-[11px] rounded-md">5.1</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">5.1 Keamanan Lingkungan &amp; Pengawasan Penggunaan Gadget</h4>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">1. Merasa Aman Sehari-hari:</span>
                            <span class="px-2.5 py-0.5 rounded-full font-bold text-xs {{ in_array($specialProt['feel_safe'] ?? '', ['Selalu', 'Sering']) ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-rose-50 text-rose-800 border border-rose-200' }}">
                                {{ $specialProt['feel_safe'] ?? '-' }}
                            </span>
                        </div>

                        <div class="p-3.5 bg-rose-50/60 border border-rose-200 rounded-xl space-y-1">
                            <span class="text-rose-900 font-mono text-[10px] uppercase font-bold block">2. Tempat Paling Sering Merasa Tidak Aman:</span>
                            <span class="font-bold text-rose-900 text-xs">{{ $specialProt['unsafe_place'] ?? '-' }}</span>
                        </div>

                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">3. Aturan Gadget Bersama Orang Tua:</span>
                            <span class="px-2.5 py-0.5 rounded-full font-bold text-xs {{ ($specialProt['has_gadget_rules'] ?? '') === 'Ya' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-gray-100 text-gray-600' }}">
                                {{ $specialProt['has_gadget_rules'] ?? '-' }}
                            </span>
                        </div>

                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-1">
                            <span class="text-gray-500 block">4. Durasi Gadget di Luar Belajar:</span>
                            <span class="font-bold text-gray-800 text-xs">{{ $specialProt['gadget_usage_duration'] ?? '-' }}</span>
                        </div>

                        {{-- 5. Pendampingan Main Gadget --}}
                        <div class="p-3.5 bg-[#FDFCF8] border border-gray-100 rounded-xl sm:col-span-2 lg:col-span-4 space-y-2">
                            <span class="font-bold text-gray-800 block text-xs border-b border-gray-200 pb-1">5. Pendampingan Saat Bermain Gadget oleh:</span>
                            @if(is_array($specialProt['gadget_accompanied'] ?? null))
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                    @foreach($specialProt['gadget_accompanied'] as $person => $freq)
                                        <div class="flex justify-between items-center p-2 bg-white rounded-lg border border-gray-200">
                                            <span class="text-gray-600 font-medium">{{ $person }}:</span>
                                            <span class="font-bold text-rose-800">{{ $freq ?: '-' }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span class="font-bold text-gray-700">{{ $specialProt['gadget_accompanied'] ?? '-' }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- SUB-SECTION 5.2: CYBER SAFETY (MATRIKS 9 PENGALAMAN BERISIKO DI INTERNET) --}}
                <div class="pt-6 border-t border-gray-100">
                    <div class="flex items-center gap-2.5 pb-2.5 border-b border-gray-100 mb-4">
                        <span class="px-2 py-0.5 bg-rose-100 text-rose-900 font-mono font-bold text-[11px] rounded-md">5.2</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">5.2 Pengalaman Selama Menggunakan Internet (Cyber Safety)</h4>
                    </div>

                    @if(!empty($specialProt['internet_experiences']))
                        @if(is_array($specialProt['internet_experiences']) && \\Illuminate\\Support\\Arr::isAssoc($specialProt['internet_experiences']))
                            <div class="overflow-x-auto border border-gray-200 rounded-xl bg-white shadow-2xs">
                                <table class="w-full text-left border-collapse text-xs">
                                    <thead>
                                        <tr class="bg-[#FDFCF8] border-b border-gray-200 text-gray-700 font-bold">
                                            <th class="py-2.5 px-4">Pengalaman Berisiko di Internet</th>
                                            <th class="py-2.5 px-4 text-center w-28">Status Jawaban</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach($specialProt['internet_experiences'] as $exp => $status)
                                            <tr class="hover:bg-gray-50/50 transition-colors {{ $status === 'Ya' ? 'bg-rose-50/40' : '' }}">
                                                <td class="py-2.5 px-4 font-medium text-gray-800 flex items-center gap-2">
                                                    @if($status === 'Ya')
                                                        <span class="w-2 h-2 rounded-full bg-rose-500 shrink-0"></span>
                                                    @else
                                                        <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                                                    @endif
                                                    <span>{{ $exp }}</span>
                                                </td>
                                                <td class="py-2.5 px-4 text-center">
                                                    <span class="px-3 py-1 rounded-full text-xs font-mono font-bold inline-block {{ $status === 'Ya' ? 'bg-rose-100 text-rose-800 border border-rose-300' : ($status === 'Tidak' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-gray-100 text-gray-500') }}">
                                                        {{ $status ?: '-' }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="flex flex-wrap gap-1.5 p-3.5 bg-gray-50 rounded-xl border border-gray-200">
                                @foreach((array)$specialProt['internet_experiences'] as $exp)
                                    <span class="bg-rose-50 text-rose-800 px-3 py-1 rounded-lg border border-rose-200 text-xs font-bold">{{ $exp }}</span>
                                @endforeach
                            </div>
                        @endif
                    @else
                        <div class="p-3.5 bg-gray-50 rounded-xl border border-gray-200 text-gray-400 italic">Data pengalaman internet tidak tersedia</div>
                    @endif
                </div>

                {{-- SUB-SECTION 5.3: KEKERASAN & PERUNDUNGAN --}}
                <div class="pt-6 border-t border-gray-100">
                    <div class="flex items-center gap-2.5 pb-2.5 border-b border-gray-100 mb-4">
                        <span class="px-2 py-0.5 bg-rose-100 text-rose-900 font-mono font-bold text-[11px] rounded-md">5.3</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">5.3 Pengalaman Kekerasan &amp; Perundungan (Bullying)</h4>
                    </div>

                    @php
                        $hasViolence = ($specialProt['experienced_violence'] ?? '') === 'Ya';
                        $phyList = [];
                        if (!empty($specialProt['physical_violence']) && is_array($specialProt['physical_violence'])) {
                            foreach ($specialProt['physical_violence'] as $k => $v) {
                                if ($v === 'Ya' || (!\\Illuminate\\Support\\Arr::isAssoc($specialProt['physical_violence']) && !empty($v))) {
                                    $phyList[] = is_string($k) && \\Illuminate\\Support\\Arr::isAssoc($specialProt['physical_violence']) ? $k : $v;
                                }
                            }
                        }
                        $psyList = [];
                        if (!empty($specialProt['psychological_violence']) && is_array($specialProt['psychological_violence'])) {
                            foreach ($specialProt['psychological_violence'] as $k => $v) {
                                if ($v === 'Ya' || (!\\Illuminate\\Support\\Arr::isAssoc($specialProt['psychological_violence']) && !empty($v))) {
                                    $psyList[] = is_string($k) && \\Illuminate\\Support\\Arr::isAssoc($specialProt['psychological_violence']) ? $k : $v;
                                }
                            }
                        }
                        $vActors = !empty($specialProt['violence_actors']) && is_array($specialProt['violence_actors']) ? $specialProt['violence_actors'] : [];
                        $pActors = !empty($specialProt['psychological_actors']) && is_array($specialProt['psychological_actors']) ? $specialProt['psychological_actors'] : [];
                    @endphp

                    <div class="p-4 rounded-xl border {{ $hasViolence ? 'bg-rose-50/80 border-rose-300' : 'bg-emerald-50/60 border-emerald-200' }} flex items-center justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg flex items-center justify-center font-bold text-sm {{ $hasViolence ? 'bg-rose-600 text-white' : 'bg-emerald-600 text-white' }}">
                                {{ $hasViolence ? '!' : '✓' }}
                            </span>
                            <div>
                                <span class="text-xs font-bold {{ $hasViolence ? 'text-rose-950' : 'text-emerald-950' }} block">Status Pernah Mengalami Perlakuan Salah / Kekerasan (No. 7):</span>
                                <span class="text-xs font-medium {{ $hasViolence ? 'text-rose-800' : 'text-emerald-800' }}">
                                    {{ $hasViolence ? 'Anak menyatakan PERNAH mengalami perlakuan salah / kekerasan' : 'Anak menyatakan TIDAK PERNAH mengalami perlakuan salah / kekerasan' }}
                                </span>
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-mono font-bold {{ $hasViolence ? 'bg-rose-200 text-rose-900 border border-rose-300' : 'bg-emerald-100 text-emerald-900 border border-emerald-300' }}">
                            {{ $specialProt['experienced_violence'] ?? '-' }}
                        </span>
                    </div>

                    @if($hasViolence || !empty($phyList) || !empty($psyList) || !empty($vActors) || !empty($pActors))
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Kekerasan Fisik --}}
                        <div class="p-4 bg-white border border-rose-200 rounded-xl space-y-2 shadow-2xs">
                            <span class="font-bold text-rose-900 block text-xs border-b border-rose-100 pb-1.5">8. Bentuk Kekerasan Fisik Dialami:</span>
                            @if(!empty($phyList))
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($phyList as $item)
                                        <span class="bg-rose-100 text-rose-900 px-2.5 py-1 rounded-lg border border-rose-200 text-xs font-bold">{{ $item }}</span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-gray-400 italic">Tidak ada bentuk fisik yang dicentang</span>
                            @endif
                        </div>

                        {{-- Pelaku Fisik --}}
                        <div class="p-4 bg-white border border-rose-200 rounded-xl space-y-2 shadow-2xs">
                            <span class="font-bold text-rose-900 block text-xs border-b border-rose-100 pb-1.5">9. Pelaku Kekerasan Fisik Terhadap Anak:</span>
                            @if(!empty($vActors))
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($vActors as $act)
                                        <span class="bg-rose-600 text-white px-2.5 py-1 rounded-lg text-xs font-bold">{{ $act }}</span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-gray-400 italic">Tidak ada pelaku fisik yang dipilih</span>
                            @endif
                        </div>

                        {{-- Kekerasan Psikis/Verbal --}}
                        <div class="p-4 bg-white border border-amber-200 rounded-xl space-y-2 shadow-2xs">
                            <span class="font-bold text-amber-900 block text-xs border-b border-amber-100 pb-1.5">10. Bentuk Kekerasan Psikis / Verbal Dialami:</span>
                            @if(!empty($psyList))
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($psyList as $item)
                                        <span class="bg-amber-100 text-amber-900 px-2.5 py-1 rounded-lg border border-amber-200 text-xs font-bold">{{ $item }}</span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-gray-400 italic">Tidak ada bentuk psikis/verbal yang dicentang</span>
                            @endif
                        </div>

                        {{-- Pelaku Psikis --}}
                        <div class="p-4 bg-white border border-amber-200 rounded-xl space-y-2 shadow-2xs">
                            <span class="font-bold text-amber-900 block text-xs border-b border-amber-100 pb-1.5">11. Pelaku Kekerasan Psikis / Verbal Terhadap Anak:</span>
                            @if(!empty($pActors))
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($pActors as $act)
                                        <span class="bg-amber-600 text-white px-2.5 py-1 rounded-lg text-xs font-bold">{{ $act }}</span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-gray-400 italic">Tidak ada pelaku psikis/verbal yang dipilih</span>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>

                {{-- SUB-SECTION 5.4: SITUASI KHUSUS & MEKANISME PENGADUAN --}}
                <div class="pt-6 border-t border-gray-100">
                    <div class="flex items-center gap-2.5 pb-2.5 border-b border-gray-100 mb-4">
                        <span class="px-2 py-0.5 bg-rose-100 text-rose-900 font-mono font-bold text-[11px] rounded-md">5.4</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">5.4 Situasi Khusus &amp; Mekanisme Tempat Meminta Bantuan</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-4 bg-[#FDFCF8] border border-gray-100 rounded-xl space-y-2">
                            <span class="font-bold text-gray-700 block text-xs">12. Situasi Khusus yang Dialami Saat Ini:</span>
                            <div class="font-bold text-gray-900 text-sm">{{ $specialProt['current_situation'] ?? '-' }}</div>
                            @if(!empty($specialProt['current_situation_custom']))
                                <div class="p-2 bg-amber-50 rounded-lg border border-amber-200 text-amber-900 text-xs italic">
                                    &ldquo;{{ $specialProt['current_situation_custom'] }}&rdquo;
                                </div>
                            @endif
                        </div>

                        <div class="p-4 bg-emerald-50/60 border border-emerald-200 rounded-xl space-y-2">
                            <span class="font-bold text-emerald-950 block text-xs">13. Tempat / Pihak Pertama Tempat Meminta Bantuan:</span>
                            <div class="font-bold text-[#1E715B] text-base">{{ $specialProt['report_to'] ?? '-' }}</div>
                            <p class="text-[11px] text-emerald-800/80">Pihak yang menjadi rujukan kepercayaan anak ketika menghadapi masalah darurat.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ==================== SUARA / ASPIRASI ANAK KABUPATEN BLITAR ==================== --}}
        @if(!empty($wishText))
        <section id="aspirasi" class="scroll-mt-28 bg-gradient-to-br from-amber-50 to-orange-50/40 border-2 border-amber-300 rounded-2xl p-6 sm:p-8 shadow-sm">
            <div class="flex items-center justify-between gap-3 mb-4 pb-3 border-b border-amber-200/80">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-amber-200 text-amber-900 flex items-center justify-center font-bold text-base shadow-2xs">★</span>
                    <h4 class="font-serif font-bold text-lg sm:text-xl text-amber-950">Suara &amp; Harapan Anak untuk Kabupaten Blitar</h4>
                </div>
                <button type="button" onclick="navigator.clipboard.writeText('{{ addslashes($wishText) }}'); Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Teks aspirasi berhasil disalin', showConfirmButton: false, timer: 2000 });" class="px-3 py-1 bg-white border border-amber-300 rounded-lg text-xs font-bold text-amber-900 hover:bg-amber-100 transition flex items-center gap-1.5 shadow-2xs cursor-pointer">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                    <span>Salin Aspirasi</span>
                </button>
            </div>
            <div class="bg-white/95 p-5 sm:p-6 rounded-xl border border-amber-200 shadow-2xs">
                <p class="text-base sm:text-lg font-serif italic text-gray-900 leading-relaxed">
                    &ldquo;{{ $wishText }}&rdquo;
                </p>
                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500 font-mono">
                    <span>Penulis: {{ $respondent->name }} ({{ $age ? $age . ' Th' : '-' }})</span>
                    <span>Kec. {{ $respondent->district->name ?? '-' }}</span>
                </div>
            </div>
        </section>
        @endif
    </div>
</x-admin-layout>
"""

# Write to respondents/show.blade.php
resp_file = "d:/KodingProject/Project-Kuisioner-Kab-Blitar/resources/views/admin/respondents/show.blade.php"
with open(resp_file, "w", encoding="utf-8") as f:
    f.write(content)

# Write to aspirations/show.blade.php
aspi_file = "d:/KodingProject/Project-Kuisioner-Kab-Blitar/resources/views/admin/aspirations/show.blade.php"
with open(aspi_file, "w", encoding="utf-8") as f:
    f.write(content)

print("Files updated with scrolling fix and clear guide banner!")
