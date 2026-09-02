<x-admin-layout title="Data Aspirasi">
    <div class="mb-5 flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">Data Aspirasi</h2>
            <p class="text-sm text-gray-500">Rekap jawaban kuesioner dari seluruh responden</p>
        </div>
    </div>

    

    <form method="GET" class="mb-5 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama responden..."
            class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm focus:outline-none focus:border-gray-900 w-56">
        <button type="submit" class="rounded-xl bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700 transition">Cari</button>
        @if(request('search'))
        <a href="{{ route('admin.aspirations.index') }}" class="rounded-xl border border-gray-200 px-4 py-2 text-sm text-gray-600 hover:bg-gray-50 transition">Reset</a>
        @endif
    </form>

    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
        <table class="w-full text-sm whitespace-nowrap">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">No</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Nama Responden</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Kecamatan</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Tanggal Isi</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($aspirations as $a)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-3 text-gray-400">{{ $aspirations->firstItem() + $loop->index }}</td>
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $a->respondent->name ?? '-' }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $a->respondent->district->name ?? '-' }}</td>
                    <td class="px-5 py-3 text-gray-400">{{ $a->created_at->format('d M Y') }}</td>
                    <td class="px-5 py-3 flex items-center gap-3">
                        <a href="{{ route('admin.aspirations.show', $a) }}" class="text-sm text-gray-600 hover:text-gray-900 underline">Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-5 py-16 text-center text-gray-400 text-sm">Belum ada data aspirasi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    </div>
    <div class="mt-4">{{ $aspirations->links() }}</div>
</x-admin-layout>