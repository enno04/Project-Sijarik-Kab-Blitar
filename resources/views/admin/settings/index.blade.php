<x-admin-layout>
    <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black font-serif text-[#1C1917] tracking-tight mb-2">Pengaturan Website</h1>
            <p class="text-sm text-gray-500">Ubah teks dan informasi yang tampil di halaman publik secara dinamis.</p>
        </div>
        <div class="w-full md:w-96 relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            <input type="text" id="settingSearch" placeholder="Cari pengaturan (misal: fokus, alur, footer)..." class="w-full bg-white border-2 border-[#1C1917] rounded-xl pl-10 pr-4 py-2.5 font-medium text-sm focus:outline-none focus:ring-2 focus:ring-[#1E715B]/20 focus:border-[#1E715B] shadow-[2px_2px_0px_0px_#1C1917] transition-all" autocomplete="off">
        </div>
    </div>



    <form action="{{ route('admin.settings.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Empty State untuk Search -->
        <div id="no-search-results" style="display: none;" class="bg-white border-2 border-[#1C1917] rounded-xl shadow-[4px_4px_0px_0px_#1C1917] p-12 flex-col items-center justify-center text-center">
            <svg class="w-16 h-16 text-amber-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <h3 class="text-xl font-bold font-serif text-[#1C1917] mb-2">Pengaturan Tidak Ditemukan</h3>
            <p class="text-gray-500 text-sm max-w-md mx-auto">Tidak ada kartu pengaturan yang berisi kata kunci yang Anda cari. Coba gunakan istilah lain yang lebih umum.</p>
        </div>

        <!-- Bagian 1: Pengaturan Kuesioner -->
        <div class="bg-white border-2 border-[#1C1917] rounded-xl shadow-[4px_4px_0px_0px_#1C1917] overflow-hidden setting-card">
            <div class="bg-[#F9F8F6] px-6 py-4 border-b-2 border-[#1C1917] flex items-center gap-3">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="text-[#1E715B]"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                <h2 class="text-lg font-bold text-[#1C1917]">Pengaturan Kuesioner</h2>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Status Kuesioner</label>
                    <select name="questionnaire_status" class="w-full bg-[#FDFCF8] border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-[#1E715B] focus:ring-2 focus:ring-[#1E715B]/20 transition-all font-medium">
                        <option value="1" {{ $settings['questionnaire_status'] ? 'selected' : '' }}>BUKA - Menerima Jawaban</option>
                        <option value="0" {{ !$settings['questionnaire_status'] ? 'selected' : '' }}>TUTUP - Formulir Dikunci</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Batas Waktu Pengisian (Deadline)</label>
                    <input type="datetime-local" name="questionnaire_deadline" value="{{ $settings['questionnaire_deadline'] }}" class="w-full bg-[#FDFCF8] border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-[#1E715B] focus:ring-2 focus:ring-[#1E715B]/20 transition-all font-medium">
                    <p class="text-xs text-gray-500 mt-2">Kosongkan jika tidak ada batas waktu otomatis.</p>
                </div>
            </div>
        </div>

        
        
        
        <!-- Bagian 2: Konten Halaman Depan (Hero) -->
        <div class="bg-white border-2 border-[#1C1917] rounded-xl shadow-[4px_4px_0px_0px_#1C1917] overflow-hidden setting-card">
            <div class="bg-[#F9F8F6] px-6 py-4 border-b-2 border-[#1C1917] flex items-center gap-3">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="text-teal-600"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><line x1="10" y1="9" x2="8" y2="9"/></svg>
                <h2 class="text-lg font-bold text-[#1C1917]">Konten Halaman Utama (Hero)</h2>
            </div>
            <div class="p-6 space-y-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Judul Utama</label>
                    <textarea name="hero_title" rows="3" required class="w-full bg-[#FDFCF8] border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 transition-all font-mono text-sm">{{ $settings['hero_title'] }}</textarea>
                    <p class="text-[11px] text-gray-500 mt-2 font-medium">Anda dapat menggunakan tag HTML seperti &lt;br&gt; untuk baris baru, atau &lt;span&gt; untuk gaya khusus (contoh teks hijau miring).</p>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Sub-judul / Deskripsi Utama</label>
                    <textarea name="hero_subtitle" rows="3" required maxlength="400" class="w-full bg-[#FDFCF8] border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 transition-all font-medium">{{ $settings['hero_subtitle'] }}</textarea>
                    <p class="text-[10px] text-gray-500 mt-1 text-right">Maks. 400 karakter.</p>
                </div>
            </div>
        </div>

        <!-- Bagian 3: Fokus Hak Anak -->
        <div class="bg-white border-2 border-[#1C1917] rounded-xl shadow-[4px_4px_0px_0px_#1C1917] overflow-hidden setting-card">
            <div class="bg-[#F9F8F6] px-6 py-4 border-b-2 border-[#1C1917] flex items-center gap-3">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="text-blue-600"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
                <h2 class="text-lg font-bold text-[#1C1917]">Konten 01: Fokus Hak Anak</h2>
            </div>
            <div class="p-6 space-y-8">
                <div class="flex items-center gap-3 bg-gray-50 p-4 rounded-xl border border-gray-200">
                    <input type="hidden" name="show_fokus" value="0">
                    <input type="checkbox" name="show_fokus" id="show_fokus" value="1" {{ $settings['show_fokus'] ? 'checked' : '' }} class="w-5 h-5 text-blue-600 bg-white border-gray-300 rounded focus:ring-blue-600">
                    <label for="show_fokus" class="text-sm font-bold text-gray-800 cursor-pointer">Tampilkan Bagian Fokus Hak Anak di Halaman Utama</label>
                </div>
                
                <!-- Fokus 01 -->
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 relative">
                    <div class="absolute -top-3 -left-3 w-8 h-8 bg-blue-100 border-2 border-blue-300 text-blue-700 font-bold rounded-full flex items-center justify-center text-sm shadow-sm">01</div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pl-4">
                        <div class="md:col-span-1">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Judul (Card 01)</label>
                            <input type="text" name="fokus_01_title" value="{{ $settings['fokus_01_title'] }}" required maxlength="100" class="w-full bg-white border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all font-medium">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi (Card 01)</label>
                            <textarea name="fokus_01_desc" rows="3" required maxlength="400" class="w-full bg-white border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all font-medium">{{ $settings['fokus_01_desc'] }}</textarea>
                            <p class="text-[10px] text-gray-500 mt-1 text-right">Maks. 400 karakter.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Fokus 02 -->
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 relative">
                    <div class="absolute -top-3 -left-3 w-8 h-8 bg-[#1E715B]/20 border-2 border-[#1E715B]/40 text-[#1E715B] font-bold rounded-full flex items-center justify-center text-sm shadow-sm">02</div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pl-4">
                        <div class="md:col-span-1">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Judul (Card 02)</label>
                            <input type="text" name="fokus_02_title" value="{{ $settings['fokus_02_title'] }}" required maxlength="100" class="w-full bg-white border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-[#1E715B] focus:ring-2 focus:ring-[#1E715B]/20 transition-all font-medium">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi (Card 02)</label>
                            <textarea name="fokus_02_desc" rows="3" required maxlength="400" class="w-full bg-white border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-[#1E715B] focus:ring-2 focus:ring-[#1E715B]/20 transition-all font-medium">{{ $settings['fokus_02_desc'] }}</textarea>
                            <p class="text-[10px] text-gray-500 mt-1 text-right">Maks. 400 karakter.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bagian 4: Latar Belakang Penjaringan -->
        <div class="bg-white border-2 border-[#1C1917] rounded-xl shadow-[4px_4px_0px_0px_#1C1917] overflow-hidden setting-card">
            <div class="bg-[#F9F8F6] px-6 py-4 border-b-2 border-[#1C1917] flex items-center gap-3">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="text-rose-600"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
                <h2 class="text-lg font-bold text-[#1C1917]">Konten 03: Latar Belakang</h2>
            </div>
            <div class="p-6 space-y-6">
                <div class="flex items-center gap-3 bg-gray-50 p-4 rounded-xl border border-gray-200">
                    <input type="hidden" name="show_latar_belakang" value="0">
                    <input type="checkbox" name="show_latar_belakang" id="show_latar_belakang" value="1" {{ $settings['show_latar_belakang'] ? 'checked' : '' }} class="w-5 h-5 text-rose-600 bg-white border-gray-300 rounded focus:ring-rose-600">
                    <label for="show_latar_belakang" class="text-sm font-bold text-gray-800 cursor-pointer">Tampilkan Bagian Latar Belakang di Halaman Utama</label>
                </div>
                
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Judul Latar Belakang</label>
                    <input type="text" name="latar_belakang_title" value="{{ $settings['latar_belakang_title'] }}" required maxlength="150" class="w-full bg-[#FDFCF8] border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-rose-600 focus:ring-2 focus:ring-rose-600/20 transition-all font-medium">
                </div>
                
                <div class="space-y-4">
                    <label class="block text-sm font-bold text-gray-700">Tiga Poin Latar Belakang (Bullet Points)</label>
                    
                    <div class="flex items-start gap-3">
                        <span class="mt-3 text-rose-400 font-bold text-xl">&bull;</span>
                        <textarea name="latar_belakang_1" rows="2" required maxlength="400" class="flex-1 bg-[#FDFCF8] border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-rose-600 focus:ring-2 focus:ring-rose-600/20 transition-all font-medium">{{ $settings['latar_belakang_1'] }}</textarea>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="mt-3 text-rose-400 font-bold text-xl">&bull;</span>
                        <textarea name="latar_belakang_2" rows="2" required maxlength="400" class="flex-1 bg-[#FDFCF8] border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-rose-600 focus:ring-2 focus:ring-rose-600/20 transition-all font-medium">{{ $settings['latar_belakang_2'] }}</textarea>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="mt-3 text-rose-400 font-bold text-xl">&bull;</span>
                        <textarea name="latar_belakang_3" rows="2" required maxlength="400" class="flex-1 bg-[#FDFCF8] border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-rose-600 focus:ring-2 focus:ring-rose-600/20 transition-all font-medium">{{ $settings['latar_belakang_3'] }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bagian 5: Teks Alur Kuesioner (Card 01, 02, 03) -->
        <div class="bg-white border-2 border-[#1C1917] rounded-xl shadow-[4px_4px_0px_0px_#1C1917] overflow-hidden setting-card">
            <div class="bg-[#F9F8F6] px-6 py-4 border-b-2 border-[#1C1917] flex items-center gap-3">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="text-blue-600"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
                <h2 class="text-lg font-bold text-[#1C1917]">Konten 04: Alur Kuesioner</h2>
            </div>
            <div class="p-6 space-y-8">
                <div class="flex items-center gap-3 bg-gray-50 p-4 rounded-xl border border-gray-200">
                    <input type="hidden" name="show_alur" value="0">
                    <input type="checkbox" name="show_alur" id="show_alur" value="1" {{ $settings['show_alur'] ? 'checked' : '' }} class="w-5 h-5 text-amber-600 bg-white border-gray-300 rounded focus:ring-amber-600">
                    <label for="show_alur" class="text-sm font-bold text-gray-800 cursor-pointer">Tampilkan Bagian Alur Kuesioner di Halaman Utama</label>
                </div>
                
                <!-- Alur 01 -->
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 relative">
                    <div class="absolute -top-3 -left-3 w-8 h-8 bg-blue-100 border-2 border-blue-300 text-blue-700 font-bold rounded-full flex items-center justify-center text-sm shadow-sm">01</div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pl-4">
                        <div class="md:col-span-1">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Judul (Card 01)</label>
                            <input type="text" name="alur_01_title" value="{{ $settings['alur_01_title'] }}" required maxlength="100" class="w-full bg-white border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all font-medium">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi (Card 01)</label>
                            <textarea name="alur_01_desc" rows="2" required maxlength="300" class="w-full bg-white border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all font-medium">{{ $settings['alur_01_desc'] }}</textarea>
                            <p class="text-[10px] text-gray-500 mt-1 text-right">Maks. 300 karakter agar tampilan tidak berantakan.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Alur 02 -->
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 relative">
                    <div class="absolute -top-3 -left-3 w-8 h-8 bg-[#1E715B]/20 border-2 border-[#1E715B]/40 text-[#1E715B] font-bold rounded-full flex items-center justify-center text-sm shadow-sm">02</div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pl-4">
                        <div class="md:col-span-1">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Judul (Card 02)</label>
                            <input type="text" name="alur_02_title" value="{{ $settings['alur_02_title'] }}" required maxlength="100" class="w-full bg-white border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-[#1E715B] focus:ring-2 focus:ring-[#1E715B]/20 transition-all font-medium">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi (Card 02)</label>
                            <textarea name="alur_02_desc" rows="2" required maxlength="300" class="w-full bg-white border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-[#1E715B] focus:ring-2 focus:ring-[#1E715B]/20 transition-all font-medium">{{ $settings['alur_02_desc'] }}</textarea>
                            <p class="text-[10px] text-gray-500 mt-1 text-right">Maks. 300 karakter agar tampilan tidak berantakan.</p>
                        </div>
                    </div>
                </div>

                <!-- Alur 03 -->
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 relative">
                    <div class="absolute -top-3 -left-3 w-8 h-8 bg-amber-100 border-2 border-amber-300 text-amber-700 font-bold rounded-full flex items-center justify-center text-sm shadow-sm">03</div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pl-4">
                        <div class="md:col-span-1">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Judul (Card 03)</label>
                            <input type="text" name="alur_03_title" value="{{ $settings['alur_03_title'] }}" required maxlength="100" class="w-full bg-white border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-amber-600 focus:ring-2 focus:ring-amber-600/20 transition-all font-medium">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi (Card 03)</label>
                            <textarea name="alur_03_desc" rows="2" required maxlength="300" class="w-full bg-white border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-amber-600 focus:ring-2 focus:ring-amber-600/20 transition-all font-medium">{{ $settings['alur_03_desc'] }}</textarea>
                            <p class="text-[10px] text-gray-500 mt-1 text-right">Maks. 300 karakter agar tampilan tidak berantakan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        
        <!-- Bagian 6: Ajakan (Call to Action) -->
        <div class="bg-white border-2 border-[#1C1917] rounded-xl shadow-[4px_4px_0px_0px_#1C1917] overflow-hidden setting-card">
            <div class="bg-[#F9F8F6] px-6 py-4 border-b-2 border-[#1C1917] flex items-center gap-3">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="text-indigo-600"><path d="M12 5v14"/><path d="m19 12-7 7-7-7"/></svg>
                <h2 class="text-lg font-bold text-[#1C1917]">Konten 05: Penutup & Ajakan</h2>
            </div>
            <div class="p-6 space-y-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi ("Luangkan Waktu...")</label>
                    <textarea name="cta_desc" rows="2" required maxlength="300" class="w-full bg-[#FDFCF8] border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 transition-all font-medium">{{ $settings['cta_desc'] }}</textarea>
                    <p class="text-[10px] text-gray-500 mt-1 text-right">Maks. 300 karakter.</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Lencana 1 (Badge)</label>
                        <input type="text" name="cta_badge_1" value="{{ $settings['cta_badge_1'] }}" required maxlength="50" class="w-full bg-[#FDFCF8] border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 transition-all font-medium">
                        <p class="text-[10px] text-gray-500 mt-1 text-right">Maks. 50 karakter.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Lencana 2 (Badge)</label>
                        <input type="text" name="cta_badge_2" value="{{ $settings['cta_badge_2'] }}" required maxlength="50" class="w-full bg-[#FDFCF8] border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 transition-all font-medium">
                        <p class="text-[10px] text-gray-500 mt-1 text-right">Maks. 50 karakter.</p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Teks Perhatian Khusus</label>
                    <textarea name="cta_attention" rows="3" required maxlength="400" class="w-full bg-[#FDFCF8] border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 transition-all font-medium">{{ $settings['cta_attention'] }}</textarea>
                    <p class="text-[10px] text-gray-500 mt-1 text-right">Maks. 400 karakter.</p>
                </div>
            </div>
        </div>

        <!-- Bagian 7: Informasi Kontak & Footer -->
        <div class="bg-white border-2 border-[#1C1917] rounded-xl shadow-[4px_4px_0px_0px_#1C1917] overflow-hidden setting-card">
            <div class="bg-[#F9F8F6] px-6 py-4 border-b-2 border-[#1C1917] flex items-center gap-3">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="text-amber-600"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                <h2 class="text-lg font-bold text-[#1C1917]">Kontak & Footer</h2>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Email Bantuan</label>
                        <input type="email" name="contact_email" value="{{ $settings['contact_email'] }}" class="w-full bg-[#FDFCF8] border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-amber-600 focus:ring-2 focus:ring-amber-600/20 transition-all font-medium">
                        <p class="text-[11px] text-gray-500 mt-2 font-medium">Kosongkan jika tidak ingin menampilkan email.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Nomor Telepon</label>
                        <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] }}" class="w-full bg-[#FDFCF8] border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-amber-600 focus:ring-2 focus:ring-amber-600/20 transition-all font-medium">
                        <p class="text-[11px] text-gray-500 mt-2 font-medium">Kosongkan jika tidak ingin menampilkan nomor telepon.</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-3 bg-gray-50 p-4 rounded-xl border border-gray-200">
                    <input type="hidden" name="show_contact" value="0">
                    <input type="checkbox" name="show_contact" id="show_contact" value="1" {{ $settings['show_contact'] ? 'checked' : '' }} class="w-5 h-5 text-[#1E715B] bg-white border-gray-300 rounded focus:ring-[#1E715B]">
                    <label for="show_contact" class="text-sm font-bold text-gray-800 cursor-pointer">Tampilkan Kotak Informasi Kontak di Halaman Utama</label>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Teks Hak Cipta Footer</label>
                    <input type="text" name="footer_text" value="{{ $settings['footer_text'] }}" required class="w-full bg-[#FDFCF8] border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-amber-600 focus:ring-2 focus:ring-amber-600/20 transition-all font-medium">
                </div>
            </div>
        </div>

        <div class="flex justify-end pt-4">
            <button type="submit" class="flex items-center gap-2 px-8 py-4 bg-[#1E715B] text-white font-bold text-lg border-2 border-[#1C1917] rounded-xl shadow-[4px_4px_0px_0px_#1C1917] hover:shadow-[2px_2px_0px_0px_#1C1917] hover:translate-x-[2px] hover:translate-y-[2px] active:translate-x-[4px] active:translate-y-[4px] active:shadow-none transition-all">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Simpan Pengaturan
            </button>
        </div>
    </form>

    <script>
        // Handle Laravel Flash Success
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#1E715B',
                timer: 3000,
                timerProgressBar: true
            });
        @endif

        // Handle Laravel Validation Errors
        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Gagal Menyimpan!',
                html: '<ul class="text-left list-disc list-inside text-sm text-red-600">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
                confirmButtonColor: '#d33'
            });
        @endif

        // Intercept HTML5 Validation (required fields) to use SweetAlert instead of default browser popup
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            if(form) {
                form.addEventListener('invalid', function(e) {
                    e.preventDefault(); // Prevent default browser popup
                    Swal.fire({
                        icon: 'warning',
                        title: 'Data Belum Lengkap',
                        text: 'Mohon periksa kembali, pastikan semua kolom yang wajib sudah terisi dengan benar.',
                        confirmButtonColor: '#1E715B'
                    });
                }, true); // Use capture phase
            }
        });
    </script>

    <script>
        // Smart Search Settings with Highlight
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('settingSearch');
            const settingCards = document.querySelectorAll('.setting-card');
            const noResultsState = document.getElementById('no-search-results');
            
            function escapeRegExp(string) {
                return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            }
            
            function highlightText(element, term) {
                if (!term) return;
                const safeTerm = escapeRegExp(term);
                const regex = new RegExp(`(${safeTerm})`, 'gi');
                
                // Target labels, headings, and paragraphs inside the card
                const highlightableTags = ['h2', 'label', 'p'];
                
                highlightableTags.forEach(tag => {
                    const els = element.querySelectorAll(tag);
                    els.forEach(el => {
                        if (!el.hasAttribute('data-original')) {
                            el.setAttribute('data-original', el.innerHTML);
                        }
                        
                        const originalHtml = el.getAttribute('data-original');
                        const tempDiv = document.createElement('div');
                        tempDiv.innerHTML = originalHtml;
                        
                        function walkTextNodes(node) {
                            if (node.nodeType === 3) {
                                const text = node.nodeValue;
                                if (regex.test(text)) {
                                    const span = document.createElement('span');
                                    span.innerHTML = text.replace(regex, '<mark class="bg-yellow-300 text-yellow-900 rounded-sm px-1">$1</mark>');
                                    node.parentNode.replaceChild(span, node);
                                }
                            } else if (node.nodeType === 1 && node.nodeName !== 'MARK') {
                                Array.from(node.childNodes).forEach(walkTextNodes);
                            }
                        }
                        
                        walkTextNodes(tempDiv);
                        el.innerHTML = tempDiv.innerHTML;
                    });
                });
            }

            function clearHighlights(element) {
                const els = element.querySelectorAll('[data-original]');
                els.forEach(el => {
                    el.innerHTML = el.getAttribute('data-original');
                });
                const inputs = element.querySelectorAll('input, textarea, select');
                inputs.forEach(input => {
                    input.style.backgroundColor = '';
                    input.style.borderColor = '';
                    input.style.color = '';
                });
            }

            if(searchInput && settingCards.length > 0) {
                searchInput.addEventListener('input', function(e) {
                    const term = e.target.value.toLowerCase().trim();
                    let matchCount = 0;
                    
                    settingCards.forEach(card => {
                        clearHighlights(card);

                        if (term === '') {
                            card.style.display = '';
                            matchCount++;
                            return;
                        }
                        
                        const text = card.textContent.toLowerCase();
                        let inputValueMatch = false;
                        const inputs = card.querySelectorAll('input, textarea, select');
                        inputs.forEach(input => {
                            if(input.value && input.value.toLowerCase().includes(term)) {
                                inputValueMatch = true;
                                input.style.backgroundColor = '#fef08a'; // yellow-200
                                input.style.borderColor = '#eab308'; // yellow-500
                                input.style.color = '#713f12'; // yellow-900
                            } else {
                                input.style.backgroundColor = '';
                                input.style.borderColor = '';
                                input.style.color = '';
                            }
                        });

                        if (text.includes(term) || inputValueMatch) {
                            card.style.display = '';
                            matchCount++;
                            highlightText(card, term);
                        } else {
                            card.style.display = 'none';
                        }
                    });

                    if (noResultsState) {
                        noResultsState.style.display = matchCount === 0 ? 'flex' : 'none';
                    }
                });
            }
        });
    </script>

</x-admin-layout>
