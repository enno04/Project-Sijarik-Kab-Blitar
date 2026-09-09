<x-admin-layout title="Data Rekap Aspirasi Anak">
    <div class="mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold font-serif text-[#1C1917]">Data Rekap Aspirasi Anak</h2>
            <p class="text-xs sm:text-sm text-gray-500 font-normal mt-1 leading-relaxed">Rekapitulasi isian klaster hak anak, perlindungan khusus, dan isu kesehatan</p>
        </div>
        <div class="px-3 py-1 bg-emerald-50 border border-emerald-200 rounded-xl text-xs font-mono font-bold text-[#1E715B]">
            Total: {{ $aspirations->total() }} Jawaban Kuesioner
        </div>
    </div>

    {{-- Filter Rekap Aspirasi & Waktu Kompleks --}}
    @php
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $timeFiltersActive = request()->anyFilled(['period', 'year', 'month', 'start_date', 'end_date', 'age_group']);
        $allFiltersActive = request()->anyFilled(['search', 'district_id', 'has_akta', 'period', 'year', 'month', 'start_date', 'end_date', 'age_group', 'per_page']);
        
        $activeFiltersCount = 0;
        foreach (['search', 'district_id', 'has_akta', 'period', 'year', 'month', 'start_date', 'end_date', 'age_group'] as $field) {
            if (request()->filled($field)) $activeFiltersCount++;
        }
    @endphp

    <div x-data="{ showAdvanced: {{ $timeFiltersActive ? 'true' : 'false' }} }" class="mb-5 bg-white rounded-2xl border border-gray-200 shadow-2xs overflow-hidden transition-all">
        <form method="GET" action="{{ route('admin.aspirations.index') }}" class="p-4 sm:p-5">
            {{-- Baris 1: Filter Utama & Cepat --}}
            <div class="flex flex-wrap items-center gap-3">
                {{-- Input Pencarian Nama --}}
                <div class="relative flex-1 min-w-[200px] max-w-xs">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama responden..."
                        class="w-full pl-9 pr-3 py-2 rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white text-xs focus:outline-none focus:border-[#1E715B] focus:ring-1 focus:ring-[#1E715B] transition shadow-2xs">
                </div>

                {{-- Dropdown Kecamatan --}}
                <select name="district_id" class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs focus:outline-none focus:border-[#1E715B] shadow-2xs text-gray-700">
                    <option value="">Semua Kecamatan</option>
                    @foreach($districts as $d)
                    <option value="{{ $d->id }}" {{ request('district_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                    @endforeach
                </select>

                {{-- Dropdown Status Akta Kelahiran --}}
                <select name="has_akta" class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs focus:outline-none focus:border-[#1E715B] shadow-2xs text-gray-700">
                    <option value="">Status Akta Kelahiran</option>
                    <option value="Ya" {{ request('has_akta') == 'Ya' ? 'selected' : '' }}>Memiliki Akta</option>
                    <option value="Tidak" {{ request('has_akta') == 'Tidak' ? 'selected' : '' }}>Belum Memiliki Akta</option>
                </select>

                {{-- Tombol Toggle Filter Tanggal & Waktu --}}
                <button type="button" @click="showAdvanced = !showAdvanced" 
                    :class="showAdvanced || {{ $timeFiltersActive ? 'true' : 'false' }} ? 'bg-emerald-50 text-[#1E715B] border-emerald-300' : 'bg-white text-gray-700 border-gray-200'"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border text-xs font-semibold hover:bg-gray-50 transition cursor-pointer shadow-2xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Filter Tanggal & Waktu</span>
                    @if($timeFiltersActive)
                        <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                    @endif
                    <svg class="w-3 h-3 transition-transform duration-200" :class="{ 'rotate-180': showAdvanced }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>

                {{-- Tombol Submit Filter --}}
                <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-[#1E715B] hover:bg-[#165b49] px-4 py-2 text-xs font-bold text-white shadow-2xs transition cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    <span>Filter Data</span>
                </button>

                {{-- Tombol Reset --}}
                @if($allFiltersActive)
                <a href="{{ route('admin.aspirations.index') }}" class="inline-flex items-center gap-1 rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 hover:text-rose-600 transition shadow-2xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span>Reset</span>
                </a>
                @endif
            </div>

            {{-- Baris 2: Panel Filter Tanggal & Waktu Lanjutan --}}
            <div x-show="showAdvanced" x-collapse class="mt-4 pt-4 border-t border-gray-100">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    {{-- 1. Preset Periode Waktu --}}
                    <div>
                        <label class="block text-[10px] font-bold font-mono text-gray-500 uppercase mb-1">Periode Cepat</label>
                        <select name="period" class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs focus:outline-none focus:border-[#1E715B] shadow-2xs text-gray-700">
                            <option value="">Semua Periode</option>
                            <option value="today" {{ request('period') == 'today' ? 'selected' : '' }}>Hari Ini</option>
                            <option value="yesterday" {{ request('period') == 'yesterday' ? 'selected' : '' }}>Kemarin</option>
                            <option value="last_7_days" {{ request('period') == 'last_7_days' ? 'selected' : '' }}>7 Hari Terakhir</option>
                            <option value="last_30_days" {{ request('period') == 'last_30_days' ? 'selected' : '' }}>30 Hari Terakhir</option>
                            <option value="this_month" {{ request('period') == 'this_month' ? 'selected' : '' }}>Bulan Ini</option>
                            <option value="last_month" {{ request('period') == 'last_month' ? 'selected' : '' }}>Bulan Lalu</option>
                            <option value="this_year" {{ request('period') == 'this_year' ? 'selected' : '' }}>Tahun Ini ({{ now()->year }})</option>
                        </select>
                    </div>

                    {{-- 2. Tahun Aspirasi --}}
                    <div>
                        <label class="block text-[10px] font-bold font-mono text-gray-500 uppercase mb-1">Tahun Pengisian</label>
                        <select name="year" class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs focus:outline-none focus:border-[#1E715B] shadow-2xs text-gray-700">
                            <option value="">Semua Tahun</option>
                            @foreach($availableYears as $y)
                            <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 3. Bulan Aspirasi --}}
                    <div>
                        <label class="block text-[10px] font-bold font-mono text-gray-500 uppercase mb-1">Bulan Pengisian</label>
                        <select name="month" class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs focus:outline-none focus:border-[#1E715B] shadow-2xs text-gray-700">
                            <option value="">Semua Bulan</option>
                            @foreach($months as $mNum => $mName)
                            <option value="{{ $mNum }}" {{ request('month') == $mNum ? 'selected' : '' }}>{{ $mName }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 4. Rentang Tanggal Pengisian --}}
                    <div>
                        <label class="block text-[10px] font-bold font-mono text-gray-500 uppercase mb-1">Rentang Tanggal Pengisian</label>
                        <div class="flex items-center gap-1.5">
                            <input type="date" name="start_date" value="{{ request('start_date') }}" title="Tanggal Mulai"
                                class="w-full rounded-xl border border-gray-200 bg-white px-2.5 py-1.5 text-xs focus:outline-none focus:border-[#1E715B] shadow-2xs text-gray-700">
                            <span class="text-gray-400 text-xs">-</span>
                            <input type="date" name="end_date" value="{{ request('end_date') }}" title="Tanggal Akhir"
                                class="w-full rounded-xl border border-gray-200 bg-white px-2.5 py-1.5 text-xs focus:outline-none focus:border-[#1E715B] shadow-2xs text-gray-700">
                        </div>
                    </div>

                    {{-- 5. Kelompok Usia Responden --}}
                    <div>
                        <label class="block text-[10px] font-bold font-mono text-gray-500 uppercase mb-1">Kelompok Usia Anak</label>
                        <select name="age_group" class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs focus:outline-none focus:border-[#1E715B] shadow-2xs text-gray-700">
                            <option value="">Semua Rentang Usia</option>
                            <option value="under_6" {{ request('age_group') == 'under_6' ? 'selected' : '' }}>Balita / PAUD (&lt; 6 Tahun)</option>
                            <option value="6_12" {{ request('age_group') == '6_12' ? 'selected' : '' }}>Usia SD (6 - 12 Tahun)</option>
                            <option value="13_15" {{ request('age_group') == '13_15' ? 'selected' : '' }}>Usia SMP (13 - 15 Tahun)</option>
                            <option value="16_18" {{ request('age_group') == '16_18' ? 'selected' : '' }}>Usia SMA/SMK (16 - 18 Tahun)</option>
                        </select>
                    </div>

                    {{-- 6. Pilihan Pagination Per Page --}}
                    <div>
                        <label class="block text-[10px] font-bold font-mono text-gray-500 uppercase mb-1">Data Per Halaman</label>
                        <select name="per_page" class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs focus:outline-none focus:border-[#1E715B] shadow-2xs text-gray-700">
                            <option value="10" {{ request('per_page') == '10' ? 'selected' : '' }}>10 Data</option>
                            <option value="20" {{ (request('per_page') == '20' || !request('per_page')) ? 'selected' : '' }}>20 Data (Default)</option>
                            <option value="50" {{ request('per_page') == '50' ? 'selected' : '' }}>50 Data</option>
                            <option value="100" {{ request('per_page') == '100' ? 'selected' : '' }}>100 Data</option>
                        </select>
                    </div>

                    {{-- 7. Quick Actions / Reset --}}
                    <div class="sm:col-span-2 flex items-end">
                        <button type="submit" class="w-full rounded-xl bg-gray-900 hover:bg-black px-4 py-2 text-xs font-bold text-white shadow-2xs transition cursor-pointer text-center">
                            Terapkan Semua Filter
                        </button>
                    </div>
                </div>
            </div>
        </form>

        {{-- Baris 3: Active Filters Tags --}}
        @if($allFiltersActive)
        <div class="px-4 py-2.5 bg-gray-50/70 border-t border-gray-100 flex flex-wrap items-center gap-2 text-xs">
            <span class="text-gray-500 font-medium text-[11px] flex items-center gap-1">
                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                Filter Aktif:
            </span>

            @if(request('search'))
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg bg-white border border-gray-200 text-gray-700 text-[11px]">
                    Nama: <strong>&ldquo;{{ request('search') }}&rdquo;</strong>
                </span>
            @endif

            @if(request('district_id'))
                @php $distName = $districts->firstWhere('id', request('district_id'))?->name; @endphp
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg bg-white border border-gray-200 text-gray-700 text-[11px]">
                    Kec: <strong>{{ $distName ?? request('district_id') }}</strong>
                </span>
            @endif

            @if(request('has_akta'))
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg bg-white border border-gray-200 text-gray-700 text-[11px]">
                    Akta: <strong>{{ request('has_akta') == 'Ya' ? 'Ada' : 'Belum Ada' }}</strong>
                </span>
            @endif

            @if(request('period'))
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px]">
                    Periode: <strong>{{ ucfirst(str_replace('_', ' ', request('period'))) }}</strong>
                </span>
            @endif

            @if(request('year'))
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px]">
                    Tahun: <strong>{{ request('year') }}</strong>
                </span>
            @endif

            @if(request('month'))
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px]">
                    Bulan: <strong>{{ $months[(int) request('month')] ?? request('month') }}</strong>
                </span>
            @endif

            @if(request('start_date') || request('end_date'))
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px]">
                    Tanggal: <strong>{{ request('start_date') ?: '...' }} s/d {{ request('end_date') ?: '...' }}</strong>
                </span>
            @endif

            @if(request('age_group'))
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg bg-blue-50 border border-blue-200 text-blue-800 text-[11px]">
                    Usia: <strong>{{ str_replace('_', ' - ', request('age_group')) }} Thn</strong>
                </span>
            @endif

            <a href="{{ route('admin.aspirations.index') }}" class="text-[11px] text-rose-600 hover:text-rose-800 font-semibold ml-auto hover:underline cursor-pointer">
                Hapus Semua Filter &times;
            </a>
        </div>
        @endif
    </div>


    {{-- Table Khusus Isu Kuesioner & Aspirasi --}}
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-xs text-left border-collapse">
                <thead class="bg-[#FDFCF8] border-b border-gray-200 font-mono text-gray-500 uppercase">
                    <tr>
                        <th class="px-4 py-3.5 w-12 text-center">No</th>
                        <th class="px-4 py-3.5 font-bold text-gray-800">Nama Responden</th>
                        <th class="px-4 py-3.5 font-bold text-gray-800">Wilayah</th>
                        <th class="px-4 py-3.5 font-bold text-gray-800">Akta Lahir</th>
                        <th class="px-4 py-3.5 font-bold text-gray-800">Isu Kesehatan</th>
                        <th class="px-4 py-3.5 font-bold text-gray-800">Tempat Rawan</th>
                        <th class="px-4 py-3.5 font-bold text-gray-800 max-w-xs">Aspirasi / Harapan Anak</th>
                        <th class="px-4 py-3.5 font-bold text-gray-800">Tanggal</th>
                        <th class="px-4 py-3.5 text-center font-bold text-gray-800 w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($aspirations as $a)
                    @php
                        $cr = $a->civil_rights ?? [];
                        $hw = $a->health_and_welfare ?? [];
                        $sp = $a->special_protection ?? [];
                        $resp = $a->respondent;
                        $age = $resp?->age ?? (!empty($resp?->dob) ? \Carbon\Carbon::parse($resp->dob)->age : null);
                        $isFemale = in_array($resp?->gender, ['Perempuan', 'P']);
                        $genderLabel = $isFemale ? 'Perempuan' : (in_array($resp?->gender, ['Laki-laki', 'L']) ? 'Laki-laki' : ($resp?->gender ?? '-'));
                        $wish = $sp['wishes'] ?? $a->additional_notes ?? null;
                        $hasAkta = strtolower(trim($cr['has_akta'] ?? ''));
                    @endphp
                    <tr class="hover:bg-[#FDFCF8] transition-colors">
                        <td class="px-4 py-3 text-center text-gray-400 font-mono">{{ $aspirations->firstItem() + $loop->index }}</td>
                        <td class="px-4 py-3">
                            <div class="font-bold text-gray-900 text-sm">{{ $resp->name ?? '-' }}</div>
                            <div class="text-[11px] text-gray-500 font-mono mt-0.5">
                                {{ $genderLabel }} &bull; {{ is_numeric($age) ? $age . ' Thn' : '-' }}
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-800">{{ $resp->village->name ?? '-' }}</div>
                            <div class="text-[11px] text-gray-500 font-mono">Kec. {{ $resp->district->name ?? '-' }}</div>
                        </td>
                        <td class="px-4 py-3">
                            @if($hasAkta === 'ya')
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-mono font-bold text-[10px] border border-emerald-200">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                                    Ada
                                </span>
                            @elseif($hasAkta === 'tidak')
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 font-mono font-bold text-[10px] border border-rose-200">
                                    Belum Ada
                                </span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-block px-2 py-0.5 bg-blue-50 text-blue-700 rounded text-[11px] font-medium border border-blue-100 max-w-[140px] truncate" title="{{ $hw['main_issue'] ?? '-' }}">
                                {{ $hw['main_issue'] ?? '-' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-block px-2 py-0.5 bg-amber-50 text-amber-800 rounded text-[11px] font-medium border border-amber-200 max-w-[140px] truncate" title="{{ $sp['unsafe_place'] ?? '-' }}">
                                {{ $sp['unsafe_place'] ?? '-' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 max-w-xs">
                            @if($wish)
                                <p class="text-gray-700 italic text-[11px] line-clamp-2" title="{{ $wish }}">
                                    &ldquo;{{ $wish }}&rdquo;
                                </p>
                            @else
                                <span class="text-gray-400 italic text-[11px]">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-500 font-mono text-[11px] whitespace-nowrap">
                            <div class="font-sans font-medium text-gray-700">{{ optional($a->created_at)->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</div>
                            <div class="text-[10px] text-gray-400">{{ optional($a->created_at)->timezone('Asia/Jakarta')->format('H:i') }} WIB</div>
                        </td>
                        <td class="px-4 py-3 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.aspirations.show', $a) }}" 
                                   class="px-2.5 py-1 bg-white hover:bg-gray-100 border border-gray-200 rounded-lg text-gray-700 font-bold text-[11px] transition shadow-2xs">
                                    Detail
                                </a>
                                <form action="{{ route('admin.aspirations.destroy', $a) }}" method="POST" class="inline delete-form" data-title="Hapus Data Aspirasi?" data-confirm="Apakah Anda yakin ingin menghapus data aspirasi dari <strong>{{ optional($a->respondent)->name ?? 'Responden' }}</strong>?<br><span class='text-xs text-rose-600 mt-1 block'>Tindakan ini permanen dan tidak dapat dibatalkan.</span>">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1 text-gray-400 hover:text-rose-600 transition cursor-pointer" title="Hapus Aspirasi">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-16 text-center text-gray-400">
                            <svg class="w-10 h-10 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <p class="text-xs font-mono">Belum ada data rekap aspirasi yang tersimpan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $aspirations->links() }}</div>
</x-admin-layout>
