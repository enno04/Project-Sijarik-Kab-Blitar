<x-admin-layout title="Data Responden">
    <div class="mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold font-serif text-[#1C1917]">Data Responden</h2>
            <p class="text-xs sm:text-sm text-gray-500 font-normal mt-1 leading-relaxed">Daftar profil demografi seluruh anak yang telah mengisi kuesioner</p>
        </div>
        <div class="px-3 py-1 bg-emerald-50 border border-emerald-200 rounded-xl text-xs font-mono font-bold text-[#1E715B]">
            Total: {{ $respondents->total() }} Responden Terdaftar
        </div>
    </div>

    {{-- Filter Profil Demografi --}}
    <form method="GET" class="mb-5 flex flex-wrap items-center gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama responden..."
            class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-xs focus:outline-none focus:border-[#1E715B] w-52 sm:w-60 shadow-xs">
        
        <select name="district_id" class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs focus:outline-none focus:border-[#1E715B] shadow-xs">
            <option value="">Semua Kecamatan</option>
            @foreach($districts as $d)
            <option value="{{ $d->id }}" {{ request('district_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
            @endforeach
        </select>

        <select name="education_status" class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs focus:outline-none focus:border-[#1E715B] shadow-xs">
            <option value="">Semua Status Sekolah</option>
            <option value="Bersekolah" {{ request('education_status') == 'Bersekolah' ? 'selected' : '' }}>Bersekolah</option>
            <option value="Putus sekolah" {{ request('education_status') == 'Putus sekolah' ? 'selected' : '' }}>Putus Sekolah</option>
            <option value="Belum pernah bersekolah" {{ request('education_status') == 'Belum pernah bersekolah' ? 'selected' : '' }}>Belum Pernah</option>
        </select>

        <button type="submit" class="rounded-xl bg-[#1E715B] hover:bg-[#165b49] px-4 py-2 text-xs font-bold text-white shadow-xs transition cursor-pointer">
            Filter Data
        </button>

        @if(request()->anyFilled(['search', 'district_id', 'education_status']))
        <a href="{{ route('admin.respondents.index') }}" class="rounded-xl border border-gray-200 bg-white px-3.5 py-2 text-xs text-gray-600 hover:bg-gray-50 transition">
            Reset
        </a>
        @endif
    </form>

    {{-- Table Khusus Profil Demografi --}}
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
                <thead class="bg-[#FDFCF8] border-b border-gray-200 font-mono text-gray-500 uppercase">
                    <tr>
                        <th class="px-4 py-3.5 w-12 text-center">No</th>
                        <th class="px-4 py-3.5 font-bold text-gray-800">Nama Lengkap</th>
                        <th class="px-4 py-3.5 font-bold text-gray-800">Usia & Gender</th>
                        <th class="px-4 py-3.5 font-bold text-gray-800">Wilayah</th>
                        <th class="px-4 py-3.5 font-bold text-gray-800">Status Pendidikan</th>
                        <th class="px-4 py-3.5 font-bold text-gray-800">Jenjang / Jalur</th>
                        <th class="px-4 py-3.5 font-bold text-gray-800">Tanggal Terdaftar</th>
                        <th class="px-4 py-3.5 text-center font-bold text-gray-800 w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($respondents as $r)
                    @php
                        $age = !empty($r->dob) ? \Carbon\Carbon::parse($r->dob)->age : null;
                        $isFemale = in_array($r->gender, ['Perempuan', 'P']);
                        $genderLabel = $isFemale ? 'Perempuan' : (in_array($r->gender, ['Laki-laki', 'L']) ? 'Laki-laki' : ($r->gender ?? '-'));
                        $statusLower = strtolower(trim($r->education_status ?? ''));
                        
                        $lastLvl = !empty($r->last_level) ? $r->last_level : ($r->aspiration?->education_and_culture['profile_status']['last_level'] ?? null);
                        $lastGrd = !empty($r->last_grade) ? $r->last_grade : ($r->aspiration?->education_and_culture['profile_status']['last_class'] ?? null);
                        $schoolNm = !empty($r->school_name) ? $r->school_name : ($r->aspiration?->education_and_culture['profile_status']['school_name'] ?? null);
                        $nonFormal = !empty($r->non_formal_level) ? $r->non_formal_level : ($r->aspiration?->education_and_culture['profile_status']['equality_program'] ?? null);
                        $formalLvl = !empty($r->formal_level) ? $r->formal_level : ($r->aspiration?->education_and_culture['profile_status']['formal_level'] ?? null);
                        $eduType = !empty($r->education_type) ? $r->education_type : ($r->aspiration?->education_and_culture['profile_status']['education_type'] ?? null);
                    @endphp
                    <tr class="hover:bg-[#FDFCF8] transition-colors">
                        <td class="px-4 py-3 text-center text-gray-400 font-mono">{{ $respondents->firstItem() + $loop->index }}</td>
                        <td class="px-4 py-3 font-bold text-gray-900 text-sm">
                            {{ $r->name }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-800">{{ $age ? $age . ' Tahun' : '-' }}</div>
                            <div class="text-[11px] text-gray-500 font-mono">
                                {{ $genderLabel }} &bull; {{ !empty($r->dob) ? \Carbon\Carbon::parse($r->dob)->format('d/m/Y') : '-' }}
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-800">{{ $r->village->name ?? '-' }}</div>
                            <div class="text-[11px] text-gray-500 font-mono">Kec. {{ $r->district->name ?? '-' }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-mono text-[10px] font-bold border
                                {{ (str_contains($statusLower, 'bersekolah') || (str_contains($statusLower, 'sekolah') && !str_contains($statusLower, 'putus') && !str_contains($statusLower, 'belum')))
                                    ? 'bg-emerald-50 text-emerald-700 border-emerald-200' 
                                    : (str_contains($statusLower, 'putus') 
                                        ? 'bg-rose-50 text-rose-700 border-rose-200' 
                                        : 'bg-amber-50 text-amber-700 border-amber-200') }}">
                                {{ $r->education_status ?? '-' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            @if(str_contains($statusLower, 'putus'))
                                <div class="font-bold text-gray-900">
                                    {{ $lastLvl ?: '-' }}
                                    @if($lastGrd)
                                        <span class="text-xs text-gray-500 font-normal">({{ $lastGrd }})</span>
                                    @endif
                                </div>
                                <div class="text-[11px] font-mono text-rose-600 font-semibold flex items-center gap-1 mt-0.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    <span>Putus Sekolah</span>
                                </div>
                            @elseif(str_contains($statusLower, 'belum'))
                                <div class="font-medium text-gray-400 italic">
                                    Belum Pernah
                                </div>
                                <div class="text-[11px] font-mono text-amber-600 font-semibold flex items-center gap-1 mt-0.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    <span>Tidak Bersekolah</span>
                                </div>
                            @else
                                @php
                                    $lvl = $formalLvl ?: ($nonFormal ?: ($lastLvl ?: '-'));
                                    $typ = $eduType ?: ($nonFormal ? 'Pendidikan Kesetaraan' : 'Formal');
                                @endphp
                                <div class="font-bold text-gray-900">
                                    {{ $lvl }}
                                </div>
                                <div class="text-[11px] text-gray-500 font-mono flex items-center gap-1.5 mt-0.5 truncate max-w-[220px]" title="{{ $schoolNm ? $typ . ' • ' . $schoolNm : $typ }}">
                                    <span>{{ $typ }}</span>
                                    @if($schoolNm)
                                        <span class="text-gray-300">&bull;</span>
                                        <span class="text-gray-700 font-sans font-medium truncate">{{ $schoolNm }}</span>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-500 font-mono text-[11px] whitespace-nowrap">
                            <div class="font-sans font-medium text-gray-700">{{ optional($r->created_at)->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</div>
                            <div class="text-[10px] text-gray-400">{{ optional($r->created_at)->timezone('Asia/Jakarta')->format('H:i') }} WIB</div>
                        </td>
                        <td class="px-4 py-3 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.respondents.show', $r) }}" 
                                   class="px-2.5 py-1 bg-white hover:bg-gray-100 border border-gray-200 rounded-lg text-gray-700 font-bold text-[11px] transition shadow-2xs">
                                    Detail
                                </a>
                                <form action="{{ route('admin.respondents.destroy', $r) }}" method="POST" onsubmit="return confirm('Hapus data responden ini? Tindakan ini juga akan menghapus aspirasi terkait.');" class="inline">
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
                        <td colspan="8" class="px-6 py-16 text-center text-gray-400">
                            <svg class="w-10 h-10 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <p class="text-xs font-mono">Belum ada data responden yang terdaftar</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $respondents->links() }}</div>
</x-admin-layout>
