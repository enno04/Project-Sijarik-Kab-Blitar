<x-admin-layout title="Tambah Kecamatan">
    <div class="max-w-lg">
        <div class="mb-5">
            <a href="{{ route('admin.wilayah.index', ['tab' => 'kecamatan']) }}" class="text-sm text-gray-500 hover:text-gray-900">← Kembali</a>
            <h2 class="text-lg font-semibold text-gray-900 mt-1">Tambah Kecamatan</h2>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-6">
            <form method="POST" action="{{ route('admin.districts.store') }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Kecamatan</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:outline-none focus:border-gray-900 focus:bg-white transition"
                        placeholder="cth: Kanigoro">
                    @error('name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="rounded-xl bg-gray-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-gray-700 transition">Simpan</button>
                    <a href="{{ route('admin.wilayah.index', ['tab' => 'kecamatan']) }}" class="rounded-xl border border-gray-200 px-5 py-2.5 text-sm text-gray-600 hover:bg-gray-50 transition">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>