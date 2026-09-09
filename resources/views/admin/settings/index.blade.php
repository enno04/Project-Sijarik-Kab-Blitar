<x-admin-layout title="Pengaturan Website">

    {{-- Header --}}
    <div class="mb-6">
        <h2 class="text-xl font-bold font-serif text-[#1C1917]">Pengaturan Website</h2>
        <p class="text-xs text-gray-500 mt-1">Ubah teks & informasi halaman publik secara dinamis.</p>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
    <div class="mb-4 flex items-center gap-2.5 px-4 py-3 bg-emerald-50 border border-emerald-200 rounded-xl text-sm text-emerald-800 font-medium">
        <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        {{ session('success') }}
    </div>
    @endif
    @if($errors->any())
    <div class="mb-4 px-4 py-3 bg-rose-50 border border-rose-200 rounded-xl text-sm text-rose-800">
        <p class="font-bold mb-1">Gagal menyimpan:</p>
        <ul class="list-disc list-inside space-y-0.5 text-xs">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
    @endif

    {{-- Tab System dengan Alpine.js --}}
    <div x-data="{ activeTab: '{{ session('_old_input') || $errors->any() ? (collect(['hero_title','hero_subtitle'])->intersect($errors->keys())->isNotEmpty() ? 'hero' : (collect(['fokus_01_title','fokus_02_title','latar_belakang_title','alur_01_title','cta_desc'])->intersect($errors->keys())->isNotEmpty() ? 'konten' : (collect(['contact_email','footer_text'])->intersect($errors->keys())->isNotEmpty() ? 'kontak' : 'kuesioner'))) : 'kuesioner' }}' }"
         x-init="$watch('activeTab', () => { const m = document.querySelector('main'); if (m) m.scrollTo({ top: 0, behavior: 'instant' }); })">

        {{-- Tab Navigation --}}
        <div class="flex items-center gap-1 mb-5 bg-white border border-gray-200 rounded-xl p-1 shadow-xs overflow-x-auto">
            <button type="button" @click="activeTab = 'kuesioner'"
                :class="activeTab === 'kuesioner' ? 'bg-[#1E715B] text-white shadow-sm' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'"
                class="flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold transition-all whitespace-nowrap cursor-pointer">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                Kuesioner
            </button>
            <button type="button" @click="activeTab = 'hero'"
                :class="activeTab === 'hero' ? 'bg-teal-600 text-white shadow-sm' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'"
                class="flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold transition-all whitespace-nowrap cursor-pointer">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Halaman Utama
            </button>
            <button type="button" @click="activeTab = 'konten'"
                :class="activeTab === 'konten' ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'"
                class="flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold transition-all whitespace-nowrap cursor-pointer">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                Konten Sections
            </button>
            <button type="button" @click="activeTab = 'kontak'"
                :class="activeTab === 'kontak' ? 'bg-amber-500 text-white shadow-sm' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'"
                class="flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold transition-all whitespace-nowrap cursor-pointer">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.21 12 19.79 19.79 0 0 1 1.14 3.38 2 2 0 0 1 3.11 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                Kontak & Footer
            </button>
        </div>

        {{-- Form Tunggal — semua tab di dalam satu form agar satu tombol simpan --}}
        <form id="settingsForm" action="{{ route('admin.settings.store') }}" method="POST">
            @csrf

            {{-- ═══════════════════════════════════════════════════════════
                 TAB 1: KUESIONER
            ═══════════════════════════════════════════════════════════ --}}
            <div x-show="activeTab === 'kuesioner'" x-cloak>
                <div class="bg-white border border-gray-200 rounded-2xl shadow-xs overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-gray-100 flex items-center gap-2.5 bg-[#FDFCF8]">
                        <div class="w-7 h-7 rounded-lg bg-[#1E715B]/10 flex items-center justify-center">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#1E715B" stroke-width="2.5"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-[#1C1917]">Pengaturan Kuesioner</h3>
                            <p class="text-[11px] text-gray-400">Kontrol status buka/tutup formulir pengisian</p>
                        </div>
                    </div>
                    <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1.5 uppercase tracking-wide">Status Kuesioner</label>
                            <select name="questionnaire_status" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1E715B] focus:ring-1 focus:ring-[#1E715B] transition">
                                <option value="1" {{ $settings['questionnaire_status'] ? 'selected' : '' }}>✅  BUKA — Menerima Jawaban</option>
                                <option value="0" {{ !$settings['questionnaire_status'] ? 'selected' : '' }}>🔒  TUTUP — Formulir Dikunci</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1.5 uppercase tracking-wide">Batas Waktu (Deadline)</label>
                            <input type="datetime-local" name="questionnaire_deadline" value="{{ $settings['questionnaire_deadline'] }}"
                                class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#1E715B] focus:ring-1 focus:ring-[#1E715B] transition">
                            <p class="text-[11px] text-gray-400 mt-1.5">Kosongkan jika tidak ada batas waktu otomatis.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ═══════════════════════════════════════════════════════════
                 TAB 2: HALAMAN UTAMA (HERO)
            ═══════════════════════════════════════════════════════════ --}}
            <div x-show="activeTab === 'hero'" x-cloak>
                <div class="bg-white border border-gray-200 rounded-2xl shadow-xs overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-gray-100 flex items-center gap-2.5 bg-[#FDFCF8]">
                        <div class="w-7 h-7 rounded-lg bg-teal-50 flex items-center justify-center">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0d9488" stroke-width="2.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-[#1C1917]">Konten Halaman Utama (Hero)</h3>
                            <p class="text-[11px] text-gray-400">Judul besar, sub-judul, dan teks ajakan (CTA) di landing page</p>
                        </div>
                    </div>
                    <div class="p-5 space-y-5">
                        {{-- Judul Utama --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1.5 uppercase tracking-wide">Judul Utama (Hero Title)</label>
                            <textarea name="hero_title" rows="3" required
                                class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm font-mono focus:outline-none focus:border-teal-600 focus:ring-1 focus:ring-teal-600 transition resize-none">{{ $settings['hero_title'] }}</textarea>
                            <p class="text-[11px] text-gray-400 mt-1">Boleh gunakan tag HTML: <code class="bg-gray-100 px-1 rounded">&lt;br&gt;</code> untuk baris baru, <code class="bg-gray-100 px-1 rounded">&lt;span&gt;</code> untuk gaya khusus.</p>
                        </div>

                        {{-- Sub-judul --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1.5 uppercase tracking-wide">Sub-judul / Deskripsi</label>
                            <textarea name="hero_subtitle" rows="3" required maxlength="400"
                                class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-teal-600 focus:ring-1 focus:ring-teal-600 transition resize-none">{{ $settings['hero_subtitle'] }}</textarea>
                            <p class="text-[11px] text-gray-400 mt-1 text-right">Maks. 400 karakter.</p>
                        </div>

                        <hr class="border-gray-100">

                        {{-- CTA Section --}}
                        <div class="space-y-4">
                            <p class="text-xs font-bold text-gray-500 uppercase tracking-wide">Bagian Ajakan (Call to Action)</p>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1.5">Teks Deskripsi Ajakan</label>
                                <textarea name="cta_desc" rows="2" required maxlength="300"
                                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-teal-600 focus:ring-1 focus:ring-teal-600 transition resize-none">{{ $settings['cta_desc'] }}</textarea>
                                <p class="text-[11px] text-gray-400 mt-1 text-right">Maks. 300 karakter.</p>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 mb-1.5">Badge 1</label>
                                    <input type="text" name="cta_badge_1" value="{{ $settings['cta_badge_1'] }}" required maxlength="50"
                                        class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-teal-600 focus:ring-1 focus:ring-teal-600 transition">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 mb-1.5">Badge 2</label>
                                    <input type="text" name="cta_badge_2" value="{{ $settings['cta_badge_2'] }}" required maxlength="50"
                                        class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-teal-600 focus:ring-1 focus:ring-teal-600 transition">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1.5">Teks Perhatian Khusus</label>
                                <textarea name="cta_attention" rows="2" required maxlength="400"
                                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-teal-600 focus:ring-1 focus:ring-teal-600 transition resize-none">{{ $settings['cta_attention'] }}</textarea>
                                <p class="text-[11px] text-gray-400 mt-1 text-right">Maks. 400 karakter.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ═══════════════════════════════════════════════════════════
                 TAB 3: KONTEN SECTIONS (Fokus, Latar Belakang, Alur)
            ═══════════════════════════════════════════════════════════ --}}
            <div x-show="activeTab === 'konten'" x-cloak>
                <div class="space-y-4">

                    {{-- Section: Fokus Hak Anak --}}
                    <div class="bg-white border border-gray-200 rounded-2xl shadow-xs overflow-hidden">
                        <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between bg-[#FDFCF8]">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-lg bg-blue-50 flex items-center justify-center">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-[#1C1917]">Fokus Hak Anak</h3>
                                    <p class="text-[11px] text-gray-400">2 kartu fokus di halaman utama</p>
                                </div>
                            </div>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="hidden" name="show_fokus" value="0">
                                <input type="checkbox" name="show_fokus" id="show_fokus" value="1" {{ $settings['show_fokus'] ? 'checked' : '' }}
                                    class="w-4 h-4 text-blue-600 bg-white border-gray-300 rounded focus:ring-blue-600">
                                <span class="text-xs font-semibold text-gray-600">Tampilkan</span>
                            </label>
                        </div>
                        <div class="p-5 space-y-4">
                            @foreach([['01', 'blue'], ['02', 'green']] as [$num, $color])
                            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wide mb-3">Card {{ $num }}</p>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-600 mb-1.5">Judul</label>
                                        <input type="text" name="fokus_{{ $num }}_title" value="{{ $settings['fokus_'.$num.'_title'] }}" required maxlength="100"
                                            class="w-full bg-white border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-xs font-bold text-gray-600 mb-1.5">Deskripsi</label>
                                        <textarea name="fokus_{{ $num }}_desc" rows="2" required maxlength="400"
                                            class="w-full bg-white border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition resize-none">{{ $settings['fokus_'.$num.'_desc'] }}</textarea>
                                        <p class="text-[10px] text-gray-400 mt-1 text-right">Maks. 400 karakter.</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Section: Latar Belakang --}}
                    <div class="bg-white border border-gray-200 rounded-2xl shadow-xs overflow-hidden">
                        <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between bg-[#FDFCF8]">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-lg bg-rose-50 flex items-center justify-center">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#e11d48" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-[#1C1917]">Latar Belakang Penjaringan</h3>
                                    <p class="text-[11px] text-gray-400">Judul + 3 poin bullet</p>
                                </div>
                            </div>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="hidden" name="show_latar_belakang" value="0">
                                <input type="checkbox" name="show_latar_belakang" id="show_latar_belakang" value="1" {{ $settings['show_latar_belakang'] ? 'checked' : '' }}
                                    class="w-4 h-4 text-rose-600 bg-white border-gray-300 rounded focus:ring-rose-600">
                                <span class="text-xs font-semibold text-gray-600">Tampilkan</span>
                            </label>
                        </div>
                        <div class="p-5 space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1.5 uppercase tracking-wide">Judul Section</label>
                                <input type="text" name="latar_belakang_title" value="{{ $settings['latar_belakang_title'] }}" required maxlength="150"
                                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition">
                            </div>
                            <div class="space-y-3">
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide">3 Poin Bullet</label>
                                @foreach([1, 2, 3] as $n)
                                <div class="flex items-start gap-2.5">
                                    <span class="mt-3 text-rose-400 font-bold text-base flex-shrink-0">{{ $n }}.</span>
                                    <textarea name="latar_belakang_{{ $n }}" rows="2" required maxlength="400"
                                        class="flex-1 bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition resize-none">{{ $settings['latar_belakang_'.$n] }}</textarea>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Section: Alur Kuesioner --}}
                    <div class="bg-white border border-gray-200 rounded-2xl shadow-xs overflow-hidden">
                        <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between bg-[#FDFCF8]">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-lg bg-amber-50 flex items-center justify-center">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2.5"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-[#1C1917]">Alur Kuesioner</h3>
                                    <p class="text-[11px] text-gray-400">3 langkah alur pengisian di halaman utama</p>
                                </div>
                            </div>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="hidden" name="show_alur" value="0">
                                <input type="checkbox" name="show_alur" id="show_alur" value="1" {{ $settings['show_alur'] ? 'checked' : '' }}
                                    class="w-4 h-4 text-amber-600 bg-white border-gray-300 rounded focus:ring-amber-600">
                                <span class="text-xs font-semibold text-gray-600">Tampilkan</span>
                            </label>
                        </div>
                        <div class="p-5 space-y-4">
                            @foreach([['01', 'Langkah 1'], ['02', 'Langkah 2'], ['03', 'Langkah 3']] as [$num, $label])
                            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wide mb-3">{{ $label }}</p>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-600 mb-1.5">Judul</label>
                                        <input type="text" name="alur_{{ $num }}_title" value="{{ $settings['alur_'.$num.'_title'] }}" required maxlength="100"
                                            class="w-full bg-white border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-xs font-bold text-gray-600 mb-1.5">Deskripsi</label>
                                        <textarea name="alur_{{ $num }}_desc" rows="2" required maxlength="300"
                                            class="w-full bg-white border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition resize-none">{{ $settings['alur_'.$num.'_desc'] }}</textarea>
                                        <p class="text-[10px] text-gray-400 mt-1 text-right">Maks. 300 karakter.</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- ═══════════════════════════════════════════════════════════
                 TAB 4: KONTAK & FOOTER
            ═══════════════════════════════════════════════════════════ --}}
            <div x-show="activeTab === 'kontak'" x-cloak>
                <div class="bg-white border border-gray-200 rounded-2xl shadow-xs overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-gray-100 flex items-center gap-2.5 bg-[#FDFCF8]">
                        <div class="w-7 h-7 rounded-lg bg-amber-50 flex items-center justify-center">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.21 12 19.79 19.79 0 0 1 1.14 3.38 2 2 0 0 1 3.11 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-[#1C1917]">Kontak & Footer</h3>
                            <p class="text-[11px] text-gray-400">Email, nomor telepon, dan teks footer halaman</p>
                        </div>
                    </div>
                    <div class="p-5 space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1.5 uppercase tracking-wide">Email Bantuan</label>
                                <input type="email" name="contact_email" value="{{ $settings['contact_email'] }}"
                                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition"
                                    placeholder="Kosongkan jika tidak ingin ditampilkan">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1.5 uppercase tracking-wide">Nomor Telepon</label>
                                <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] }}"
                                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition"
                                    placeholder="Kosongkan jika tidak ingin ditampilkan">
                            </div>
                        </div>

                        <label class="flex items-center gap-2.5 cursor-pointer bg-amber-50 border border-amber-200 rounded-xl px-4 py-3">
                            <input type="hidden" name="show_contact" value="0">
                            <input type="checkbox" name="show_contact" id="show_contact" value="1" {{ $settings['show_contact'] ? 'checked' : '' }}
                                class="w-4 h-4 text-amber-600 bg-white border-gray-300 rounded focus:ring-amber-600">
                            <span class="text-xs font-semibold text-gray-700">Tampilkan kotak informasi kontak di halaman utama</span>
                        </label>

                        <hr class="border-gray-100">

                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1.5 uppercase tracking-wide">Teks Hak Cipta Footer</label>
                            <input type="text" name="footer_text" value="{{ $settings['footer_text'] }}" required
                                class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition"
                                placeholder="© 2025 Bappeda Kab. Blitar. All rights reserved.">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tombol Simpan — selalu tampil di bawah tab --}}
            <div class="mt-5 flex items-center justify-between pt-4 border-t border-gray-100">
                <p class="text-xs text-gray-400 flex items-center gap-1.5">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    Klik Simpan untuk menyimpan <strong>semua tab</strong> sekaligus.
                </p>
                <button type="button" id="btnSimpanPengaturan"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#1E715B] hover:bg-[#165b49] text-white font-bold text-sm rounded-xl shadow-sm transition-all active:scale-95 cursor-pointer">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Simpan Semua Pengaturan
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const settingsForm = document.getElementById('settingsForm');
            const btnSimpan   = document.getElementById('btnSimpanPengaturan');

            // Konfirmasi sebelum simpan
            if (btnSimpan && settingsForm) {
                btnSimpan.addEventListener('click', function () {
                    Swal.fire({
                        icon: 'question',
                        title: 'Simpan Perubahan?',
                        html: 'Anda akan menyimpan seluruh pengaturan website.<br><span class="text-sm text-gray-500">Pastikan semua isian sudah benar sebelum melanjutkan.</span>',
                        showCancelButton: true,
                        confirmButtonColor: '#1E715B',
                        cancelButtonColor:  '#6b7280',
                        confirmButtonText:  '✅ Ya, Simpan',
                        cancelButtonText:   'Batal',
                        reverseButtons: true,
                        focusCancel: true,
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            settingsForm.submit();
                        }
                    });
                });
            }

            // Flash success
            @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil Disimpan!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#1E715B',
                timer: 3000,
                timerProgressBar: true
            });
            @endif

            // Validasi error dari Laravel
            @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Gagal Menyimpan!',
                html: '<ul class="text-left list-disc list-inside text-sm text-red-600">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
                confirmButtonColor: '#d33'
            });
            @endif
        });
    </script>

</x-admin-layout>
