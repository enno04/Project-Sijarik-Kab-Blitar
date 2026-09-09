<x-admin-layout title="Detail Responden & Aspirasi">
        <style>
        @media print {
            body {
                background-color: #ffffff !important;
                color: #111827 !important;
            }
            .print\:hidden {
                display: none !important;
            }
            section {
                break-inside: avoid;
                box-shadow: none !important;
                border-color: #cbd5e1 !important;
                margin-bottom: 1.5rem !important;
            }
            /* Force expand all accordion sections when printing / saving PDF */
            [x-show] {
                display: block !important;
                height: auto !important;
                opacity: 1 !important;
                visibility: visible !important;
            }
            mark.search-highlight {
                background: transparent !important;
                color: inherit !important;
                box-shadow: none !important;
                font-weight: inherit !important;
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
                <span>Waktu Pengisian: <strong class="text-gray-700 font-sans">{{ optional($respondent->created_at)->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB</strong></span>
            </div>
        </div>

        <div class="flex items-center gap-2.5">
            <button onclick="window.print()" type="button" class="px-3.5 py-2.5 bg-white border border-[#EAE5D9] rounded-xl text-xs font-bold text-gray-700 hover:bg-gray-50 hover:border-gray-400 transition-all flex items-center gap-2 shadow-2xs cursor-pointer active:scale-95">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg>
                <span>Cetak / Simpan PDF</span>
            </button>
            @if(auth()->user()?->hasRole('Super Admin'))
            <a href="{{ route('admin.respondents.edit', $respondent) }}" class="px-3.5 py-2.5 bg-emerald-50 border border-emerald-200 rounded-xl text-xs font-bold text-[#1E715B] hover:bg-emerald-100 transition-all flex items-center gap-2 shadow-2xs cursor-pointer active:scale-95">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                <span>Edit Data</span>
            </a>
            <form action="{{ request()->routeIs('admin.aspirations.*') ? route('admin.aspirations.destroy', $respondent->aspiration) : route('admin.respondents.destroy', $respondent) }}" method="POST" class="inline delete-form" data-title="Hapus Data Responden?" data-confirm="Apakah Anda yakin ingin menghapus data responden <strong>{{ $respondent->name }}</strong>?<br><span class='text-xs text-rose-600 mt-1.5 block'>Tindakan ini permanen. Seluruh data kuesioner dan aspirasi terkait akan dihapus dari sistem.</span>">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3.5 py-2.5 bg-rose-50 border border-rose-200 rounded-xl text-xs font-bold text-rose-700 hover:bg-rose-100 transition-all flex items-center gap-2 shadow-2xs cursor-pointer active:scale-95">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                    <span>Hapus Data</span>
                </button>
            </form>
            @endif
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
        $age = $respondent->age ?? (!empty($respondent->dob) ? \Carbon\Carbon::parse($respondent->dob)->age : null);
        $wishText = $specialProt['wishes'] ?? $aspiration->additional_notes ?? null;
    @endphp


    {{-- ==================== MODERN IN-PAGE SEARCH & FLOATING DOCK ==================== --}}
    <div x-data="respondentDetailHandler()" class="w-full relative">
    {{-- FLOATING QUICK JUMP & SEARCH DOCK --}}
    <div class="sticky top-0 z-30 mb-6 pt-1 pb-2 bg-[#FDFCF8]/95 backdrop-blur-md print:hidden">
        <div class="bg-white/95 backdrop-blur-md border border-[#EAE5D9] rounded-2xl p-2.5 sm:p-3.5 shadow-md shadow-black/5 space-y-2.5">
            {{-- BARIS 1: INPUT SEARCH STABILO + KONTROL BUKA / TUTUP SEMUA --}}
            <div class="flex flex-col sm:flex-row items-center justify-center gap-2.5 sm:gap-3">
                {{-- Kotak Pencarian --}}
                <div class="relative w-full sm:w-[380px] md:w-[420px] max-w-full flex items-center gap-1.5">
                    <div class="relative w-full">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-4 h-4 text-[#1E715B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        </div>
                        <input id="inpage-search-input"
                               type="text" 
                               x-model="searchQuery" 
                               @input="handleSearchInput()" 
                               @keydown.enter.prevent="if ($event.shiftKey) { prevMatch() } else { nextMatch() }"
                               @keydown.escape="clearSearch()"
                               placeholder="Cari di halaman ini..." 
                               class="w-full pl-9 pr-24 py-2 text-xs bg-[#FDFCF8] border border-[#EAE5D9] rounded-xl focus:outline-none focus:border-[#1E715B] focus:ring-2 focus:ring-[#1E715B]/15 text-gray-800 placeholder-gray-400 transition-all font-sans">
                        
                        {{-- Counter & Clear Button inside input --}}
                        <div class="absolute inset-y-0 right-0 pr-2 flex items-center gap-1.5">
                            <template x-if="searchQuery.trim().length >= 2">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-mono font-bold transition-all"
                                      :class="matchCount > 0 ? 'bg-amber-100 text-amber-900 border border-amber-300' : 'bg-gray-100 text-gray-500 border border-gray-200'"
                                      x-text="matchCount > 0 ? (currentMatchIndex + ' / ' + matchCount) : '0 hasil'"></span>
                            </template>
                            <button type="button" 
                                    x-show="searchQuery.trim().length > 0" 
                                    @click="clearSearch()" 
                                    class="p-1 text-gray-400 hover:text-gray-700 hover:bg-gray-100 rounded-md transition cursor-pointer" 
                                    title="Bersihkan Pencarian (Esc)">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            </button>
                        </div>
                    </div>

                    {{-- Tombol Navigasi Prev/Next Match --}}
                    <div class="flex items-center gap-1 shrink-0" x-show="matchCount > 0" x-transition>
                        <button type="button" 
                                @click="prevMatch()" 
                                title="Temuan Sebelumnya (Shift + Enter)" 
                                class="p-2 bg-[#FDFCF8] hover:bg-gray-100 text-gray-700 border border-[#EAE5D9] rounded-xl transition active:scale-95 cursor-pointer shadow-2xs">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="18 15 12 9 6 15"/></svg>
                        </button>
                        <button type="button" 
                                @click="nextMatch()" 
                                title="Temuan Selanjutnya (Enter)" 
                                class="p-2 bg-[#FDFCF8] hover:bg-gray-100 text-gray-700 border border-[#EAE5D9] rounded-xl transition active:scale-95 cursor-pointer shadow-2xs">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                        </button>
                    </div>
                </div>

                {{-- Kontrol Buka/Tutup Semua Accordion --}}
                <div class="flex items-center justify-center gap-2 shrink-0 w-full sm:w-auto">
                    <button type="button" 
                            @click="expandAll()" 
                            class="px-3 py-2 bg-[#FDFCF8] hover:bg-emerald-50 hover:text-[#1E715B] hover:border-emerald-300 text-gray-700 border border-[#EAE5D9] rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-2xs cursor-pointer active:scale-95">
                        <svg class="w-3.5 h-3.5 text-[#1E715B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="7 13 12 18 17 13"/><polyline points="7 6 12 11 17 6"/></svg>
                        <span>Buka Semua Klaster</span>
                    </button>
                    <button type="button" 
                            @click="collapseAll()" 
                            class="px-3 py-2 bg-[#FDFCF8] hover:bg-rose-50 hover:text-rose-700 hover:border-rose-300 text-gray-700 border border-[#EAE5D9] rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-2xs cursor-pointer active:scale-95">
                        <svg class="w-3.5 h-3.5 text-rose-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="17 11 12 6 7 11"/><polyline points="17 18 12 13 7 18"/></svg>
                        <span>Tutup Semua Klaster</span>
                    </button>
                </div>
            </div>

            {{-- BARIS 2: SEGMENTED QUICK JUMP TABS --}}
            <div class="pt-1.5 border-t border-gray-100 w-full overflow-x-auto no-scrollbar scroll-smooth flex">
                <div class="flex items-center gap-1.5 mx-auto w-fit py-0.5 px-0.5 shrink-0">
                    <div class="hidden lg:flex items-center gap-1.5 pl-2.5 pr-2 py-1 bg-[#1E715B]/10 border border-[#1E715B]/20 rounded-xl text-[11px] font-mono font-bold text-[#1E715B] shrink-0">
                        <svg class="w-3.5 h-3.5 text-[#1E715B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                        <span>LOMPAT KE:</span>
                    </div>

                    {{-- 1. Profil --}}
                    <button type="button" @click="scrollTo('profil')" title="Klik untuk melompat ke Profil Responden"
                            :class="activeSection === 'profil' ? 'bg-[#1E715B] text-white shadow-xs font-bold border-[#1E715B]' : 'bg-white text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 border-gray-200'"
                            class="px-3 py-1.5 text-xs rounded-xl border transition-all flex items-center gap-1.5 shrink-0 cursor-pointer active:scale-95">
                        <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <span>Profil</span>
                    </button>

                    {{-- 2. Hak Sipil --}}
                    <button type="button" @click="scrollTo('bagian-1')" title="Klik untuk melompat ke Bagian I. Hak Sipil & Kebebasan"
                            :class="activeSection === 'bagian-1' ? 'bg-sky-600 text-white shadow-xs font-bold border-sky-600 ring-2 ring-sky-200' : 'bg-white text-sky-900 hover:bg-sky-50 hover:text-sky-700 border-sky-200'"
                            class="px-3 py-1.5 text-xs rounded-xl border transition-all flex items-center gap-1.5 shrink-0 cursor-pointer active:scale-95">
                        <span class="w-4 h-4 rounded-md text-[10px] font-mono font-bold flex items-center justify-center shrink-0"
                              :class="activeSection === 'bagian-1' ? 'bg-white/25 text-white' : 'bg-sky-100 text-sky-800'">I</span>
                        <span>Hak Sipil</span>
                    </button>

                    {{-- 3. Keluarga --}}
                    <button type="button" @click="scrollTo('bagian-2')" title="Klik untuk melompat ke Bagian II. Lingkungan Keluarga"
                            :class="activeSection === 'bagian-2' ? 'bg-amber-600 text-white shadow-xs font-bold border-amber-600 ring-2 ring-amber-200' : 'bg-white text-amber-900 hover:bg-amber-50 hover:text-amber-800 border-amber-200'"
                            class="px-3 py-1.5 text-xs rounded-xl border transition-all flex items-center gap-1.5 shrink-0 cursor-pointer active:scale-95">
                        <span class="w-4 h-4 rounded-md text-[10px] font-mono font-bold flex items-center justify-center shrink-0"
                              :class="activeSection === 'bagian-2' ? 'bg-white/25 text-white' : 'bg-amber-100 text-amber-900'">II</span>
                        <span>Keluarga</span>
                    </button>

                    {{-- 4. Kesehatan --}}
                    <button type="button" @click="scrollTo('bagian-3')" title="Klik untuk melompat ke Bagian III. Kesehatan Dasar"
                            :class="activeSection === 'bagian-3' ? 'bg-emerald-600 text-white shadow-xs font-bold border-emerald-600 ring-2 ring-emerald-200' : 'bg-white text-emerald-900 hover:bg-emerald-50 hover:text-emerald-800 border-emerald-200'"
                            class="px-3 py-1.5 text-xs rounded-xl border transition-all flex items-center gap-1.5 shrink-0 cursor-pointer active:scale-95">
                        <span class="w-4 h-4 rounded-md text-[10px] font-mono font-bold flex items-center justify-center shrink-0"
                              :class="activeSection === 'bagian-3' ? 'bg-white/25 text-white' : 'bg-emerald-100 text-emerald-900'">III</span>
                        <span>Kesehatan</span>
                    </button>

                    {{-- 5. Pendidikan --}}
                    <button type="button" @click="scrollTo('bagian-4')" title="Klik untuk melompat ke Bagian IV. Pendidikan & Budaya"
                            :class="activeSection === 'bagian-4' ? 'bg-indigo-600 text-white shadow-xs font-bold border-indigo-600 ring-2 ring-indigo-200' : 'bg-white text-indigo-900 hover:bg-indigo-50 hover:text-indigo-800 border-indigo-200'"
                            class="px-3 py-1.5 text-xs rounded-xl border transition-all flex items-center gap-1.5 shrink-0 cursor-pointer active:scale-95">
                        <span class="w-4 h-4 rounded-md text-[10px] font-mono font-bold flex items-center justify-center shrink-0"
                              :class="activeSection === 'bagian-4' ? 'bg-white/25 text-white' : 'bg-indigo-100 text-indigo-900'">IV</span>
                        <span>Pendidikan</span>
                    </button>

                    {{-- 6. Perlindungan Khusus --}}
                    <button type="button" @click="scrollTo('bagian-5')" title="Klik untuk melompat ke Bagian V. Perlindungan Khusus"
                            :class="activeSection === 'bagian-5' ? 'bg-rose-600 text-white shadow-xs font-bold border-rose-600 ring-2 ring-rose-200' : 'bg-white text-rose-900 hover:bg-rose-50 hover:text-rose-800 border-rose-200'"
                            class="px-3 py-1.5 text-xs rounded-xl border transition-all flex items-center gap-1.5 shrink-0 cursor-pointer active:scale-95">
                        <span class="w-4 h-4 rounded-md text-[10px] font-mono font-bold flex items-center justify-center shrink-0"
                              :class="activeSection === 'bagian-5' ? 'bg-white/25 text-white' : 'bg-rose-100 text-rose-900'">V</span>
                        <span>Perlindungan Khusus</span>
                    </button>

                    {{-- 7. Suara Anak (Aspirasi) --}}
                    @if(!empty($wishText))
                    <button type="button" @click="scrollTo('aspirasi')" title="Klik untuk melompat ke Suara & Harapan Anak"
                            :class="activeSection === 'aspirasi' 
                                ? 'bg-amber-500 text-amber-950 shadow-xs font-bold border-amber-600 ring-2 ring-amber-300' 
                                : 'bg-amber-50 text-amber-900 hover:bg-amber-100 border-amber-200'"
                            class="px-3 py-1.5 text-xs rounded-xl border transition-all flex items-center gap-1.5 shrink-0 cursor-pointer font-bold active:scale-95">
                        <svg class="w-3.5 h-3.5 text-amber-600 shrink-0" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <span>Suara Anak</span>
                    </button>
                    @endif

                    {{-- Button Back to Top --}}
                    <button type="button" @click="scrollToTop()" title="Kembali ke Bagian Paling Atas"
                            class="flex items-center justify-center w-8 h-8 rounded-xl bg-[#FDFCF8] hover:bg-gray-100 text-gray-700 border border-[#EAE5D9] transition-all shrink-0 cursor-pointer active:scale-90 shadow-2xs ml-1">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m18 15-6-6-6 6"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>


    {{-- WRAPPER KONTEN UNTUK PENCARIAN TEKS & HIGHLIGHTER --}}
    <div id="respondent-content-area" class="space-y-8">
        <section id="profil" class="scroll-mt-28 bg-gradient-to-b from-white via-white to-emerald-50/20 border border-emerald-200/80 rounded-2xl p-5 sm:p-7 shadow-sm transition-all">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5 pb-6 border-b border-gray-100">
                <div class="flex items-start sm:items-center gap-4">
                    @php
                        $isFemale = in_array($respondent->gender, ['Perempuan', 'P']);
                        $genderLabel = $isFemale ? 'Perempuan' : (in_array($respondent->gender, ['Laki-laki', 'L']) ? 'Laki-laki' : ($respondent->gender ?? 'Tidak Disebutkan'));
                    @endphp
                    <div class="w-16 h-16 rounded-2xl {{ $isFemale ? 'bg-pink-600 ring-pink-100' : 'bg-[#1E715B] ring-emerald-100' }} text-white flex items-center justify-center font-bold text-2xl font-mono shadow-sm shrink-0 ring-4">
                        {{ strtoupper(substr($respondent->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <h3 class="text-xl sm:text-2xl font-bold font-serif text-[#1C1917] tracking-tight">{{ $respondent->name }}</h3>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-mono font-bold inline-flex items-center gap-1
                                {{ $isFemale ? 'bg-pink-50 text-pink-700 border border-pink-200' : 'bg-sky-50 text-sky-700 border border-sky-200' }}">
                                <span>{{ $isFemale ? '♀' : '♂' }}</span>
                                <span>{{ $genderLabel }}</span>
                            </span>
                        </div>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-gray-500 font-mono">
                            <span class="text-gray-800 font-bold font-sans bg-gray-100 px-2 py-0.5 rounded">{{ is_numeric($age) ? $age . ' Tahun' : '-' }}</span>
                            <span>&bull;</span>
                            <span>Lahir: {{ !empty($respondent->dob) ? \Carbon\Carbon::parse($respondent->dob)->translatedFormat('d F Y') : '-' }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-[#FDFCF8] text-gray-800 border border-[#EAE5D9] shadow-2xs">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#1E715B" stroke-width="2.5"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        <span>Kec. {{ $respondent->district->name ?? '-' }}, Desa/Kel. {{ $respondent->village->name ?? '-' }}</span>
                    </span>
                    @php
                        $badgeEdu = strtolower(trim($respondent->education_status ?? ''));
                        $badgeIsSchool = str_contains($badgeEdu, 'bersekolah') && !str_contains($badgeEdu, 'belum');
                        $badgeIsDrop = str_contains($badgeEdu, 'putus');
                    @endphp
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold font-mono
                        {{ $badgeIsSchool ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : ($badgeIsDrop ? 'bg-rose-50 text-rose-800 border border-rose-200' : 'bg-amber-50 text-amber-800 border border-amber-200') }}">
                        <span class="w-2 h-2 rounded-full {{ $badgeIsSchool ? 'bg-emerald-500' : ($badgeIsDrop ? 'bg-rose-500' : 'bg-amber-500') }}"></span>
                        <span>{{ $respondent->education_status ?? 'Status Pendidikan -' }}</span>
                    </span>
                                    
                </div>
            </div>

            {{-- Informasi Data Diri & Demografi Responden --}}
            <div class="mt-6">
                <div class="text-[11px] font-mono font-bold text-gray-400 uppercase tracking-wider mb-3">Informasi Demografi &amp; Data Diri</div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                    <div class="p-3.5 bg-[#FDFCF8] border border-[#EAE5D9] rounded-xl shadow-2xs">
                        <div class="text-gray-400 font-mono text-[10px] uppercase font-bold">Usia Responden</div>
                        <div class="font-bold text-[#1E715B] text-sm sm:text-base mt-1">{{ is_numeric($age) ? $age . ' Tahun' : '-' }}</div>
                    </div>
                    <div class="p-3.5 bg-[#FDFCF8] border border-[#EAE5D9] rounded-xl shadow-2xs">
                        <div class="text-gray-400 font-mono text-[10px] uppercase font-bold">Tanggal Lahir</div>
                        <div class="font-bold text-gray-800 text-xs sm:text-sm mt-1">{{ !empty($respondent->dob) ? \Carbon\Carbon::parse($respondent->dob)->translatedFormat('d F Y') : '-' }}</div>
                    </div>
                    <div class="p-3.5 bg-[#FDFCF8] border border-[#EAE5D9] rounded-xl shadow-2xs">
                        <div class="text-gray-400 font-mono text-[10px] uppercase font-bold">Jenis Kelamin</div>
                        <div class="font-bold text-gray-800 text-xs sm:text-sm mt-1">{{ $genderLabel }}</div>
                    </div>
                    <div class="p-3.5 bg-[#FDFCF8] border border-[#EAE5D9] rounded-xl shadow-2xs">
                        <div class="text-gray-400 font-mono text-[10px] uppercase font-bold">Wilayah Domisili</div>
                        <div class="font-bold text-gray-800 text-xs sm:text-sm mt-1 truncate" title="{{ $respondent->village->name ?? '-' }}, Kec. {{ $respondent->district->name ?? '-' }}">
                            {{ $respondent->village->name ?? '-' }}, Kec. {{ $respondent->district->name ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>

            
                {{-- Detail Riwayat Pendidikan --}}
            <div class="mt-6">
                <div class="text-[11px] font-mono font-bold text-gray-400 uppercase tracking-wider mb-3">Informasi Status &amp; Riwayat Pendidikan</div>
                
                @if(strtolower(trim($respondent->education_status)) === 'putus sekolah')
                    {{-- JIKA PUTUS SEKOLAH --}}
                    <div class="space-y-3">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                            <div class="p-3.5 bg-rose-50/70 border border-rose-200 rounded-xl">
                                <div class="text-rose-900/70 font-mono text-[10px] uppercase font-bold">Status Pendidikan</div>
                                <div class="font-bold text-rose-800 text-sm mt-1 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                    <span>Putus Sekolah</span>
                                </div>
                            </div>
                            <div class="p-3.5 bg-[#FDFCF8] border border-[#EAE5D9] rounded-xl">
                                <div class="text-gray-400 font-mono text-[10px] uppercase font-bold">Jenjang Terakhir Yang Pernah Ditempuh</div>
                                <div class="font-bold text-gray-800 text-sm mt-1">{{ !empty($respondent->last_level) ? $respondent->last_level : ($aspiration->education_and_culture['profile_status']['last_level'] ?? '-') }}</div>
                            </div>
                            <div class="p-3.5 bg-[#FDFCF8] border border-[#EAE5D9] rounded-xl">
                                <div class="text-gray-400 font-mono text-[10px] uppercase font-bold">Tingkat / Kelas Terakhir</div>
                                <div class="font-bold text-gray-800 text-sm mt-1">{{ !empty($respondent->last_grade) ? $respondent->last_grade : ($aspiration->education_and_culture['profile_status']['last_class'] ?? '-') }}</div>
                            </div>
                        </div>

                        @php
                            $reasonDropout = !empty($respondent->reason_dropout) ? $respondent->reason_dropout : ($aspiration->education_and_culture['profile_status']['reason_dropout'] ?? null);
                        @endphp
                        @if(!empty($reasonDropout))
                        <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-xs flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3 shadow-2xs">
                            <span class="px-2.5 py-1 bg-rose-200 text-rose-900 font-mono font-bold rounded-md text-[10px] uppercase shrink-0 w-fit">Alasan Berhenti Sekolah</span>
                            <div class="text-rose-900 font-medium text-xs sm:text-sm leading-relaxed">
                                &ldquo;{{ $reasonDropout }}&rdquo;
                            </div>
                        </div>
                        @endif
                    </div>

                @elseif(strtolower(trim($respondent->education_status)) === 'belum pernah bersekolah')
                    {{-- JIKA BELUM PERNAH BERSEKOLAH --}}
                    <div class="space-y-3">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                            <div class="p-3.5 bg-amber-50/70 border border-amber-200 rounded-xl">
                                <div class="text-amber-900/70 font-mono text-[10px] uppercase font-bold">Status Pendidikan</div>
                                <div class="font-bold text-amber-800 text-sm mt-1 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                    <span>Belum Pernah Bersekolah</span>
                                </div>
                            </div>
                            <div class="p-3.5 bg-[#FDFCF8] border border-[#EAE5D9] rounded-xl sm:col-span-2">
                                <div class="text-amber-900/70 font-mono text-[10px] uppercase font-bold mb-1">Alasan Belum Pernah Bersekolah</div>
                                <div class="font-bold text-amber-900 text-xs sm:text-sm leading-relaxed">
                                    &ldquo;{{ !empty($respondent->reason_never_school) ? $respondent->reason_never_school : ($aspiration->education_and_culture['profile_status']['reason_never_school'] ?? '-') }}&rdquo;
                                </div>
                            </div>
                        </div>
                    </div>

                @else
                    {{-- JIKA MASIH BERSEKOLAH --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                        <div class="p-3.5 bg-emerald-50/50 border border-emerald-200 rounded-xl">
                            <div class="text-emerald-900/70 font-mono text-[10px] uppercase font-bold">Status / Jalur</div>
                            <div class="font-bold text-emerald-800 text-sm mt-1 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                <span>{{ !empty($respondent->education_type) ? $respondent->education_type : ($aspiration->education_and_culture['profile_status']['education_type'] ?? 'Bersekolah') }}</span>
                            </div>
                        </div>
                        <div class="p-3.5 bg-[#FDFCF8] border border-[#EAE5D9] rounded-xl">
                            <div class="text-gray-400 font-mono text-[10px] uppercase font-bold">Jenjang / Program</div>
                            <div class="font-bold text-gray-800 text-sm mt-1">
                                {{ !empty($respondent->formal_level) ? $respondent->formal_level : (!empty($respondent->non_formal_level) ? $respondent->non_formal_level : ($aspiration->education_and_culture['profile_status']['formal_level'] ?? ($aspiration->education_and_culture['profile_status']['equality_program'] ?? '-'))) }}
                            </div>
                        </div>
                        @php
                            $schoolName = !empty($respondent->school_name) 
                                ? $respondent->school_name 
                                : ($aspiration->education_and_culture['profile_status']['school_name'] ?? null);
                        @endphp
                        <div class="p-3.5 bg-[#FDFCF8] border border-[#EAE5D9] rounded-xl sm:col-span-2">
                            <div class="text-gray-400 font-mono text-[10px] uppercase font-bold">Nama Sekolah / Lembaga</div>
                            <div class="font-bold text-gray-800 text-sm mt-1 truncate" title="{{ $schoolName ?? '-' }}">
                                {{ !empty($schoolName) ? $schoolName : 'Tidak disebutkan' }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            
        </section>

        {{-- ==================== BAGIAN I. HAK SIPIL DAN KEBEBASAN ==================== --}}
        <section id="bagian-1" class="scroll-mt-28 bg-white border border-sky-200 rounded-2xl shadow-sm overflow-hidden transition-all">
            <div @click="toggleSection('bagian-1')" 
                 class="w-full text-left bg-gradient-to-r from-sky-50 via-sky-50/40 to-white hover:from-sky-100/70 hover:to-sky-50/50 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition-colors cursor-pointer select-none"
                 :class="sectionsOpen['bagian-1'] ? 'border-b border-sky-200' : ''">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 bg-sky-100 text-sky-800 font-mono font-bold text-sm rounded-xl flex items-center justify-center border border-sky-300 shadow-2xs shrink-0">I</span>
                    <div>
                        <h3 class="font-serif font-bold text-base sm:text-lg text-sky-950">Bagian I. Hak Sipil dan Kebebasan</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Klaster I Konvensi Hak Anak: Identitas, Kebebasan Berserikat, dan Akses Informasi</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 self-start sm:self-auto shrink-0">
                    <span class="px-2.5 py-1 bg-sky-100 text-sky-800 text-xs font-mono font-bold rounded-lg border border-sky-200">Klaster I</span>
                    <div class="flex items-center gap-1 text-xs font-bold text-sky-800 bg-white/80 px-2.5 py-1 rounded-lg border border-sky-200 shadow-2xs">
                        <span x-text="sectionsOpen['bagian-1'] ? 'Tutup' : 'Buka'"></span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="sectionsOpen['bagian-1'] ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </div>
                </div>
            </div>

            <div x-show="sectionsOpen['bagian-1']" x-collapse>
                <div class="p-5 sm:p-7 space-y-7 text-xs">
                {{-- SUB-SECTION 1.1: HAK IDENTITAS ANAK --}}
                <div>
                    <div class="flex items-center gap-2.5 pb-2.5 border-b border-gray-100 mb-4">
                        <span class="px-2 py-0.5 bg-[#1E715B]/10 text-[#1E715B] font-mono font-bold text-[11px] rounded-md">1.1</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">Hak Identitas Anak</h4>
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
                        <span class="px-2 py-0.5 bg-[#1E715B]/10 text-[#1E715B] font-mono font-bold text-[11px] rounded-md">1.2</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">Partisipasi Anak &amp; Aspirasi Pembangunan Daerah</h4>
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
                        <span class="px-2 py-0.5 bg-[#1E715B]/10 text-[#1E715B] font-mono font-bold text-[11px] rounded-md border border-[#1E715B]/20">1.3</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">Aksesibilitas Fasilitas Publik &amp; Informasi Layak Anak</h4>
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
            </div>
        </section>

        {{-- ==================== BAGIAN II. LINGKUNGAN KELUARGA DAN PENGASUHAN ALTERNATIF ==================== --}}
        <section id="bagian-2" class="scroll-mt-28 bg-white border border-amber-200 rounded-2xl shadow-sm overflow-hidden transition-all">
            <div @click="toggleSection('bagian-2')" 
                 class="w-full text-left bg-gradient-to-r from-amber-50 via-amber-50/40 to-white hover:from-amber-100/70 hover:to-amber-50/50 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition-colors cursor-pointer select-none"
                 :class="sectionsOpen['bagian-2'] ? 'border-b border-amber-200' : ''">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 bg-amber-100 text-amber-900 font-mono font-bold text-sm rounded-xl flex items-center justify-center border border-amber-300 shadow-2xs shrink-0">II</span>
                    <div>
                        <h3 class="font-serif font-bold text-base sm:text-lg text-amber-950">Bagian II. Lingkungan Keluarga dan Pengasuhan Alternatif</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Klaster II Konvensi Hak Anak: Pola Asuh, Pengasuhan Keluarga, &amp; Pencegahan Perkawinan Anak</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 self-start sm:self-auto shrink-0">
                    <span class="px-2.5 py-1 bg-amber-100 text-amber-900 text-xs font-mono font-bold rounded-lg border border-amber-200">Klaster II</span>
                    <div class="flex items-center gap-1 text-xs font-bold text-sky-800 bg-white/80 px-2.5 py-1 rounded-lg border border-sky-200 shadow-2xs">
                        <span x-text="sectionsOpen['bagian-2'] ? 'Tutup' : 'Buka'"></span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="sectionsOpen['bagian-2'] ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </div>
                </div>
            </div>

            <div x-show="sectionsOpen['bagian-2']" x-collapse>
                <div class="p-5 sm:p-7 space-y-7 text-xs">
                {{-- SUB-SECTION 2.1: PENGASUHAN KELUARGA --}}
                <div>
                    <div class="flex items-center gap-2.5 pb-2.5 border-b border-gray-100 mb-4">
                        <span class="px-2 py-0.5 bg-[#1E715B]/10 text-[#1E715B] font-mono font-bold text-[11px] rounded-md">2.1</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">Pengasuhan Keluarga &amp; Kesejahteraan Emosional Anak</h4>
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
                        <span class="px-2 py-0.5 bg-[#1E715B]/10 text-[#1E715B] font-mono font-bold text-[11px] rounded-md">2.2</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">Pencegahan Perkawinan Anak &amp; Peran Pelopor Pelapor (2P)</h4>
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
                        <span class="px-2 py-0.5 bg-[#1E715B]/10 text-[#1E715B] font-mono font-bold text-[11px] rounded-md">2.3</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">Ruang Publik &amp; Transportasi Ramah Anak Menuju Sekolah</h4>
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
            </div>
        </section>

        {{-- ==================== BAGIAN III. KESEHATAN DASAR DAN KESEJAHTERAAN ==================== --}}
        <section id="bagian-3" class="scroll-mt-28 bg-white border border-emerald-200 rounded-2xl shadow-sm overflow-hidden transition-all">
            <div @click="toggleSection('bagian-3')" 
                 class="w-full text-left bg-gradient-to-r from-emerald-50 via-emerald-50/40 to-white hover:from-emerald-100/70 hover:to-emerald-50/50 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition-colors cursor-pointer select-none"
                 :class="sectionsOpen['bagian-3'] ? 'border-b border-emerald-200' : ''">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 bg-emerald-100 text-emerald-900 font-mono font-bold text-sm rounded-xl flex items-center justify-center border border-emerald-300 shadow-2xs shrink-0">III</span>
                    <div>
                        <h3 class="font-serif font-bold text-base sm:text-lg text-emerald-950">Bagian III. Kesehatan Dasar dan Kesejahteraan</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Klaster III Konvensi Hak Anak: Akses Layanan Medis, Kebiasaan Sehat, &amp; Dukungan Keluarga</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 self-start sm:self-auto shrink-0">
                    <span class="px-2.5 py-1 bg-emerald-100 text-emerald-900 text-xs font-mono font-bold rounded-lg border border-emerald-200">Klaster III</span>
                    <div class="flex items-center gap-1 text-xs font-bold text-sky-800 bg-white/80 px-2.5 py-1 rounded-lg border border-sky-200 shadow-2xs">
                        <span x-text="sectionsOpen['bagian-3'] ? 'Tutup' : 'Buka'"></span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="sectionsOpen['bagian-3'] ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </div>
                </div>
            </div>

            <div x-show="sectionsOpen['bagian-3']" x-collapse>
                <div class="p-5 sm:p-7 space-y-7 text-xs">
                {{-- SUB-SECTION 3.1: LAYANAN KESEHATAN --}}
                <div>
                    <div class="flex items-center gap-2.5 pb-2.5 border-b border-gray-100 mb-4">
                        <span class="px-2 py-0.5 bg-[#1E715B]/10 text-[#1E715B] font-mono font-bold text-[11px] rounded-md">3.1</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">Akses &amp; Layanan Kesehatan Anak</h4>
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
                            <span class="px-2.5 py-0.5 rounded-full font-bold text-xs {{ ($health['smokes'] ?? '') === 'Ya' ? 'bg-[#1E715B]/10 text-[#1E715B] border border-rose-300' : 'bg-emerald-50 text-emerald-800 border border-emerald-200' }}">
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
                        <span class="px-2 py-0.5 bg-[#1E715B]/10 text-[#1E715B] font-mono font-bold text-[11px] rounded-md border border-[#1E715B]/20">3.2</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">Pola Asuh &amp; Frekuensi Dukungan Orang Tua / Lingkungan</h4>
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
                            <span class="font-bold text-gray-800 block border-b border-gray-200 pb-1.5">6. Dukungan Belajar & Tugas Sekolah:</span>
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
                            <span class="font-bold text-gray-800 block border-b border-gray-200 pb-1.5">7. Dukungan Minat/Bakat/Waktu Luang:</span>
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
                        <span class="px-2 py-0.5 bg-[#1E715B]/10 text-[#1E715B] font-mono font-bold text-[11px] rounded-md">3.3</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">Bentuk Dukungan Konkret &amp; Pembiasaan Positif Anak</h4>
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
            </div>
        </section>

        {{-- ==================== BAGIAN IV. PENDIDIKAN, PEMANFAATAN WAKTU LUANG &AMP; KEGIATAN BUDAYA ==================== --}}
        <section id="bagian-4" class="scroll-mt-28 bg-white border border-indigo-200 rounded-2xl shadow-sm overflow-hidden transition-all">
            <div @click="toggleSection('bagian-4')" 
                 class="w-full text-left bg-gradient-to-r from-indigo-50 via-indigo-50/40 to-white hover:from-indigo-100/70 hover:to-indigo-50/50 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition-colors cursor-pointer select-none"
                 :class="sectionsOpen['bagian-4'] ? 'border-b border-indigo-200' : ''">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 bg-indigo-100 text-indigo-900 font-mono font-bold text-sm rounded-xl flex items-center justify-center border border-indigo-300 shadow-2xs shrink-0">IV</span>
                    <div>
                        <h3 class="font-serif font-bold text-base sm:text-lg text-indigo-950">Bagian IV. Pendidikan, Pemanfaatan Waktu Luang &amp; Kegiatan Budaya</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Klaster IV Konvensi Hak Anak: Lingkungan Sekolah, Literasi Digital, Game Online, &amp; Seni Budaya</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 self-start sm:self-auto shrink-0">
                    <span class="px-2.5 py-1 bg-indigo-100 text-indigo-900 text-xs font-mono font-bold rounded-lg border border-indigo-200">Klaster IV</span>
                    <div class="flex items-center gap-1 text-xs font-bold text-sky-800 bg-white/80 px-2.5 py-1 rounded-lg border border-sky-200 shadow-2xs">
                        <span x-text="sectionsOpen['bagian-4'] ? 'Tutup' : 'Buka'"></span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="sectionsOpen['bagian-4'] ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </div>
                </div>
            </div>

            <div x-show="sectionsOpen['bagian-4']" x-collapse>
                <div class="p-5 sm:p-7 space-y-7 text-xs">
                {{-- SUB-SECTION 4.1: SEKOLAH --}}
                <div>
                    <div class="flex items-center gap-2.5 pb-2.5 border-b border-gray-100 mb-4">
                        <span class="px-2 py-0.5 bg-[#1E715B]/10 text-[#1E715B] font-mono font-bold text-[11px] rounded-md">4.1</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">Fasilitas &amp; Lingkungan Belajar Sekolah</h4>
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
                        <span class="px-2 py-0.5 bg-[#1E715B]/10 text-[#1E715B] font-mono font-bold text-[11px] rounded-md">4.2</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">Penggunaan Gadget, Game Online, &amp; Aktivitas Waktu Luang</h4>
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
                            <span class="font-bold text-gray-800 block text-xs border-b border-gray-200 pb-1">5. Penjelasan Manfaat & Dampak Negatif Gadget:</span>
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
                        <span class="px-2 py-0.5 bg-[#1E715B]/10 text-[#1E715B] font-mono font-bold text-[11px] rounded-md">4.3</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">Fasilitasi Minat &amp; Bakat Anak oleh Pemerintah Daerah</h4>
                    </div>
                    <div class="p-4 bg-indigo-50/50 border border-indigo-200 rounded-xl">
                        <span class="font-bold text-indigo-950 font-mono text-[10px] uppercase block mb-1">9. Kegiatan / Pelatihan yang Diharapkan Difasilitasi Pemkab Blitar:</span>
                        <p class="text-indigo-900 font-bold text-xs sm:text-sm">{{ $eduCulture['gov_activity_desired'] ?? '-' }}</p>
                    </div>
                </div>
            </div>
            </div>
        </section>

        {{-- ==================== BAGIAN V. PERLINDUNGAN KHUSUS ==================== --}}
        <section id="bagian-5" class="scroll-mt-28 bg-white border border-rose-200 rounded-2xl shadow-sm overflow-hidden transition-all">
            <div @click="toggleSection('bagian-5')" 
                 class="w-full text-left bg-gradient-to-r from-rose-50 via-rose-50/40 to-white hover:from-rose-100/70 hover:to-rose-50/50 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition-colors cursor-pointer select-none"
                 :class="sectionsOpen['bagian-5'] ? 'border-b border-rose-200' : ''">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 bg-rose-100 text-rose-900 font-mono font-bold text-sm rounded-xl flex items-center justify-center border border-rose-300 shadow-2xs shrink-0">V</span>
                    <div>
                        <h3 class="font-serif font-bold text-base sm:text-lg text-rose-950">Bagian V. Perlindungan Khusus</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Klaster V Konvensi Hak Anak: Rasa Aman, Cyber Safety, Pencegahan Kekerasan, &amp; Penanganan Korban</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 self-start sm:self-auto shrink-0">
                    <span class="px-2.5 py-1 bg-rose-100 text-rose-900 text-xs font-mono font-bold rounded-lg border border-rose-200">Klaster V</span>
                    <div class="flex items-center gap-1 text-xs font-bold text-sky-800 bg-white/80 px-2.5 py-1 rounded-lg border border-sky-200 shadow-2xs">
                        <span x-text="sectionsOpen['bagian-5'] ? 'Tutup' : 'Buka'"></span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="sectionsOpen['bagian-5'] ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </div>
                </div>
            </div>

            <div x-show="sectionsOpen['bagian-5']" x-collapse>
                <div class="p-5 sm:p-7 space-y-7 text-xs">
                {{-- SUB-SECTION 5.1: KEAMANAN LINGKUNGAN & PENGAWASAN DIGITAL --}}
                <div>
                    <div class="flex items-center gap-2.5 pb-2.5 border-b border-gray-100 mb-4">
                        <span class="px-2 py-0.5 bg-[#1E715B]/10 text-[#1E715B] font-mono font-bold text-[11px] rounded-md">5.1</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">Keamanan Lingkungan &amp; Pengawasan Penggunaan Gadget</h4>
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
                            <span class="font-bold text-gray-800 block text-xs border-b border-gray-200 pb-1">5. Pendampingan Saat Main Gadget:</span>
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
                        <span class="px-2 py-0.5 bg-[#1E715B]/10 text-[#1E715B] font-mono font-bold text-[11px] rounded-md">5.2</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">Pengalaman Selama Menggunakan Internet (No. 6):</h4>
                    </div>

                    @if(!empty($specialProt['internet_experiences']))
                        @if(is_array($specialProt['internet_experiences']) && \Illuminate\Support\Arr::isAssoc($specialProt['internet_experiences']))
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
                        <span class="px-2 py-0.5 bg-[#1E715B]/10 text-[#1E715B] font-mono font-bold text-[11px] rounded-md">5.3</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">Pengalaman Kekerasan &amp; Perundungan (Bullying)</h4>
                    </div>

                    @php
                        $hasViolence = ($specialProt['experienced_violence'] ?? '') === 'Ya';
                        $phyList = [];
                        if (!empty($specialProt['physical_violence']) && is_array($specialProt['physical_violence'])) {
                            foreach ($specialProt['physical_violence'] as $k => $v) {
                                if ($v === 'Ya' || (!\Illuminate\Support\Arr::isAssoc($specialProt['physical_violence']) && !empty($v))) {
                                    $phyList[] = is_string($k) && \Illuminate\Support\Arr::isAssoc($specialProt['physical_violence']) ? $k : $v;
                                }
                            }
                        }
                        $psyList = [];
                        if (!empty($specialProt['psychological_violence']) && is_array($specialProt['psychological_violence'])) {
                            foreach ($specialProt['psychological_violence'] as $k => $v) {
                                if ($v === 'Ya' || (!\Illuminate\Support\Arr::isAssoc($specialProt['psychological_violence']) && !empty($v))) {
                                    $psyList[] = is_string($k) && \Illuminate\Support\Arr::isAssoc($specialProt['psychological_violence']) ? $k : $v;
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
                        <span class="px-3 py-1 rounded-full text-xs font-mono font-bold {{ $hasViolence ? 'bg-rose-200 text-rose-900 border border-rose-300' : 'bg-[#1E715B]/10 text-[#1E715B] border border-emerald-300' }}">
                            {{ $specialProt['experienced_violence'] ?? '-' }}
                        </span>
                    </div>

                    @if($hasViolence || !empty($phyList) || !empty($psyList) || !empty($vActors) || !empty($pActors))
                    <div class="mb-3 text-xs font-bold text-rose-900 pb-1 border-b border-rose-200">Detail Bentuk &amp; Pelaku Kekerasan yang Dialami:</div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Kekerasan Fisik --}}
                        <div class="p-4 bg-white border border-rose-200 rounded-xl space-y-2 shadow-2xs">
                            <span class="font-bold text-rose-900 block text-xs border-b border-rose-100 pb-1.5">8. Bentuk Kekerasan Fisik Dialami:</span>
                            @if(!empty($phyList))
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($phyList as $item)
                                        <span class="bg-[#1E715B]/10 text-[#1E715B] px-2.5 py-1 rounded-lg border border-rose-200 text-xs font-bold">{{ $item }}</span>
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
                                        <span class="bg-[#1E715B]/10 text-[#1E715B] px-2.5 py-1 rounded-lg border border-amber-200 text-xs font-bold">{{ $item }}</span>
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
                        <span class="px-2 py-0.5 bg-[#1E715B]/10 text-[#1E715B] font-mono font-bold text-[11px] rounded-md">5.4</span>
                        <h4 class="font-bold text-sm sm:text-base text-gray-800">Situasi Khusus &amp; Mekanisme Tempat Meminta Bantuan</h4>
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
            </div>
        </section>

        {{-- ==================== SUARA / ASPIRASI ANAK KABUPATEN BLITAR ==================== --}}
        @if(!empty($wishText))
        <section id="aspirasi" class="scroll-mt-28 bg-white border border-amber-300 rounded-2xl shadow-sm overflow-hidden transition-all">
            <div @click="toggleSection('aspirasi')" 
                 class="w-full text-left bg-gradient-to-r from-amber-50 to-orange-50/30 hover:from-amber-100/60 hover:to-orange-100/40 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition-colors cursor-pointer select-none"
                 :class="sectionsOpen['aspirasi'] ? 'border-b border-amber-200' : ''">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 bg-amber-200 text-amber-900 font-bold text-base rounded-xl flex items-center justify-center border border-amber-300 shadow-2xs shrink-0">★</span>
                    <div>
                        <h4 class="font-serif font-bold text-base sm:text-lg text-amber-950">Suara &amp; Harapan Anak untuk Kabupaten Blitar</h4>
                        <p class="text-xs text-amber-800/80 mt-0.5">Aspirasi langsung anak untuk Musrenbang Anak &amp; Perencanaan Pembangunan Pemkab Blitar</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 self-start sm:self-auto shrink-0" @click.stop>
                    <button type="button" onclick="navigator.clipboard.writeText('{{ addslashes($wishText) }}'); if (typeof Swal !== 'undefined') { Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Teks aspirasi berhasil disalin', showConfirmButton: false, timer: 2000 }); }" class="px-3 py-1.5 bg-white border border-amber-300 rounded-xl text-xs font-bold text-amber-900 hover:bg-amber-100 transition flex items-center gap-1.5 shadow-2xs cursor-pointer active:scale-95">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                        <span>Salin Aspirasi</span>
                    </button>
                    <button type="button" @click="toggleSection('aspirasi')" class="flex items-center gap-1 text-xs font-bold text-amber-900 bg-amber-100/80 hover:bg-amber-200 px-2.5 py-1.5 rounded-xl border border-amber-300 transition cursor-pointer">
                        <span x-text="sectionsOpen['aspirasi'] ? 'Tutup' : 'Buka'"></span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="sectionsOpen['aspirasi'] ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                </div>
            </div>

            <div x-show="sectionsOpen['aspirasi']" x-collapse class="p-6 sm:p-7 bg-[#FDFCF8]">
                <div class="bg-white p-5 sm:p-6 rounded-xl border border-[#EAE5D9] shadow-2xs">
                    <p class="text-base sm:text-lg font-serif italic text-gray-900 leading-relaxed">
                        &ldquo;{{ $wishText }}&rdquo;
                    </p>
                    <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500 font-mono">
                        <span>Penulis: {{ $respondent->name }} ({{ is_numeric($age) ? $age . ' Th' : '-' }})</span>
                        <span>Kec. {{ $respondent->district->name ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </section>
        @endif    </div>
</div>

{{-- JAVASCRIPT HANDLER UNTUK INTERAKTIVITAS PENCARIAN, ACCORDION & QUICK JUMP --}}
<script>
function respondentDetailHandler() {
    return {
        activeSection: 'profil',
        searchQuery: '',
        matchCount: 0,
        currentMatchIndex: 0,
        matches: [],
        searchTimeout: null,
        sectionsOpen: {
            'bagian-1': true,
            'bagian-2': true,
            'bagian-3': true,
            'bagian-4': true,
            'bagian-5': true,
            'aspirasi': true
        },

        init() {
            const sections = ['profil', 'bagian-1', 'bagian-2', 'bagian-3', 'bagian-4', 'bagian-5', 'aspirasi'];
            const mainEl = document.querySelector('main');
            const self = this;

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
                            self.activeSection = sections[i];
                            break;
                        }
                    }
                }
            };

            if (mainEl) {
                mainEl.addEventListener('scroll', updateActive, { passive: true });
            }
            window.addEventListener('scroll', updateActive, { passive: true });
            setTimeout(updateActive, 150);

            // Shortcut keyboard: Ctrl+F atau '/'
            window.addEventListener('keydown', (e) => {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'f') {
                    e.preventDefault();
                    const inp = document.getElementById('inpage-search-input');
                    if (inp) {
                        inp.focus();
                        inp.select();
                    }
                } else if (e.key === '/' && document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'TEXTAREA') {
                    e.preventDefault();
                    const inp = document.getElementById('inpage-search-input');
                    if (inp) {
                        inp.focus();
                        inp.select();
                    }
                }
            });
        },

        toggleSection(id) {
            if (this.sectionsOpen[id] !== undefined) {
                this.sectionsOpen[id] = !this.sectionsOpen[id];
            }
        },

        expandAll() {
            Object.keys(this.sectionsOpen).forEach(k => {
                this.sectionsOpen[k] = true;
            });
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'info',
                    title: 'Semua bagian kuesioner dibuka',
                    showConfirmButton: false,
                    timer: 1500
                });
            }
        },

        collapseAll() {
            Object.keys(this.sectionsOpen).forEach(k => {
                this.sectionsOpen[k] = false;
            });
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'info',
                    title: 'Semua bagian kuesioner diciutkan',
                    showConfirmButton: false,
                    timer: 1500
                });
            }
        },

        scrollTo(id) {
            if (this.sectionsOpen[id] !== undefined) {
                this.sectionsOpen[id] = true;
            }
            this.$nextTick(() => {
                const el = document.getElementById(id);
                if (!el) return;
                const mainEl = document.querySelector('main');
                if (mainEl) {
                    const mainRect = mainEl.getBoundingClientRect();
                    const elRect = el.getBoundingClientRect();
                    const targetScroll = mainEl.scrollTop + (elRect.top - mainRect.top) - 130;
                    mainEl.scrollTo({ top: Math.max(0, targetScroll), behavior: 'smooth' });
                } else {
                    const scrollTarget = (window.pageYOffset || document.documentElement.scrollTop) + el.getBoundingClientRect().top - 130;
                    window.scrollTo({ top: Math.max(0, scrollTarget), behavior: 'smooth' });
                }
                this.activeSection = id;
            });
        },

        scrollToTop() {
            const mainEl = document.querySelector('main');
            if (mainEl) {
                mainEl.scrollTo({ top: 0, behavior: 'smooth' });
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
            this.activeSection = 'profil';
        },

        handleSearchInput() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                this.performSearch();
            }, 250);
        },

        clearSearch() {
            this.searchQuery = '';
            this.removeHighlights();
            this.matchCount = 0;
            this.currentMatchIndex = 0;
            this.matches = [];
        },

        removeHighlights() {
            const container = document.getElementById('respondent-content-area');
            if (!container) return;
            const highlighted = container.querySelectorAll('.search-highlight');
            highlighted.forEach(mark => {
                const parent = mark.parentNode;
                if (parent) {
                    while (mark.firstChild) {
                        parent.insertBefore(mark.firstChild, mark);
                    }
                    parent.removeChild(mark);
                    parent.normalize();
                }
            });
            this.matches = [];
        },

        performSearch() {
            this.removeHighlights();
            const query = this.searchQuery.trim();
            if (query.length < 2) {
                this.matchCount = 0;
                this.currentMatchIndex = 0;
                return;
            }

            const container = document.getElementById('respondent-content-area');
            if (!container) return;

            const walker = document.createTreeWalker(
                container,
                NodeFilter.SHOW_TEXT,
                {
                    acceptNode: function(node) {
                        if (!node.textContent || !node.textContent.trim()) return NodeFilter.FILTER_REJECT;
                        const parent = node.parentElement;
                        if (!parent) return NodeFilter.FILTER_REJECT;
                        const tag = parent.tagName.toLowerCase();
                        if (['script', 'style', 'noscript', 'mark', 'svg', 'path', 'button'].includes(tag)) {
                            return NodeFilter.FILTER_REJECT;
                        }
                        if (parent.closest('.search-ignore') || parent.closest('button') || parent.closest('[x-text]')) {
                            return NodeFilter.FILTER_REJECT;
                        }
                        return NodeFilter.FILTER_ACCEPT;
                    }
                }
            );

            const nodesToReplace = [];
            const lowerQuery = query.toLowerCase();

            while (walker.nextNode()) {
                const node = walker.currentNode;
                if (node.textContent.toLowerCase().includes(lowerQuery)) {
                    nodesToReplace.push(node);
                }
            }

            // Safe regex escaping
            const escaped = query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            const regex = new RegExp('(' + escaped + ')', 'gi');
            const newlyHighlighted = [];

            nodesToReplace.forEach(node => {
                const parent = node.parentNode;
                if (!parent) return;

                const text = node.textContent;
                const fragment = document.createDocumentFragment();
                let lastIdx = 0;
                let match;

                while ((match = regex.exec(text)) !== null) {
                    if (match.index > lastIdx) {
                        fragment.appendChild(document.createTextNode(text.substring(lastIdx, match.index)));
                    }

                    const mark = document.createElement('mark');
                    mark.className = 'search-highlight bg-amber-200 text-amber-950 font-bold px-1 py-0.5 rounded shadow-2xs transition-all duration-150 inline-block';
                    mark.textContent = match[0];
                    fragment.appendChild(mark);
                    newlyHighlighted.push(mark);

                    // Otomatis buka bagian kuesioner jika sedang tertutup
                    const section = parent.closest('section');
                    if (section && section.id && this.sectionsOpen[section.id] !== undefined) {
                        this.sectionsOpen[section.id] = true;
                    }

                    lastIdx = regex.lastIndex;
                    if (match.index === regex.lastIndex) {
                        regex.lastIndex++;
                    }
                }

                if (lastIdx < text.length) {
                    fragment.appendChild(document.createTextNode(text.substring(lastIdx)));
                }

                parent.replaceChild(fragment, node);
            });

            this.matches = newlyHighlighted;
            this.matchCount = newlyHighlighted.length;

            if (this.matchCount > 0) {
                this.currentMatchIndex = 1;
                this.focusCurrentMatch();
            } else {
                this.currentMatchIndex = 0;
            }
        },

        focusCurrentMatch() {
            if (!this.matches.length || this.currentMatchIndex < 1) return;

            this.matches.forEach(m => {
                m.classList.remove('ring-3', 'ring-amber-500', 'bg-amber-400', 'scale-105');
                m.classList.add('bg-amber-200');
            });

            const activeEl = this.matches[this.currentMatchIndex - 1];
            if (activeEl) {
                activeEl.classList.remove('bg-amber-200');
                activeEl.classList.add('ring-3', 'ring-amber-500', 'bg-amber-400', 'scale-105');

                const section = activeEl.closest('section');
                if (section && section.id && this.sectionsOpen[section.id] !== undefined) {
                    this.sectionsOpen[section.id] = true;
                }

                this.$nextTick(() => {
                    const mainEl = document.querySelector('main');
                    if (mainEl) {
                        const mainRect = mainEl.getBoundingClientRect();
                        const markRect = activeEl.getBoundingClientRect();
                        const targetScroll = mainEl.scrollTop + (markRect.top - mainRect.top) - (mainRect.height / 2);
                        mainEl.scrollTo({ top: Math.max(0, targetScroll), behavior: 'smooth' });
                    } else {
                        activeEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                });
            }
        },

        nextMatch() {
            if (this.matchCount <= 0) return;
            this.currentMatchIndex = this.currentMatchIndex >= this.matchCount ? 1 : this.currentMatchIndex + 1;
            this.focusCurrentMatch();
        },

        prevMatch() {
            if (this.matchCount <= 0) return;
            this.currentMatchIndex = this.currentMatchIndex <= 1 ? this.matchCount : this.currentMatchIndex - 1;
            this.focusCurrentMatch();
        }
    };
}

document.addEventListener('alpine:init', () => {
    if (typeof Alpine !== 'undefined') {
        Alpine.data('respondentDetailHandler', respondentDetailHandler);
    }
});
</script>
</x-admin-layout>