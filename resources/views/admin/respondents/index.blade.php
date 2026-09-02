<x-admin-layout title="Data Responden">
    <div class="mb-5 flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">Data Responden</h2>
            <p class="text-sm text-gray-500">Total {{ $respondents->total() }} responden terdaftar</p>
        </div>
    </div>

    

    {{-- Filter --}}
    <form method="GET" class="mb-5 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama..."
            class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm focus:outline-none focus:border-gray-900 w-48">
        <select name="district_id" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm focus:outline-none focus:border-gray-900">
            <option value="">Semua Kecamatan</option>
            @foreach($districts as $d)
            <option value="{{ $d->id }}" {{ request('district_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
            @endforeach
        </select>
        <select name="education_status" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm focus:outline-none focus:border-gray-900">
            <option value="">Semua Status</option>
            <option value="Bersekolah" {{ request('education_status') == 'Bersekolah' ? 'selected' : '' }}>Bersekolah</option>
            <option value="Putus Sekolah" {{ request('education_status') == 'Putus Sekolah' ? 'selected' : '' }}>Putus Sekolah</option>
            <option value="Belum pernah bersekolah" {{ request('education_status') == 'Belum pernah bersekolah' ? 'selected' : '' }}>Belum Pernah</option>
        </select>
        <button type="submit" class="rounded-xl bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700 transition">Cari</button>
        @if(request()->anyFilled(['search','district_id','education_status']))
        <a href="{{ route('admin.respondents.index') }}" class="rounded-xl border border-gray-200 px-4 py-2 text-sm text-gray-600 hover:bg-gray-50 transition">Reset</a>
        @endif
    </form>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
        <table class="w-full text-sm whitespace-nowrap">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">No</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Nama</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Kecamatan</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Status Pendidikan</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Tanggal</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($respondents as $r)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-3 text-gray-400">{{ $respondents->firstItem() + $loop->index }}</td>
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $r->name }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $r->district->name ?? '-' }}</td>
                    <td class="px-5 py-3">
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                            {{ $r->education_status === 'Bersekolah' ? 'bg-green-50 text-green-700' : ($r->education_status === 'Putus Sekolah' ? 'bg-red-50 text-red-700' : 'bg-gray-100 text-gray-600') }}">
                            {{ $r->education_status }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-gray-400">{{ $r->created_at->format('d M Y') }}</td>
                    <td class="px-5 py-3">
                        <a href="{{ route('admin.respondents.show', $r) }}" class="text-sm text-gray-600 hover:text-gray-900 underline">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-16 text-center text-gray-400">
                        <p class="text-sm">Belum ada data responden</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    </div>

    <div class="mt-4">{{ $respondents->links() }}</div>
</x-admin-layout>