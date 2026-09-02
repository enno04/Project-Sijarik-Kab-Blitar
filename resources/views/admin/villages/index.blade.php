<x-admin-layout title="Master Desa/Kelurahan">
    <div class="mb-5 flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">Master Desa/Kelurahan</h2>
            <p class="text-sm text-gray-500">Kelola data kecamatan di Kabupaten Blitar</p>
        </div>
        <a href="{{ route('admin.villages.create') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700 transition">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Desa/Kelurahan
        </a>
    </div>

    @include('admin.partials.alert')

    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">#</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Nama Desa/Kelurahan</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Jumlah Desa</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($villages as $d)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-3 text-gray-400">{{ $villages->firstItem() + $loop->index }}</td>
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $d->name }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $d->villages_count }} desa</td>
                    <td class="px-5 py-3 flex items-center gap-3">
                        <a href="{{ route('admin.villages.edit', $d) }}" class="text-sm text-gray-600 hover:text-gray-900 underline">Ubah</a>
                        <form method="POST" action="{{ route('admin.villages.destroy', $d) }}" onsubmit="return confirm('Hapus kecamatan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-sm text-red-500 hover:text-red-700 underline">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-5 py-16 text-center text-gray-400 text-sm">Belum ada data kecamatan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $villages->links() }}</div>
</x-admin-layout>