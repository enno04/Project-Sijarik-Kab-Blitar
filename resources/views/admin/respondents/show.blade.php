<x-admin-layout title="Detail Responden & Aspirasi">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ url()->previous() ?: route('admin.respondents.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-gray-500 hover:text-[#1E715B] transition">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m15 18-6-6 6-6"/></svg>
                    <span>Kembali ke Daftar</span>
                </a>
            </div>
            <h2 class="text-2xl font-black font-serif text-[#1C1917] tracking-tight">Detail Responden & Aspirasi</h2>
            <p class="text-xs text-gray-500 font-normal mt-1">ID Responden: #{{ $respondent->id }} &bull; Waktu Input: {{ $respondent->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
        </div>

        <div class="flex items-center gap-2.5">
            <button onclick="window.print()" class="px-3.5 py-2 bg-white border border-gray-200 rounded-xl text-xs font-bold text-gray-700 hover:bg-gray-50 hover:border-gray-300 transition flex items-center gap-2 shadow-2xs cursor-pointer">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg>
                <span>Cetak / PDF</span>
            </button>
            <form action="{{ route('admin.respondents.destroy', $respondent) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data responden ini? Data aspirasi terkait juga akan terhapus.');" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3.5 py-2 bg-rose-50 border border-rose-200 rounded-xl text-xs font-bold text-rose-700 hover:bg-rose-100 transition flex items-center gap-2 shadow-2xs cursor-pointer">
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
        $age = !empty($respondent->dob) ? \Carbon\Carbon::parse($respondent->dob)->age : null;
    @endphp

    <div class="space-y-6">
        {{-- KARTU 1: PROFIL DASAR & DEMOGRAFI --}}
        <div class="bg-white border-2 border-[#1C1917] rounded-2xl p-6 shadow-[4px_4px_0px_0px_#1C1917]">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 border-b border-gray-100 mb-5">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-[#1E715B] text-white flex items-center justify-center font-bold text-xl font-mono shadow-xs">
                        {{ strtoupper(substr($respondent->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-xl font-bold text-[#1C1917]">{{ $respondent->name }}</h3>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-mono font-bold
                                {{ $respondent->gender === 'Laki-laki' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-pink-50 text-pink-700 border border-pink-200' }}">
                                {{ $respondent->gender ?? 'Tidak Disebutkan' }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 font-mono mt-1">
                            {{ $age ? $age . ' Tahun' : '-' }} &bull; Tanggal Lahir: {{ !empty($respondent->dob) ? \Carbon\Carbon::parse($respondent->dob)->translatedFormat('d F Y') : '-' }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-mono font-bold bg-gray-100 text-gray-700 border border-gray-200">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        Kec. {{ $respondent->district->name ?? '-' }}, Desa {{ $respondent->village->name ?? '-' }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-mono font-bold
                        {{ $respondent->education_status === 'Bersekolah' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($respondent->education_status === 'Putus sekolah' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200') }}">
                        {{ $respondent->education_status }}
                    </span>
                </div>
            </div>

            {{-- Detail Pendidikan --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-xs">
                <div class="p-3 bg-[#FDFCF8] border border-[#EAE5D9] rounded-xl">
                    <div class="text-gray-400 font-mono text-[10px] uppercase">Status / Jalur</div>
                    <div class="font-bold text-gray-800 text-sm mt-0.5">{{ $respondent->education_type ?? $respondent->education_status }}</div>
                </div>
                <div class="p-3 bg-[#FDFCF8] border border-[#EAE5D9] rounded-xl">
                    <div class="text-gray-400 font-mono text-[10px] uppercase">Jenjang / Program</div>
                    <div class="font-bold text-gray-800 text-sm mt-0.5">{{ $respondent->formal_level ?? $respondent->non_formal_level ?? ($respondent->last_level ?? '-') }}</div>
                </div>
                <div class="p-3 bg-[#FDFCF8] border border-[#EAE5D9] rounded-xl">
                    <div class="text-gray-400 font-mono text-[10px] uppercase">Tingkat / Kelas</div>
                    <div class="font-bold text-gray-800 text-sm mt-0.5">{{ $respondent->last_grade ?? '-' }}</div>
                </div>
                <div class="p-3 bg-[#FDFCF8] border border-[#EAE5D9] rounded-xl">
                    <div class="text-gray-400 font-mono text-[10px] uppercase">Nama Sekolah / Lembaga</div>
                    <div class="font-bold text-gray-800 text-sm mt-0.5 truncate" title="{{ $respondent->school_name ?? '-' }}">{{ $respondent->school_name ?? '-' }}</div>
                </div>
            </div>

            @if($respondent->education_status === 'Putus sekolah' && $respondent->reason_dropout)
            <div class="mt-4 p-3 bg-rose-50 border border-rose-200 rounded-xl text-xs">
                <span class="font-bold text-rose-800 font-mono">Alasan Berhenti Sekolah:</span>
                <span class="text-rose-700 ml-1">{{ $respondent->reason_dropout }}</span>
            </div>
            @elseif($respondent->education_status === 'Belum pernah bersekolah' && $respondent->reason_never_school)
            <div class="mt-4 p-3 bg-amber-50 border border-amber-200 rounded-xl text-xs">
                <span class="font-bold text-amber-800 font-mono">Alasan Belum Bersekolah:</span>
                <span class="text-amber-700 ml-1">{{ $respondent->reason_never_school }}</span>
            </div>
            @endif
        </div>

        {{-- GRID KLASTER HAK ANAK (01 s/d 05) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            {{-- KLASTER 1: HAK SIPIL, PARTISIPASI & INFORMASI LAYAK ANAK --}}
            <div class="bg-white border border-[#EAE5D9] rounded-2xl p-6 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-[#EAE5D9] mb-4">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 bg-amber-100 text-amber-800 font-mono font-bold text-xs rounded-lg flex items-center justify-center border border-amber-300">01</span>
                        <h4 class="font-serif font-bold text-base text-gray-900">Hak Sipil & Partisipasi Anak</h4>
                    </div>
                    <span class="text-[10px] font-mono text-gray-400 uppercase">Klaster I</span>
                </div>
                <div class="space-y-3 text-xs">
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Memiliki Akta Kelahiran:</span>
                        <span class="font-bold text-gray-800">{{ $civilRights['has_akta'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Identitas Anak (KIA / KTP):</span>
                        <span class="font-bold text-gray-800">{{ $civilRights['id_card'] ?? '-' }}</span>
                    </div>
                    @if(!empty($civilRights['reason_no_id']))
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Alasan Belum Memiliki KIA/KTP:</span>
                        <span class="font-bold text-amber-700">{{ $civilRights['reason_no_id'] }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Tingkat Urgensi Akta & KIA:</span>
                        <span class="font-bold text-gray-800">{{ $civilRights['importance_level'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Mengetahui Forum Anak:</span>
                        <span class="font-bold text-gray-800">{{ $participation['knows_forum_anak'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Aktif dalam Organisasi Anak:</span>
                        <span class="font-bold text-gray-800">{{ $participation['active_in_org'] ?? '-' }} {{ !empty($participation['org_name']) ? '('.$participation['org_name'].')' : '' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Kanal Aspirasi yang Diinginkan:</span>
                        <span class="font-bold text-[#1E715B]">{{ $participation['desired_media'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Prioritas Perbaikan di Blitar:</span>
                        <span class="font-bold text-gray-800 max-w-[180px] text-right truncate" title="{{ $participation['priority_improvement'] ?? '-' }}">{{ $participation['priority_improvement'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5">
                        <span class="text-gray-500">Informasi Layak Anak Digunakan:</span>
                        <span class="font-bold text-gray-800">{{ $participation['info_facility_used'] ?? '-' }}</span>
                    </div>
                </div>
            </div>

            {{-- KLASTER 2: LINGKUNGAN KELUARGA & RUANG PUBLIK --}}
            <div class="bg-white border border-[#EAE5D9] rounded-2xl p-6 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-[#EAE5D9] mb-4">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 bg-sky-100 text-sky-800 font-mono font-bold text-xs rounded-lg flex items-center justify-center border border-sky-300">02</span>
                        <h4 class="font-serif font-bold text-base text-gray-900">Lingkungan Keluarga & Ruang Publik</h4>
                    </div>
                    <span class="text-[10px] font-mono text-gray-400 uppercase">Klaster II</span>
                </div>
                <div class="space-y-3 text-xs">
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Tinggal Bersama Saat Ini:</span>
                        <span class="font-bold text-gray-800">{{ $familyEnv['lives_with'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Rasa Nyaman di Keluarga:</span>
                        <span class="font-bold text-gray-800">{{ $familyEnv['feel_comfortable'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Teman Curhat/Bercerita Masalah:</span>
                        <span class="font-bold text-gray-800">{{ $familyEnv['confide_to'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Usia Ideal Menikah:</span>
                        <span class="font-bold text-gray-800">{{ $earlyMarriage['ideal_marriage_age'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Pemicu Pernikahan Usia Dini:</span>
                        <span class="font-bold text-gray-800">{{ $earlyMarriage['cause_child_marriage'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Ruang Bermain Publik Ramah Anak:</span>
                        <span class="font-bold text-gray-800">{{ $publicSpace['is_play_space_friendly'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Moda Berangkat ke Sekolah:</span>
                        <span class="font-bold text-gray-800">{{ $publicSpace['transport_to_school'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5">
                        <span class="text-gray-500">Petugas Penyeberangan Sekolah:</span>
                        <span class="font-bold text-gray-800">{{ $publicSpace['has_crossing_officer'] ?? '-' }}</span>
                    </div>
                </div>
            </div>

            {{-- KLASTER 3: KESEHATAN DASAR & KESEJAHTERAAN --}}
            <div class="bg-white border border-[#EAE5D9] rounded-2xl p-6 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-[#EAE5D9] mb-4">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 bg-emerald-100 text-emerald-800 font-mono font-bold text-xs rounded-lg flex items-center justify-center border border-emerald-300">03</span>
                        <h4 class="font-serif font-bold text-base text-gray-900">Kesehatan Dasar & Kesejahteraan</h4>
                    </div>
                    <span class="text-[10px] font-mono text-gray-400 uppercase">Klaster III</span>
                </div>
                <div class="space-y-3 text-xs">
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Kemudahan Akses Pelayanan Kesehatan:</span>
                        <span class="font-bold text-gray-800">{{ $health['access_easy'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Isu Kesehatan Paling Mengganggu:</span>
                        <span class="font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">{{ $health['main_issue'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Layanan Perlu Ditingkatkan:</span>
                        <span class="font-bold text-gray-800 max-w-[180px] text-right truncate" title="{{ $health['service_to_improve'] ?? '-' }}">{{ $health['service_to_improve'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Perilaku Merokok:</span>
                        <span class="font-bold {{ ($health['smokes'] ?? '') === 'Ya' ? 'text-rose-600' : 'text-gray-800' }}">{{ $health['smokes'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Diingatkan PHBS oleh Keluarga:</span>
                        <span class="font-bold text-gray-800">{{ $health['clean_habit_reminded'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Dukungan Belajar & Tugas Sekolah:</span>
                        <span class="font-bold text-gray-800">{{ $health['study_support'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Dukungan Minat/Bakat/Waktu Luang:</span>
                        <span class="font-bold text-gray-800">{{ $health['leisure_support'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5">
                        <span class="text-gray-500">Dorongan Beribadah:</span>
                        <span class="font-bold text-gray-800">{{ $health['worship_encouraged'] ?? '-' }}</span>
                    </div>
                </div>
            </div>

            {{-- KLASTER 4: PENDIDIKAN, WAKTU LUANG & GADGET --}}
            <div class="bg-white border border-[#EAE5D9] rounded-2xl p-6 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-[#EAE5D9] mb-4">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 bg-indigo-100 text-indigo-800 font-mono font-bold text-xs rounded-lg flex items-center justify-center border border-indigo-300">04</span>
                        <h4 class="font-serif font-bold text-base text-gray-900">Pendidikan, Waktu Luang & Budaya</h4>
                    </div>
                    <span class="text-[10px] font-mono text-gray-400 uppercase">Klaster IV</span>
                </div>
                <div class="space-y-3 text-xs">
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Kenyamanan Belajar di Sekolah:</span>
                        <span class="font-bold text-gray-800">{{ $eduCulture['comfortable_at_school'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Fasilitas Sekolah Perlu Diperbaiki:</span>
                        <span class="font-bold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded">{{ $eduCulture['school_facility_to_improve'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Kepemilikan Gadget:</span>
                        <span class="font-bold text-gray-800">{{ $eduCulture['gadget_ownership'] ?? ($eduCulture['gadget_allowed'] ?? '-') }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Aktivitas Luar Belajar:</span>
                        <span class="font-bold text-gray-800">{{ $eduCulture['frequent_leisure_activity'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-50">
                        <span class="text-gray-500">Tujuan Penggunaan Gadget:</span>
                        <span class="font-bold text-gray-800">{{ $eduCulture['gadget_main_usage'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5">
                        <span class="text-gray-500">Pelatihan Difasilitasi Pemkab:</span>
                        <span class="font-bold text-indigo-800">{{ $eduCulture['gov_activity_desired'] ?? '-' }}</span>
                    </div>
                </div>
            </div>

            {{-- KLASTER 5: PERLINDUNGAN KHUSUS & RUANG AMAN (Full Width) --}}
            <div class="bg-white border border-[#EAE5D9] rounded-2xl p-6 shadow-sm md:col-span-2">
                <div class="flex items-center justify-between pb-3 border-b border-[#EAE5D9] mb-4">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 bg-rose-100 text-rose-800 font-mono font-bold text-xs rounded-lg flex items-center justify-center border border-rose-300">05</span>
                        <h4 class="font-serif font-bold text-base text-gray-900">Perlindungan Khusus & Ruang Aman</h4>
                    </div>
                    <span class="text-[10px] font-mono text-gray-400 uppercase">Klaster V</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 text-xs">
                    <div class="p-3 bg-[#FDFCF8] border border-gray-100 rounded-xl">
                        <div class="text-gray-500 font-medium">Merasa Aman Sehari-hari:</div>
                        <div class="font-bold text-gray-800 text-sm mt-1">{{ $specialProt['feel_safe'] ?? '-' }}</div>
                    </div>
                    <div class="p-3 bg-rose-50/50 border border-rose-100 rounded-xl">
                        <div class="text-rose-800 font-medium">Lokasi Paling Tidak Aman:</div>
                        <div class="font-bold text-rose-700 text-sm mt-1">{{ $specialProt['unsafe_place'] ?? '-' }}</div>
                    </div>
                    <div class="p-3 bg-[#FDFCF8] border border-gray-100 rounded-xl">
                        <div class="text-gray-500 font-medium">Durasi Gadget di Luar Belajar:</div>
                        <div class="font-bold text-gray-800 text-sm mt-1">{{ $specialProt['gadget_usage_duration'] ?? '-' }}</div>
                    </div>
                    <div class="p-3 bg-[#FDFCF8] border border-gray-100 rounded-xl">
                        <div class="text-gray-500 font-medium">Pernah Mengalami Kekerasan:</div>
                        <div class="font-bold {{ ($specialProt['experienced_violence'] ?? '') === 'Ya' ? 'text-rose-700' : 'text-emerald-700' }} text-sm mt-1">
                            {{ $specialProt['experienced_violence'] ?? '-' }}
                        </div>
                    </div>
                    <div class="p-3 bg-[#FDFCF8] border border-gray-100 rounded-xl sm:col-span-2">
                        <div class="text-gray-500 font-medium">Tempat Pertama Meminta Bantuan:</div>
                        <div class="font-bold text-[#1E715B] text-sm mt-1">{{ $specialProt['report_to'] ?? '-' }}</div>
                    </div>
                </div>

                @if(!empty($specialProt['violence_types']))
                <div class="mt-4 p-3 bg-rose-50 border border-rose-200 rounded-xl text-xs">
                    <span class="font-bold text-rose-800">Bentuk Perlakuan Kasar yang Dialami:</span>
                    <span class="text-rose-700 ml-1">{{ is_array($specialProt['violence_types']) ? implode(', ', $specialProt['violence_types']) : $specialProt['violence_types'] }}</span>
                </div>
                @endif
            </div>
        </div>

        {{-- KOTAK ASPIRASI & HARAPAN KHUSUS ANAK --}}
        @php
            $wishText = $specialProt['wishes'] ?? $aspiration->additional_notes ?? null;
        @endphp
        @if(!empty($wishText))
        <div class="bg-amber-50/70 border-2 border-amber-300 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center gap-2 mb-3">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                <h4 class="font-serif font-bold text-base text-amber-900">Aspirasi & Harapan Anak untuk Kabupaten Blitar</h4>
            </div>
            <p class="text-sm font-serif italic text-gray-800 leading-relaxed bg-white/80 p-4 rounded-xl border border-amber-200">
                &ldquo;{{ $wishText }}&rdquo;
            </p>
        </div>
        @endif
    </div>
</x-admin-layout>
