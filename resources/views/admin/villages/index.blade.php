<x-admin-layout title="Master Desa/Kelurahan">
    <div class="mb-5 flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">Master Desa/Kelurahan</h2>
            <p class="text-sm text-gray-500">Kelola data desa/kelurahan di Kabupaten Blitar</p>
        </div>
        <a href="{{ route('admin.villages.create') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700 transition">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Desa/Kelurahan
        </a>
    </div>

    


    <!-- Fitur Search & Filter -->
    <div class="mb-5 bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
        <form method="GET" action="{{ route('admin.villages.index') }}" class="flex flex-col md:flex-row gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama desa/kelurahan..." class="w-full md:w-64 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-gray-400 focus:ring-2 focus:ring-gray-200 transition-all">
            <select name="district_id" class="w-full md:w-64 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-gray-400 focus:ring-2 focus:ring-gray-200 transition-all">
                <option value="">Semua Kecamatan</option>
                @foreach($districts as $d)
                    <option value="{{ $d->id }}" {{ request('district_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                @endforeach
            </select>
            <select name="sort" class="w-full md:w-40 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-gray-400 focus:ring-2 focus:ring-gray-200 transition-all">
                <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Abjad (A-Z)</option>
                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Terlama</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="px-5 py-2.5 bg-gray-900 text-white text-sm font-medium rounded-xl hover:bg-gray-800 transition-colors">Filter</button>
                @if(request('search') || request('district_id') || (request('sort') && request('sort') != 'name_asc'))
                    <a href="{{ route('admin.villages.index') }}" class="px-5 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-200 transition-colors flex items-center justify-center">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
        <table class="w-full text-sm whitespace-nowrap">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">#</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Nama Desa/Kelurahan</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Kecamatan</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($villages as $d)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-3 text-gray-400">{{ $villages->firstItem() + $loop->index }}</td>
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $d->name }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $d->district->name }}</td>
                    <td class="px-5 py-3 flex items-center gap-3">
                        <a href="{{ route('admin.villages.edit', $d) }}" class="text-sm text-gray-600 hover:text-gray-900 underline">Ubah</a>
                        <form method="POST" action="{{ route('admin.villages.destroy', $d) }}" class="delete-form m-0" data-confirm="Hapus desa/kelurahan ini?">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-sm text-red-500 hover:text-red-700 underline">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-5 py-16 text-center text-gray-400 text-sm">Belum ada data desa/kelurahan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    </div>
    <div class="mt-4">{{ $villages->links() }}</div>
</x-admin-layout>