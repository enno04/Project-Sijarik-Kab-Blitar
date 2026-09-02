<x-admin-layout title="Manajemen Pengguna">
    <div class="mb-5 flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">Manajemen Pengguna</h2>
            <p class="text-sm text-gray-500">Kelola akses admin panel SI JARIK</p>
        </div>
        <a href="{{ route('admin.users.create') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700 transition">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Pengguna
        </a>
    </div>

    

    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
        <table class="w-full text-sm whitespace-nowrap">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">#</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Nama</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Email</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Bergabung</th>
                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($users as $u)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-3 text-gray-400">{{ $users->firstItem() + $loop->index }}</td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-gray-900 flex items-center justify-center text-white text-xs font-bold">
                                {{ strtoupper(substr($u->name, 0, 1)) }}
                            </div>
                            <span class="font-medium text-gray-900">{{ $u->name }}</span>
                            @if($u->id === auth()->id())
                            <span class="text-xs bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full">Anda</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-5 py-3 text-gray-600">{{ $u->email }}</td>
                    <td class="px-5 py-3 text-gray-400">{{ $u->created_at->format('d M Y') }}</td>
                    <td class="px-5 py-3 flex items-center gap-3">
                        <a href="{{ route('admin.users.edit', $u) }}" class="text-sm text-gray-600 hover:text-gray-900 underline">Ubah</a>
                        @if($u->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="delete-form m-0" data-confirm="Hapus pengguna ini?">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-sm text-red-500 hover:text-red-700 underline">Hapus</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-5 py-16 text-center text-gray-400 text-sm">Belum ada pengguna</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
</x-admin-layout>