<x-admin-layout title="Ubah Desa/Kelurahan">
    <div class="max-w-lg">
        <div class="mb-5">
            <a href="{{ route('admin.wilayah.index', ['tab' => 'desa']) }}" class="text-sm text-gray-500 hover:text-gray-900">← Kembali</a>
            <h2 class="text-lg font-semibold text-gray-900 mt-1">Ubah Desa/Kelurahan</h2>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-6">
            <form method="POST" action="{{ route('admin.villages.update', $village) }}">
                @csrf @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Kecamatan</label>
                    <select name="district_id" required class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:outline-none focus:border-gray-900 focus:bg-white transition">
                        <option value="">-- Pilih Kecamatan --</option>
                        @foreach($districts as $d)
                            <option value="{{ $d->id }}" {{ old('district_id', $village->district_id) == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                        @endforeach
                    </select>
                    @error('district_id')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Desa/Kelurahan</label>
                    <input type="text" name="name" value="{{ old('name', $village->name) }}" required
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:outline-none focus:border-gray-900 focus:bg-white transition">
                    @error('name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="rounded-xl bg-gray-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-gray-700 transition">Simpan Perubahan</button>
                    <a href="{{ route('admin.wilayah.index', ['tab' => 'desa']) }}" class="rounded-xl border border-gray-200 px-5 py-2.5 text-sm text-gray-600 hover:bg-gray-50 transition">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>