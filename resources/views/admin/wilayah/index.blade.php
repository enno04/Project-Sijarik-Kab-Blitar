<x-admin-layout title="Data Wilayah">
    <div x-data="{ activeTab: '{{ request('tab', 'kecamatan') }}' }"
         x-init="$watch('activeTab', () => { const m = document.querySelector('main'); if (m) m.scrollTo({ top: 0, behavior: 'instant' }); })">
        <div class="mb-5">
            <h2 class="text-xl font-bold font-serif text-[#1C1917]">Data Wilayah</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola data terpusat untuk seluruh kecamatan dan desa/kelurahan di Kabupaten Blitar.</p>
        </div>

        <!-- Panduan Info Box -->
        <div class="mb-6" x-data="{ infoOpen: false }">
            <button @click="infoOpen = !infoOpen" class="w-full flex items-center justify-between bg-blue-50 border border-blue-200 px-5 py-4 rounded-xl text-blue-800 font-bold hover:bg-blue-100 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-300">
                <div class="flex items-center gap-3">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><path d="M12 16v-4"></path><path d="M12 8h.01"></path></svg>
                    <span>Panduan Penggunaan Data Wilayah</span>
                </div>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="transition-transform duration-200" :class="infoOpen ? 'rotate-180' : ''"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </button>
            <div x-show="infoOpen" x-transition x-cloak class="mt-2 bg-[#F4F8FA] border border-blue-100 p-5 rounded-xl text-sm text-blue-900 leading-relaxed shadow-sm">
                <p class="mb-3"><strong>Fungsi Dashboard:</strong> Halaman ini adalah pusat pengelolaan struktur wilayah yang akan tampil sebagai pilihan di form kuesioner responden. Hubungan datanya adalah: <span class="font-bold">Setiap Desa/Kelurahan harus berada di dalam sebuah Kecamatan.</span></p>
                <div class="border-t border-blue-200 pt-3">
                    <p class="font-bold mb-2">Langkah Penambahan Data Wilayah Baru:</p>
                    <ol class="list-decimal pl-5 space-y-1.5 text-blue-800">
                        <li><strong>Tambah Kecamatan:</strong> Pastikan Anda membuka tab <span class="bg-blue-100 px-1.5 py-0.5 rounded text-xs font-bold">Data Kecamatan</span>, lalu klik tombol tambah dan isikan nama kecamatannya (misal: Kesamben).</li>
                        <li><strong>Tambah Desa:</strong> Setelah kecamatannya ada, pindah ke tab <span class="bg-blue-100 px-1.5 py-0.5 rounded text-xs font-bold">Data Desa / Kelurahan</span>. Klik tombol tambah, <strong>pilih dahulu kecamatannya dari daftar <em>dropdown</em></strong>, baru ketikkan nama desanya (misal: Siraman).</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Header: Tabs & Actions -->
        <div class="flex flex-wrap items-center justify-between border-b-2 border-gray-100 mb-6 pb-2 gap-4">
            <!-- Custom Tabs -->
            <div class="flex flex-wrap gap-2">
                <button @click="activeTab = 'kecamatan'" 
                    :class="activeTab === 'kecamatan' ? 'bg-[#1C1917] text-white border-[#1C1917]' : 'bg-white text-gray-500 border-transparent hover:bg-gray-50'"
                    class="px-6 py-2.5 rounded-xl font-bold text-sm transition-all border-2">
                    Data Kecamatan
                </button>
                <button @click="activeTab = 'desa'" 
                    :class="activeTab === 'desa' ? 'bg-[#1E715B] text-white border-[#1E715B]' : 'bg-white text-gray-500 border-transparent hover:bg-gray-50'"
                    class="px-6 py-2.5 rounded-xl font-bold text-sm transition-all border-2">
                    Data Desa / Kelurahan
                </button>
            </div>
            
            <!-- Actions -->
            <div class="flex items-center gap-2 h-11">
                <a x-show="activeTab === 'kecamatan'"  x-cloak href="{{ route('admin.districts.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#1C1917] px-4 py-2 text-sm font-bold text-white hover:bg-gray-800 transition">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah Kecamatan
                </a>
                <a x-show="activeTab === 'desa'"  x-cloak href="{{ route('admin.villages.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#1E715B] px-4 py-2 text-sm font-bold text-white hover:bg-opacity-90 transition">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah Desa
                </a>
            </div>
        </div>

        <!-- TAB KECAMATAN -->
        <div x-show="activeTab === 'kecamatan'"  x-cloak>


            <div class="mb-5 bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
                <form method="GET" action="{{ route('admin.wilayah.index') }}" class="flex flex-col md:flex-row gap-3">
                    <input type="hidden" name="tab" value="kecamatan">
                    <!-- Preserve Village params -->
                    @if(request()->filled('v_page'))<input type="hidden" name="v_page" value="{{ request('v_page') }}">@endif
                    @if(request()->filled('v_search'))<input type="hidden" name="v_search" value="{{ request('v_search') }}">@endif
                    @if(request()->filled('v_sort'))<input type="hidden" name="v_sort" value="{{ request('v_sort') }}">@endif
                    @if(request()->filled('v_district_id'))<input type="hidden" name="v_district_id" value="{{ request('v_district_id') }}">@endif
                    
                    <input type="text" name="d_search" value="{{ request('d_search') }}" placeholder="Cari nama kecamatan..." class="w-full md:w-64 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-gray-400 focus:ring-2 focus:ring-gray-200 transition-all">
                    <select name="d_sort" class="w-full md:w-48 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-gray-400 focus:ring-2 focus:ring-gray-200 transition-all">
                        <option value="name_asc" {{ request('d_sort') == 'name_asc' ? 'selected' : '' }}>Sesuai Abjad (A-Z)</option>
                        <option value="newest" {{ request('d_sort') == 'newest' ? 'selected' : '' }}>Terbaru Dibuat</option>
                        <option value="oldest" {{ request('d_sort') == 'oldest' ? 'selected' : '' }}>Terlama Dibuat</option>
                    </select>
                    <div class="flex gap-2">
                        <button type="submit" class="px-5 py-2.5 bg-gray-900 text-white text-sm font-medium rounded-xl hover:bg-gray-800 transition-colors">Cari</button>
                        @if(request('d_search') || (request('d_sort') && request('d_sort') != 'name_asc'))
                            <a href="{{ route('admin.wilayah.index', ['tab' => 'kecamatan', 'v_page' => request('v_page'), 'v_search' => request('v_search'), 'v_sort' => request('v_sort'), 'v_district_id' => request('v_district_id')]) }}" class="px-5 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-200 transition-colors flex items-center justify-center">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm whitespace-nowrap">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-5 py-3 text-left font-semibold text-gray-600">No</th>
                                <th class="px-5 py-3 text-left font-semibold text-gray-600">Nama Kecamatan</th>
                                <th class="px-5 py-3 text-left font-semibold text-gray-600">Jumlah Desa</th>
                                <th class="px-5 py-3 text-left font-semibold text-gray-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($districts as $d)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-5 py-3 text-gray-400">{{ $districts->firstItem() + $loop->index }}</td>
                                <td class="px-5 py-3 font-medium text-gray-900">{{ $d->name }}</td>
                                <td class="px-5 py-3 text-gray-600">{{ $d->villages_count }} desa</td>
                                <td class="px-5 py-3 flex items-center gap-3">
                                    <a href="{{ route('admin.districts.edit', $d) }}" class="text-sm text-gray-600 hover:text-gray-900 underline">Ubah</a>
                                    <form method="POST" action="{{ route('admin.districts.destroy', $d) }}" class="delete-form m-0" data-confirm="Hapus kecamatan ini?">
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
            </div>
            <div class="mt-4">{{ $districts->appends(['tab' => 'kecamatan'])->links() }}</div>
        </div>

        <!-- TAB DESA / KELURAHAN -->
        <div x-show="activeTab === 'desa'"  x-cloak>


            <div class="mb-5 bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
                <form method="GET" action="{{ route('admin.wilayah.index') }}" class="flex flex-col md:flex-row gap-3">
                    <input type="hidden" name="tab" value="desa">
                    <!-- Preserve District params -->
                    @if(request()->filled('d_page'))<input type="hidden" name="d_page" value="{{ request('d_page') }}">@endif
                    @if(request()->filled('d_search'))<input type="hidden" name="d_search" value="{{ request('d_search') }}">@endif
                    @if(request()->filled('d_sort'))<input type="hidden" name="d_sort" value="{{ request('d_sort') }}">@endif
                    
                    <input type="text" name="v_search" value="{{ request('v_search') }}" placeholder="Cari desa/kelurahan..." class="w-full md:w-64 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-gray-400 focus:ring-2 focus:ring-gray-200 transition-all">
                    <select name="v_district_id" class="w-full md:w-56 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-gray-400 focus:ring-2 focus:ring-gray-200 transition-all">
                        <option value="">Semua Kecamatan</option>
                        @foreach($allDistricts as $d)
                            <option value="{{ $d->id }}" {{ request('v_district_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                        @endforeach
                    </select>
                    <select name="v_sort" class="w-full md:w-40 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-gray-400 focus:ring-2 focus:ring-gray-200 transition-all">
                        <option value="name_asc" {{ request('v_sort') == 'name_asc' ? 'selected' : '' }}>Abjad (A-Z)</option>
                        <option value="newest" {{ request('v_sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="oldest" {{ request('v_sort') == 'oldest' ? 'selected' : '' }}>Terlama</option>
                    </select>
                    <div class="flex gap-2">
                        <button type="submit" class="px-5 py-2.5 bg-gray-900 text-white text-sm font-medium rounded-xl hover:bg-gray-800 transition-colors">Filter</button>
                        @if(request('v_search') || request('v_district_id') || (request('v_sort') && request('v_sort') != 'name_asc'))
                            <a href="{{ route('admin.wilayah.index', ['tab' => 'desa', 'd_page' => request('d_page'), 'd_search' => request('d_search'), 'd_sort' => request('d_sort')]) }}" class="px-5 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-200 transition-colors flex items-center justify-center">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm whitespace-nowrap">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-5 py-3 text-left font-semibold text-gray-600">No</th>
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
            <div class="mt-4">{{ $villages->appends(['tab' => 'desa'])->links() }}</div>
        </div>

    </div>
</x-admin-layout>
