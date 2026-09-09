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

    {{-- Filter Pencarian & Kriteria Aspirasi --}}
    <form method="GET" class="mb-5 flex flex-wrap items-center gap-3">
        <div class="relative">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama responden..."
                class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-xs focus:outline-none focus:border-[#1E715B] w-52 sm:w-60 shadow-xs">
        </div>
        
        <select name="district_id" class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs focus:outline-none focus:border-[#1E715B] shadow-xs">
            <option value="">Semua Kecamatan</option>
            @foreach($districts as $d)
            <option value="{{ $d->id }}" {{ request('district_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
            @endforeach
        </select>

        <select name="has_akta" class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs focus:outline-none focus:border-[#1E715B] shadow-xs">
            <option value="">Status Akta Kelahiran</option>
            <option value="Ya" {{ request('has_akta') == 'Ya' ? 'selected' : '' }}>Memiliki Akta</option>
            <option value="Tidak" {{ request('has_akta') == 'Tidak' ? 'selected' : '' }}>Belum Memiliki Akta</option>
        </select>

        <button type="submit" class="rounded-xl bg-[#1E715B] hover:bg-[#165b49] px-4 py-2 text-xs font-bold text-white shadow-xs transition cursor-pointer">
            Filter Data
        </button>

        @if(request()->anyFilled(['search', 'district_id', 'has_akta']))
        <a href="{{ route('admin.aspirations.index') }}" class="rounded-xl border border-gray-200 bg-white px-3.5 py-2 text-xs text-gray-600 hover:bg-gray-50 transition">
            Reset
        </a>
        @endif
    </form>

    {{-- Table Khusus Isu Kuesioner & Aspirasi --}}
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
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
                        $age = !empty($resp?->dob) ? \Carbon\Carbon::parse($resp->dob)->age : null;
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
                                {{ $genderLabel }} &bull; {{ $age ? $age . ' Thn' : '-' }}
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
                                <form action="{{ route('admin.aspirations.destroy', $a) }}" method="POST" onsubmit="return confirm('Hapus data aspirasi ini?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1 text-gray-400 hover:text-rose-600 transition" title="Hapus">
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
