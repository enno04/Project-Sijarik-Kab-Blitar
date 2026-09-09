{{-- LANGKAH 5: IV. Pendidikan, Waktu Luang dan Kegiatan Budaya & V. Perlindungan Khusus --}}
<div class="mb-6 border-b border-[#EAE5D9] pb-4">
    <div class="text-xs font-mono text-[#1E715B] font-bold tracking-[0.2em] uppercase mb-1 sm:mb-2">Langkah 5 dari {{ $maxSteps }}</div>
    <div class="text-xs sm:text-sm font-semibold tracking-wide text-gray-500 font-sans mb-1">Pemenuhan Hak dan Perlindungan Anak</div>
    <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold font-serif text-[#1C1917]">IV. Pendidikan, Waktu Luang dan Kegiatan Budaya &amp; V. Perlindungan Khusus</h2>
</div>

@if($this->stepHasErrors(5))
<div class="step-error-banner mb-6 p-4 bg-rose-50 border-2 border-rose-300 rounded-sm text-rose-900 animate-in fade-in flex items-start gap-3 shadow-xs">
    <x-lucide-alert-triangle class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" />
    <div>
        <h4 class="font-bold text-sm text-rose-900">Perhatian: Formulir Belum Lengkap</h4>
        <p class="text-xs text-rose-700 mt-0.5 leading-relaxed font-medium">
            Lengkapi isian bertanda merah di bawah ini sebelum mengirimkan kuesioner.
        </p>
    </div>
</div>
@endif

<div class="space-y-8">
    {{-- ==================== IV. Pendidikan, Waktu Luang dan Kegiatan Budaya ==================== --}}
    <div class="bg-white border border-[#EAE5D9] rounded-sm p-4 sm:p-6 md:p-8 shadow-xs">
        <div class="flex items-center gap-3 pb-3 border-b border-[#EAE5D9] mb-6">
            <span class="px-2.5 py-1 bg-indigo-100 text-indigo-800 font-mono font-bold text-xs rounded-sm">IV</span>
            <h3 class="text-base sm:text-lg font-bold text-gray-900 font-serif">IV. Pendidikan, Waktu Luang dan Kegiatan Budaya</h3>
        </div>

        <div class="space-y-6">
            {{-- 1. Apakah Ananda merasa nyaman belajar di sekolah? --}}
            <div class="p-3 rounded-sm @error('education_and_culture.comfortable_at_school') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">1. Apakah Ananda merasa nyaman belajar di sekolah?</label>
                <div class="grid grid-cols-2 gap-3 max-w-xs">
                    @foreach(['Ya', 'Tidak'] as $opt)
                    <label wire:key="cas-{{ \Illuminate\Support\Str::slug($opt) }}" class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="education_and_culture.comfortable_at_school" value="{{ $opt }}" class="sr-only">
                        <span class="text-sm text-gray-800">{{ $opt }}</span>
                    </label>
                    @endforeach
                </div>
                @error('education_and_culture.comfortable_at_school') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 2. Fasilitas sekolah apakah yg paling perlu diperbaiki di sekolah Ananda? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('education_and_culture.school_facility_to_improve') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">2. Fasilitas sekolah apakah yg paling perlu diperbaiki di sekolah Ananda? (Pilih salah satu)</label>
                @php
                    $schoolFacilities = [
                        'Toilet',
                        'Kantin',
                        'Perpustakaan',
                        'Internet',
                        'Laboratorium',
                        'Lapangan olahraga',
                        'Ruang Kelas',
                        'Tempat parkir'
                    ];
                @endphp
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                    @foreach($schoolFacilities as $sf)
                    <label wire:key="sfti-{{ \Illuminate\Support\Str::slug($sf) }}" class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="education_and_culture.school_facility_to_improve" value="{{ $sf }}" class="sr-only">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $sf }}</span>
                    </label>
                    @endforeach
                </div>
                @error('education_and_culture.school_facility_to_improve') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 3. Apakah Ananda diijinkan menggunakan gadget selain untuk belajar ? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('education_and_culture.gadget_allowed') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">3. Apakah Ananda diijinkan menggunakan gadget selain untuk belajar ?</label>
                <div class="grid grid-cols-2 gap-3 max-w-xs">
                    @foreach(['Ya', 'Tidak'] as $opt)
                    <label wire:key="ga-{{ \Illuminate\Support\Str::slug($opt) }}" class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" 
                               wire:model.live="education_and_culture.gadget_allowed" 
                               value="{{ $opt }}" 
                               class="sr-only" 
                               @click="'{{ $opt }}' === 'Ya' ? scrollToRevealed('block-gadget-ownership') : null">
                        <span class="text-sm text-gray-800">{{ $opt }}</span>
                    </label>
                    @endforeach
                </div>
                @error('education_and_culture.gadget_allowed') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror

                {{-- 4. Jika Ya, kepemilikan gadget Ananda? --}}
                <div id="block-gadget-ownership" x-show="education_and_culture?.gadget_allowed === 'Ya'" style="{{ ($education_and_culture['gadget_allowed'] ?? '') === 'Ya' ? '' : 'display: none;' }}" class="mt-4 p-4 bg-indigo-50/50 border @error('education_and_culture.gadget_ownership') border-red-400 bg-rose-50/60 @else border-indigo-200 @enderror rounded-sm animate-in fade-in">
                    <label class="block text-xs sm:text-sm font-bold text-indigo-900 mb-2">4. Jika Ya, kepemilikan gadget Ananda?</label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                        @foreach(['Milik Sendiri', 'Pinjam Orang tua', 'Milik bersama dengan saudara/orang tua'] as $own)
                        <label wire:key="go-{{ \Illuminate\Support\Str::slug($own) }}" class="flex items-center gap-2 p-2 bg-white border border-indigo-100 rounded-sm text-xs cursor-pointer hover:bg-indigo-100/50 has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-100">
                            <input type="radio" wire:model.live="education_and_culture.gadget_ownership" value="{{ $own }}" class="w-3.5 h-3.5 text-indigo-600">
                            <span class="text-gray-800">{{ $own }}</span>
                        </label>
                        @endforeach
                    </div>
                    @error('education_and_culture.gadget_ownership') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
                </div>
            </div>

            {{-- 5. Apakah Orangtua/ Lingkungan sekitar Ananda menjelaskan manfaat dan dampak negatif penggunaan gadget? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('education_and_culture.gadget_impact_explained') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-1">5. Apakah Orangtua/ Lingkungan sekitar Ananda menjelaskan manfaat dan dampak negatif penggunaan gadget?</label>
                <p class="text-xs text-gray-500 mb-3 leading-relaxed">Pilihlah frekuensi yang sesuai untuk setiap pihak di bawah ini (bisa memilih satu atau lebih pihak):</p>

                <div class="sm:hidden text-[11px] text-[#1E715B] font-medium flex items-center gap-1.5 mb-2.5 bg-indigo-50/80 px-2.5 py-1.5 rounded border border-indigo-200/60">
                    <x-lucide-info class="w-3.5 h-3.5 shrink-0" />
                    <span>Geser tabel ke kanan untuk melihat seluruh pilihan kolom.</span>
                </div>

                <div class="overflow-x-auto border border-[#EAE5D9] rounded-sm bg-white shadow-xs">
                    <table class="w-full text-left border-collapse min-w-[560px]">
                        <thead>
                            <tr class="bg-[#FDFCF8] border-b border-[#EAE5D9]">
                                <th class="sticky left-0 z-20 bg-[#FDFCF8] py-3 px-3 sm:px-4 text-xs font-bold text-gray-700 tracking-wide border-r border-[#EAE5D9] w-36 sm:w-44 shadow-[1px_0_0_0_#EAE5D9]">
                                    Pihak / Lingkungan
                                </th>
                                @foreach(['Tidak Pernah', 'Jarang', 'Kadang-kadang', 'Sering', 'Selalu'] as $col)
                                <th class="py-3 px-2 text-center text-xs font-bold text-gray-700 leading-tight">
                                    <span class="inline-block">{{ $col }}</span>
                                </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EAE5D9] text-xs">
                            @php
                                $impactSubjects = [
                                    'Ayah' => 'Ayah',
                                    'Ibu' => 'Ibu',
                                    'Lingkungan Sekitar' => 'Lingkungan Sekitar',
                                ];
                                $columns = ['Tidak Pernah', 'Jarang', 'Kadang-kadang', 'Sering', 'Selalu'];
                            @endphp
                            @foreach($impactSubjects as $subjKey => $subjLabel)
                            @php
                                $currentVal = $education_and_culture['gadget_impact_explained'][$subjKey] ?? '';
                                $slugKey = \Illuminate\Support\Str::slug($subjKey);
                            @endphp
                            <tr wire:key="gie-{{ $slugKey }}" class="hover:bg-indigo-50/20 transition-colors {{ !empty($currentVal) ? 'bg-indigo-50/15' : '' }}">
                                <td class="sticky left-0 z-10 bg-[#FDFCF8] py-3 px-3 sm:px-4 border-r border-[#EAE5D9] shadow-[1px_0_0_0_#EAE5D9]">
                                    <div class="flex items-center justify-between gap-1.5">
                                        <span class="text-xs sm:text-sm font-bold text-gray-800">{{ $subjLabel }}</span>
                                        @if(!empty($currentVal))
                                        <button type="button" 
                                                wire:click="$set('education_and_culture.gadget_impact_explained.{{ $subjKey }}', '')"
                                                class="text-[10px] text-gray-400 hover:text-rose-600 font-normal underline cursor-pointer"
                                                title="Kosongkan pilihan untuk {{ $subjLabel }}">
                                            Batal
                                        </button>
                                        @endif
                                    </div>
                                    @if(!empty($currentVal))
                                    <div class="text-[10px] text-indigo-700 font-medium mt-0.5 sm:hidden">
                                        Pilihan: <span class="font-bold">{{ $currentVal }}</span>
                                    </div>
                                    @endif
                                </td>
                                @foreach($columns as $col)
                                @php
                                    $isSelected = ($currentVal === $col);
                                @endphp
                                <td class="py-2.5 px-1 sm:px-2 text-center align-middle transition-colors has-[:checked]:bg-indigo-50/80 has-[:checked]:font-bold {{ $isSelected ? 'bg-indigo-50/80 font-bold' : 'hover:bg-indigo-50/30' }}">
                                    <label class="flex flex-col items-center justify-center p-2 rounded cursor-pointer group">
                                        <input type="radio" 
                                               name="gadget_impact_{{ $slugKey }}"
                                               wire:model.live="education_and_culture.gadget_impact_explained.{{ $subjKey }}" 
                                               value="{{ $col }}" 
                                               class="w-4 h-4 sm:w-4.5 sm:h-4.5 text-indigo-600 focus:ring-indigo-600 border-gray-300 cursor-pointer">
                                        <span class="sr-only">{{ $subjLabel }} - {{ $col }}</span>
                                    </label>
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @error('education_and_culture.gadget_impact_explained') 
                <span class="text-xs text-red-500 mt-2.5 flex items-center gap-1 font-bold">
                    <x-lucide-alert-circle class="w-3.5 h-3.5 shrink-0"/> {{ $message }}
                </span> 
                @enderror
            </div>

            {{-- 6. Apa aktivitas yang paling sering Ananda lakukan selain belajar? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('education_and_culture.frequent_leisure_activity') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">6. Apa aktivitas yang paling sering Ananda lakukan selain belajar? (Pilih salah satu)</label>
                @php
                    $leisureActs = [
                        'Menyanyi',
                        'Menggambar/ melukis',
                        'Mendengarkan music',
                        'Baca buku',
                        'Berkreasi',
                        'Berolahraga',
                        'Main Game',
                        'Bersosial media',
                        'Berkebun',
                        'Menonton TV',
                        'Menonton Youtube',
                        'Travelling'
                    ];
                @endphp
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    @foreach($leisureActs as $la)
                    <label wire:key="fla-{{ \Illuminate\Support\Str::slug($la) }}" class="flex items-center justify-center p-2 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50 text-center transition-all">
                        <input type="radio" wire:model.live="education_and_culture.frequent_leisure_activity" value="{{ $la }}" class="sr-only">
                        <span class="text-xs text-gray-800">{{ $la }}</span>
                    </label>
                    @endforeach
                </div>
                @error('education_and_culture.frequent_leisure_activity') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 7. Diluar untuk belajar, penggunaan gadget paling sering untuk ? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('education_and_culture.gadget_main_usage') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">7. Diluar untuk belajar, penggunaan gadget paling sering untuk ?</label>
                @php
                    $gadgetUses = [
                        'Main game online',
                        'Chatting teman',
                        'Nonton film online',
                        'Bersosial media',
                        'Nonton Youtube',
                        'Mencari informasi',
                        'Aplikasi word, power point dan pembuatan video'
                    ];
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @foreach($gadgetUses as $gu)
                    <label wire:key="gmu-{{ \Illuminate\Support\Str::slug($gu) }}" class="flex items-center gap-2.5 p-2 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50 transition-all">
                        <input type="radio" wire:model.live="education_and_culture.gadget_main_usage" value="{{ $gu }}" class="w-3.5 h-3.5 text-indigo-600" @click="'{{ $gu }}' === 'Main game online' ? scrollToRevealed('block-game-genres') : null">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $gu }}</span>
                    </label>
                    @endforeach
                </div>
                @error('education_and_culture.gadget_main_usage') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror

                {{-- 8. Jika Ananda main game online, apa jenis game yang sering dimainkan ? --}}
                <div id="block-game-genres" x-show="education_and_culture?.gadget_main_usage === 'Main game online'" style="{{ ($education_and_culture['gadget_main_usage'] ?? '') === 'Main game online' ? '' : 'display: none;' }}" class="mt-4 p-4 bg-purple-50/50 border @error('education_and_culture.game_genres') border-red-400 bg-rose-50/60 @else border-purple-200 @enderror rounded-sm space-y-2 animate-in fade-in">
                    <label class="block text-xs sm:text-sm font-bold text-purple-900 mb-2">8. Jika Ananda main game online, apa jenis game yang sering dimainkan ? (Pilih minimal 1)</label>
                    @php
                        $gameGenres = [
                            'Game perang/tembak-tembakan (contoh: Free Fire, PUBG Mobile)',
                            'Game pertarungan tim (contoh: Mobile Legends, Honor of Kings)',
                            'Game petualangan dan eksplorasi (contoh: Minecraft, Roblox)',
                            'Game simulasi (contoh: Sakura School Simulator, Toca Life World)',
                            'Game olahraga (contoh: eFootball, FC Mobile)',
                            'Game balapan',
                            'Game teka-teki/puzzle',
                            'Game kasual (contoh: Stumble Guys, Subway Surfers)',
                            'Lainnya'
                        ];
                    @endphp
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        @foreach($gameGenres as $gg)
                        <label wire:key="gg-{{ \Illuminate\Support\Str::slug($gg) }}" class="flex items-center gap-2 p-2 bg-white border border-purple-100 rounded-sm text-xs cursor-pointer hover:bg-purple-100/50 has-[:checked]:border-purple-600 has-[:checked]:bg-purple-100">
                            <input type="checkbox" wire:model.live="education_and_culture.game_genres" value="{{ $gg }}" class="w-3.5 h-3.5 rounded text-purple-600">
                            <span class="text-gray-800">{{ $gg }}</span>
                        </label>
                        @endforeach
                    </div>
                    @error('education_and_culture.game_genres') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
                </div>
            </div>

            {{-- 9. Kegiatan apa yang ingin lebih banyak difasilitasi pemerintah? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('education_and_culture.gov_activity_desired') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">9. Kegiatan apa yang ingin lebih banyak difasilitasi pemerintah?</label>
                @php
                    $govActs = [
                        'Seni',
                        'Musik',
                        'Tari',
                        'Olahraga',
                        'Robotik',
                        'Coding',
                        'Fotografi',
                        'Konten kreator',
                        'Wirausaha',
                        'E-sport'
                    ];
                @endphp
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
                    @foreach($govActs as $ga)
                    <label wire:key="gad-{{ \Illuminate\Support\Str::slug($ga) }}" class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="education_and_culture.gov_activity_desired" value="{{ $ga }}" class="sr-only">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $ga }}</span>
                    </label>
                    @endforeach
                </div>
                @error('education_and_culture.gov_activity_desired') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>
        </div>
    </div>

    {{-- ==================== V. PERLINDUNGAN KHUSUS ==================== --}}
    <div class="bg-white border border-[#EAE5D9] rounded-sm p-4 sm:p-6 md:p-8 shadow-xs">
        <div class="flex items-center gap-3 pb-3 border-b border-[#EAE5D9] mb-6">
            <span class="px-2.5 py-1 bg-rose-100 text-rose-800 font-mono font-bold text-xs rounded-sm">V</span>
            <h3 class="text-base sm:text-lg font-bold text-gray-900 font-serif">V. Perlindungan Khusus</h3>
        </div>

        <div class="space-y-6">
            {{-- 1. Apakah Ananda merasa aman dalam kehidupan sehari-hari? --}}
            <div class="p-3 rounded-sm @error('special_protection.feel_safe') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">1. Apakah Ananda merasa aman dalam kehidupan sehari-hari?</label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                    @foreach(['Selalu', 'Sering', 'Kadang-kadang', 'Tidak pernah'] as $safe)
                    <label wire:key="fs-{{ \Illuminate\Support\Str::slug($safe) }}" class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="special_protection.feel_safe" value="{{ $safe }}" class="sr-only">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $safe }}</span>
                    </label>
                    @endforeach
                </div>
                @error('special_protection.feel_safe') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 2. Menurut Ananda, di mana anak paling sering merasa tidak aman? (pilih salah satu) --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('special_protection.unsafe_place') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">2. Menurut Ananda, di mana anak paling sering merasa tidak aman? (Pilih salah satu)</label>
                @php
                    $unsafePlaces = [
                        'Rumah',
                        'Sekolah',
                        'Jalan umum',
                        'Tempat bermain',
                        'Kendaraan umum',
                        'Internet/media sosial'
                    ];
                @endphp
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                    @foreach($unsafePlaces as $up)
                    <label wire:key="up-{{ \Illuminate\Support\Str::slug($up) }}" class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="special_protection.unsafe_place" value="{{ $up }}" class="sr-only">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $up }}</span>
                    </label>
                    @endforeach
                </div>
                @error('special_protection.unsafe_place') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 3. Apakah Ananda memiliki aturan penggunaan gadget dengan orang tua ? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('special_protection.has_gadget_rules') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">3. Apakah Ananda memiliki aturan penggunaan gadget dengan orang tua ?</label>
                <div class="grid grid-cols-2 gap-3 max-w-xs">
                    @foreach(['Ya', 'Tidak'] as $opt)
                    <label wire:key="hgr-{{ \Illuminate\Support\Str::slug($opt) }}" class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="special_protection.has_gadget_rules" value="{{ $opt }}" class="sr-only">
                        <span class="text-sm text-gray-800">{{ $opt }}</span>
                    </label>
                    @endforeach
                </div>
                @error('special_protection.has_gadget_rules') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 4. Berapa lama Ananda menggunakan gadget diluar untuk kepentingan belajar ? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('special_protection.gadget_usage_duration') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">4. Berapa lama Ananda menggunakan gadget diluar untuk kepentingan belajar ?</label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                    @foreach(['kurang dari 1 jam sehari', '1-2 jam sehari', '2-5 jam sehari', 'lebih dari 5 jam sehari'] as $dur)
                    <label wire:key="gud-{{ \Illuminate\Support\Str::slug($dur) }}" class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="special_protection.gadget_usage_duration" value="{{ $dur }}" class="sr-only">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $dur }}</span>
                    </label>
                    @endforeach
                </div>
                @error('special_protection.gadget_usage_duration') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 5. Apakah Orangtua/ Lingkungan sekitar Ananda mendampingi saat main gadget? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('special_protection.gadget_accompanied') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-1">5. Apakah Orangtua/ Lingkungan sekitar Ananda mendampingi saat main gadget?</label>
                <p class="text-xs text-gray-500 mb-3 leading-relaxed">Pilihlah frekuensi yang sesuai untuk setiap pihak di bawah ini (bisa memilih satu atau lebih pihak):</p>

                <div class="sm:hidden text-[11px] text-rose-700 font-medium flex items-center gap-1.5 mb-2.5 bg-rose-50/80 px-2.5 py-1.5 rounded border border-rose-200/60">
                    <x-lucide-info class="w-3.5 h-3.5 shrink-0" />
                    <span>Geser tabel ke kanan untuk melihat seluruh pilihan kolom.</span>
                </div>

                <div class="overflow-x-auto border border-[#EAE5D9] rounded-sm bg-white shadow-xs">
                    <table class="w-full text-left border-collapse min-w-[560px]">
                        <thead>
                            <tr class="bg-[#FDFCF8] border-b border-[#EAE5D9]">
                                <th class="sticky left-0 z-20 bg-[#FDFCF8] py-3 px-3 sm:px-4 text-xs font-bold text-gray-700 tracking-wide border-r border-[#EAE5D9] w-36 sm:w-44 shadow-[1px_0_0_0_#EAE5D9]">
                                    Pihak / Lingkungan
                                </th>
                                @foreach(['Tidak Pernah', 'Jarang', 'Kadang-kadang', 'Sering', 'Selalu'] as $col)
                                <th class="py-3 px-2 text-center text-xs font-bold text-gray-700 leading-tight">
                                    <span class="inline-block">{{ $col }}</span>
                                </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EAE5D9] text-xs">
                            @php
                                $accompaniedSubjects = [
                                    'Ayah' => 'Ayah',
                                    'Ibu' => 'Ibu',
                                    'Lingkungan Sekitar' => 'Lingkungan Sekitar',
                                ];
                                $columns = ['Tidak Pernah', 'Jarang', 'Kadang-kadang', 'Sering', 'Selalu'];
                            @endphp
                            @foreach($accompaniedSubjects as $subjKey => $subjLabel)
                            @php
                                $currentVal = $special_protection['gadget_accompanied'][$subjKey] ?? '';
                                $slugKey = \Illuminate\Support\Str::slug($subjKey);
                            @endphp
                            <tr wire:key="gacc-{{ $slugKey }}" class="hover:bg-rose-50/20 transition-colors {{ !empty($currentVal) ? 'bg-rose-50/15' : '' }}">
                                <td class="sticky left-0 z-10 bg-[#FDFCF8] py-3 px-3 sm:px-4 border-r border-[#EAE5D9] shadow-[1px_0_0_0_#EAE5D9]">
                                    <div class="flex items-center justify-between gap-1.5">
                                        <span class="text-xs sm:text-sm font-bold text-gray-800">{{ $subjLabel }}</span>
                                        @if(!empty($currentVal))
                                        <button type="button" 
                                                wire:click="$set('special_protection.gadget_accompanied.{{ $subjKey }}', '')"
                                                class="text-[10px] text-gray-400 hover:text-rose-600 font-normal underline cursor-pointer"
                                                title="Kosongkan pilihan untuk {{ $subjLabel }}">
                                            Batal
                                        </button>
                                        @endif
                                    </div>
                                    @if(!empty($currentVal))
                                    <div class="text-[10px] text-rose-700 font-medium mt-0.5 sm:hidden">
                                        Pilihan: <span class="font-bold">{{ $currentVal }}</span>
                                    </div>
                                    @endif
                                </td>
                                @foreach($columns as $col)
                                @php
                                    $isSelected = ($currentVal === $col);
                                @endphp
                                <td class="py-2.5 px-1 sm:px-2 text-center align-middle transition-colors has-[:checked]:bg-rose-50/80 has-[:checked]:font-bold {{ $isSelected ? 'bg-rose-50/80 font-bold' : 'hover:bg-rose-50/30' }}">
                                    <label class="flex flex-col items-center justify-center p-2 rounded cursor-pointer group">
                                        <input type="radio" 
                                               name="gadget_accompanied_{{ $slugKey }}"
                                               wire:model.live="special_protection.gadget_accompanied.{{ $subjKey }}" 
                                               value="{{ $col }}" 
                                               class="w-4 h-4 sm:w-4.5 sm:h-4.5 text-rose-600 focus:ring-rose-600 border-gray-300 cursor-pointer">
                                        <span class="sr-only">{{ $subjLabel }} - {{ $col }}</span>
                                    </label>
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @error('special_protection.gadget_accompanied') 
                <span class="text-xs text-red-500 mt-2.5 flex items-center gap-1 font-bold">
                    <x-lucide-alert-circle class="w-3.5 h-3.5 shrink-0"/> {{ $message }}
                </span> 
                @enderror
            </div>

            {{-- 6. Selama menggunakan internet, apakah Ananda pernah mengalami hal berikut ? --}}
            <div class="pt-6 border-t border-[#EAE5D9]">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-2">
                    <label class="block text-sm font-bold text-gray-800">6. Selama menggunakan internet, apakah Ananda pernah mengalami hal berikut ?</label>
                    <button type="button" 
                            wire:click="setAllInternetExperiencesToNo" 
                            class="self-start sm:self-auto text-xs font-semibold px-2.5 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-sm border border-gray-300 transition-colors flex items-center gap-1.5 cursor-pointer shadow-2xs">
                        <x-lucide-check-check class="w-3.5 h-3.5 text-gray-600" />
                        <span>Tandai Semua "Tidak"</span>
                    </button>
                </div>
                <p class="text-xs text-gray-500 mb-3 leading-relaxed">Pilihlah jawaban <strong>Ya</strong> atau <strong>Tidak</strong> untuk setiap hal di bawah ini:</p>

                @php
                    $internetExperiencesList = [
                        'a' => 'Melihat iklan judi',
                        'b' => 'Melihat tayangan atau iklan tidak sopan',
                        'c' => 'Ditipu',
                        'd' => 'Dibully',
                        'e' => 'Dimintai uang/pulsa',
                        'f' => 'Diancam',
                        'g' => 'Diajak bertemu',
                        'h' => 'Diperlihatkan atau dikirimi gambar/foto/ video tidak sopan',
                        'i' => 'Diminta mengirim/ membuat foto/ video tidak sopan',
                    ];
                @endphp

                <div class="sm:hidden text-[11px] text-rose-700 font-medium flex items-center gap-1.5 mb-2.5 bg-rose-50/80 px-2.5 py-1.5 rounded border border-rose-200/60">
                    <x-lucide-info class="w-3.5 h-3.5 shrink-0" />
                    <span>Geser tabel ke kanan untuk melihat seluruh pilihan kolom.</span>
                </div>

                <div class="overflow-x-auto border border-[#EAE5D9] rounded-sm bg-white shadow-xs">
                    <table class="w-full text-left border-collapse min-w-[500px]">
                        <thead>
                            <tr class="bg-[#FDFCF8] border-b border-[#EAE5D9]">
                                <th class="py-3 px-3 sm:px-4 text-xs font-bold text-gray-700 tracking-wide border-r border-[#EAE5D9]">
                                    Pengalaman di Internet
                                </th>
                                <th class="py-3 px-3 text-center text-xs font-bold text-gray-700 w-24 sm:w-28 border-r border-[#EAE5D9]">
                                    Ya
                                </th>
                                <th class="py-3 px-3 text-center text-xs font-bold text-gray-700 w-24 sm:w-28">
                                    Tidak
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EAE5D9] text-xs">
                            @foreach($internetExperiencesList as $letter => $expItem)
                            @php
                                $val = $special_protection['internet_experiences'][$expItem] ?? '';
                                $slugItem = \Illuminate\Support\Str::slug($expItem);
                                $hasRowError = $errors->has("special_protection.internet_experiences.{$expItem}");
                            @endphp
                            <tr wire:key="iexp-{{ $slugItem }}" class="hover:bg-rose-50/20 transition-colors {{ $hasRowError ? 'bg-rose-50/50' : (!empty($val) ? ($val === 'Ya' ? 'bg-rose-50/30' : 'bg-emerald-50/20') : '') }}">
                                <td class="py-2.5 px-3 sm:px-4 border-r border-[#EAE5D9]">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs sm:text-sm text-gray-800 font-medium">
                                            <strong class="font-mono text-gray-700 mr-1">{{ $letter }}.</strong> {{ $expItem }}
                                        </span>
                                        @if(!empty($val))
                                        <button type="button" 
                                                wire:click="$set('special_protection.internet_experiences.{{ $expItem }}', '')"
                                                class="text-[10px] text-gray-400 hover:text-rose-600 underline cursor-pointer shrink-0"
                                                title="Kosongkan pilihan">
                                            Batal
                                        </button>
                                        @endif
                                    </div>
                                    @if($hasRowError)
                                    <span class="text-[11px] text-rose-600 font-bold mt-1 flex items-center gap-1">
                                        <x-lucide-alert-circle class="w-3 h-3 shrink-0"/> Wajib memilih Ya atau Tidak
                                    </span>
                                    @endif
                                </td>
                                <td class="py-2 px-2 text-center align-middle border-r border-[#EAE5D9] has-[:checked]:bg-rose-100/60 has-[:checked]:font-bold {{ $val === 'Ya' ? 'bg-rose-100/60 font-bold' : '' }}">
                                    <label class="flex flex-col items-center justify-center p-1.5 rounded cursor-pointer group">
                                        <input type="radio" 
                                               name="net_exp_{{ $slugItem }}"
                                               wire:model.live="special_protection.internet_experiences.{{ $expItem }}" 
                                               value="Ya" 
                                               class="w-4 h-4 sm:w-4.5 sm:h-4.5 text-rose-600 focus:ring-rose-600 border-gray-300 cursor-pointer">
                                        <span class="sr-only">{{ $expItem }} - Ya</span>
                                    </label>
                                </td>
                                <td class="py-2 px-2 text-center align-middle has-[:checked]:bg-emerald-100/50 has-[:checked]:font-bold {{ $val === 'Tidak' ? 'bg-emerald-100/50 font-bold' : '' }}">
                                    <label class="flex flex-col items-center justify-center p-1.5 rounded cursor-pointer group">
                                        <input type="radio" 
                                               name="net_exp_{{ $slugItem }}"
                                               wire:model.live="special_protection.internet_experiences.{{ $expItem }}" 
                                               value="Tidak" 
                                               class="w-4 h-4 sm:w-4.5 sm:h-4.5 text-emerald-600 focus:ring-emerald-600 border-gray-300 cursor-pointer">
                                        <span class="sr-only">{{ $expItem }} - Tidak</span>
                                    </label>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- 7. Apakah Ananda pernah mengalami kekerasan baik secara verbal, psikis, maupun fisik? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('special_protection.experienced_violence') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">7. Apakah Ananda pernah mengalami kekerasan baik secara verbal, psikis, maupun fisik?</label>
                <div class="grid grid-cols-2 gap-3 max-w-xs">
                    @foreach(['Ya', 'Tidak'] as $opt)
                    <label wire:key="ev-{{ \Illuminate\Support\Str::slug($opt) }}" class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="special_protection.experienced_violence" value="{{ $opt }}" class="sr-only" @click="'{{ $opt }}' === 'Ya' ? scrollToRevealed('block-violence-details') : null">
                        <span class="text-sm text-gray-800">{{ $opt }}</span>
                    </label>
                    @endforeach
                </div>
                @error('special_protection.experienced_violence') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror

                {{-- CONDITIONAL BLOCK: Pertanyaan 8, 9, 10, 11 jika jawaban No. 7 adalah "Ya" --}}
                <div id="block-violence-details" x-show="special_protection?.experienced_violence === 'Ya'" style="{{ ($special_protection['experienced_violence'] ?? '') === 'Ya' ? '' : 'display: none;' }}" class="mt-5 p-4 sm:p-5 bg-rose-50/50 border-2 border-rose-200 rounded-sm space-y-6 animate-in fade-in">
                    
                    {{-- 8. Apakah Ananda pernah mengalami hal-hal sebagai berikut? --}}
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <label class="block text-xs sm:text-sm font-bold text-rose-900">8. Apakah Ananda pernah mengalami hal-hal sebagai berikut?</label>
                        </div>
                        <p class="text-xs text-gray-500 mb-3 italic">Jika Ananda merasa tidak nyaman, Ananda dapat meninggalkan pertanyaan ini.</p>

                        @php
                            $physicalList = [
                                'Dicubit',
                                'Dijewer',
                                'Dijambak (ditarik rambutnya)',
                                'Dipukul',
                                'Ditendang',
                                'Diinjak',
                                'Ditampar',
                                'Didorong',
                                'Dikurung',
                                'Ditarik'
                            ];
                        @endphp

                        <div class="sm:hidden text-[11px] text-rose-700 font-medium flex items-center gap-1.5 mb-2.5 bg-rose-100/80 px-2.5 py-1.5 rounded border border-rose-200">
                            <x-lucide-info class="w-3.5 h-3.5 shrink-0" />
                            <span>Geser tabel ke kanan untuk melihat seluruh pilihan kolom.</span>
                        </div>

                        <div class="overflow-x-auto border border-rose-200 rounded-sm bg-white shadow-2xs">
                            <table class="w-full text-left border-collapse min-w-[420px]">
                                <thead>
                                    <tr class="bg-rose-50/80 border-b border-rose-200">
                                        <th class="py-2.5 px-3 sm:px-4 text-xs font-bold text-rose-900 border-r border-rose-200">
                                            Bentuk Tindakan
                                        </th>
                                        <th class="py-2.5 px-3 text-center text-xs font-bold text-rose-900 w-20 sm:w-24 border-r border-rose-200">
                                            Ya
                                        </th>
                                        <th class="py-2.5 px-3 text-center text-xs font-bold text-rose-900 w-20 sm:w-24">
                                            Tidak
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-rose-100 text-xs">
                                    @foreach($physicalList as $pl)
                                    @php
                                        $pVal = $special_protection['physical_violence'][$pl] ?? '';
                                        $pSlug = \Illuminate\Support\Str::slug($pl);
                                    @endphp
                                    <tr wire:key="phy-{{ $pSlug }}" class="hover:bg-rose-50/30 transition-colors {{ !empty($pVal) ? ($pVal === 'Ya' ? 'bg-rose-100/30' : 'bg-gray-50/40') : '' }}">
                                        <td class="py-2 px-3 sm:px-4 border-r border-rose-200">
                                            <div class="flex items-center justify-between gap-1.5">
                                                <span class="text-xs sm:text-sm text-gray-800 font-medium">{{ $pl }}</span>
                                                @if(!empty($pVal))
                                                <button type="button" 
                                                        @click="if (special_protection.physical_violence) special_protection.physical_violence['{{ $pl }}'] = ''"
                                                        wire:click="$set('special_protection.physical_violence.{{ $pl }}', '')"
                                                        class="text-[10px] text-gray-400 hover:text-rose-600 underline cursor-pointer shrink-0"
                                                        title="Kosongkan">
                                                    Batal
                                                </button>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="py-1.5 px-2 text-center align-middle border-r border-rose-200 has-[:checked]:bg-rose-100 has-[:checked]:font-bold {{ $pVal === 'Ya' ? 'bg-rose-100 font-bold' : '' }}">
                                            <label class="flex flex-col items-center justify-center p-1 rounded cursor-pointer">
                                                <input type="radio" 
                                                       name="phy_{{ $pSlug }}"
                                                       wire:model.live="special_protection.physical_violence.{{ $pl }}" 
                                                       value="Ya" 
                                                       class="w-4 h-4 text-rose-600 focus:ring-rose-600 border-gray-300 cursor-pointer">
                                                <span class="sr-only">{{ $pl }} - Ya</span>
                                            </label>
                                        </td>
                                        <td class="py-1.5 px-2 text-center align-middle has-[:checked]:bg-gray-100 has-[:checked]:font-bold {{ $pVal === 'Tidak' ? 'bg-gray-100 font-bold' : '' }}">
                                            <label class="flex flex-col items-center justify-center p-1 rounded cursor-pointer">
                                                <input type="radio" 
                                                       name="phy_{{ $pSlug }}"
                                                       wire:model.live="special_protection.physical_violence.{{ $pl }}" 
                                                       value="Tidak" 
                                                       class="w-4 h-4 text-gray-600 focus:ring-gray-600 border-gray-300 cursor-pointer">
                                                <span class="sr-only">{{ $pl }} - Tidak</span>
                                            </label>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- 9. Jika jawabannya Ananda "Ya" pada no 8, siapa yang paling sering melakukannya ? --}}
                    @if($this->hasPhysicalViolenceYes())
                    <div id="block-violence-actors" 
                         x-show="hasPhysicalYes()" 
                         x-cloak 
                         x-transition.opacity.duration.250ms 
                         class="pt-4 border-t border-rose-200">
                        <label class="block text-xs sm:text-sm font-bold text-rose-900 mb-1">9. Jika jawabannya Ananda "Ya" pada no 8, siapa yang paling sering melakukannya ?</label>
                        <p class="text-xs text-gray-500 mb-3 italic">Jawaban Boleh Lebih Dari Satu</p>
                        @php
                            $violenceActors = [
                                'Ayah',
                                'Ibu',
                                'Kakak/Adik',
                                'Kakek/Nenek',
                                'Asisten Rumah Tangga',
                                'Saudara Lainnya',
                                'Teman',
                                'Lingkungan Sekitar'
                            ];
                        @endphp
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                            @foreach($violenceActors as $va)
                            <label wire:key="va-{{ \Illuminate\Support\Str::slug($va) }}" class="flex items-center gap-2 p-2.5 bg-white border border-rose-200 rounded-sm text-xs cursor-pointer hover:bg-rose-100/50 has-[:checked]:border-rose-600 has-[:checked]:bg-rose-100 has-[:checked]:font-bold transition-all">
                                <input type="checkbox" wire:model.live="special_protection.violence_actors" value="{{ $va }}" class="w-4 h-4 rounded text-rose-600 focus:ring-rose-500">
                                <span class="text-gray-800">{{ $va }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- 10. Apakah Ananda pernah mengalami hal-hal sebagai berikut? --}}
                    <div class="pt-4 border-t border-rose-200">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <label class="block text-xs sm:text-sm font-bold text-rose-900">10. Apakah Ananda pernah mengalami hal-hal sebagai berikut?</label>
                        </div>
                        <p class="text-xs text-gray-500 mb-3 italic">Jika Ananda merasa tidak nyaman, Ananda dapat meninggalkan pertanyaan ini.</p>

                        @php
                            $psychList = [
                                'Dibandingkan dengan anak lain',
                                'Dibully',
                                'Dipelototin',
                                'Dibentak',
                                'Dimarahi',
                                'Dihina',
                                'Diusir',
                                'Dipermalukan'
                            ];
                        @endphp

                        <div class="sm:hidden text-[11px] text-rose-700 font-medium flex items-center gap-1.5 mb-2.5 bg-rose-100/80 px-2.5 py-1.5 rounded border border-rose-200">
                            <x-lucide-info class="w-3.5 h-3.5 shrink-0" />
                            <span>Geser tabel ke kanan untuk melihat seluruh pilihan kolom.</span>
                        </div>

                        <div class="overflow-x-auto border border-rose-200 rounded-sm bg-white shadow-2xs">
                            <table class="w-full text-left border-collapse min-w-[420px]">
                                <thead>
                                    <tr class="bg-rose-50/80 border-b border-rose-200">
                                        <th class="py-2.5 px-3 sm:px-4 text-xs font-bold text-rose-900 border-r border-rose-200">
                                            Bentuk Tindakan
                                        </th>
                                        <th class="py-2.5 px-3 text-center text-xs font-bold text-rose-900 w-20 sm:w-24 border-r border-rose-200">
                                            Ya
                                        </th>
                                        <th class="py-2.5 px-3 text-center text-xs font-bold text-rose-900 w-20 sm:w-24">
                                            Tidak
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-rose-100 text-xs">
                                    @foreach($psychList as $psl)
                                    @php
                                        $psyVal = $special_protection['psychological_violence'][$psl] ?? '';
                                        $psySlug = \Illuminate\Support\Str::slug($psl);
                                    @endphp
                                    <tr wire:key="psy-{{ $psySlug }}" class="hover:bg-rose-50/30 transition-colors {{ !empty($psyVal) ? ($psyVal === 'Ya' ? 'bg-rose-100/30' : 'bg-gray-50/40') : '' }}">
                                        <td class="py-2 px-3 sm:px-4 border-r border-rose-200">
                                            <div class="flex items-center justify-between gap-1.5">
                                                <span class="text-xs sm:text-sm text-gray-800 font-medium">{{ $psl }}</span>
                                                @if(!empty($psyVal))
                                                <button type="button" 
                                                        @click="if (special_protection.psychological_violence) special_protection.psychological_violence['{{ $psl }}'] = ''"
                                                        wire:click="$set('special_protection.psychological_violence.{{ $psl }}', '')"
                                                        class="text-[10px] text-gray-400 hover:text-rose-600 underline cursor-pointer shrink-0"
                                                        title="Kosongkan">
                                                    Batal
                                                </button>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="py-1.5 px-2 text-center align-middle border-r border-rose-200 has-[:checked]:bg-rose-100 has-[:checked]:font-bold {{ $psyVal === 'Ya' ? 'bg-rose-100 font-bold' : '' }}">
                                            <label class="flex flex-col items-center justify-center p-1 rounded cursor-pointer">
                                                <input type="radio" 
                                                       name="psy_{{ $psySlug }}"
                                                       wire:model.live="special_protection.psychological_violence.{{ $psl }}" 
                                                       value="Ya" 
                                                       class="w-4 h-4 text-rose-600 focus:ring-rose-600 border-gray-300 cursor-pointer">
                                                <span class="sr-only">{{ $psl }} - Ya</span>
                                            </label>
                                        </td>
                                        <td class="py-1.5 px-2 text-center align-middle has-[:checked]:bg-gray-100 has-[:checked]:font-bold {{ $psyVal === 'Tidak' ? 'bg-gray-100 font-bold' : '' }}">
                                            <label class="flex flex-col items-center justify-center p-1 rounded cursor-pointer">
                                                <input type="radio" 
                                                       name="psy_{{ $psySlug }}"
                                                       wire:model.live="special_protection.psychological_violence.{{ $psl }}" 
                                                       value="Tidak" 
                                                       class="w-4 h-4 text-gray-600 focus:ring-gray-600 border-gray-300 cursor-pointer">
                                                <span class="sr-only">{{ $psl }} - Tidak</span>
                                            </label>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- 11. Jika jawabannya Ananda "Ya" pada no 10 siapa yang melakukannya ? --}}
                    @if($this->hasPsychologicalViolenceYes())
                    <div id="block-psychological-actors" 
                         x-show="hasPsychYes()" 
                         x-cloak 
                         x-transition.opacity.duration.250ms 
                         class="pt-4 border-t border-rose-200">
                        <label class="block text-xs sm:text-sm font-bold text-rose-900 mb-1">11. Jika jawabannya Ananda "Ya" pada no 10 siapa yang melakukannya ?</label>
                        <p class="text-xs text-gray-500 mb-3 italic">Jawaban Boleh Lebih Dari Satu</p>
                        @php
                            $psychActors = [
                                'Ayah',
                                'Ibu',
                                'Kakak/Adik',
                                'Kakek/Nenek',
                                'Asisten Rumah Tangga',
                                'Saudara Lainnya',
                                'Teman',
                                'Lingkungan sekitar'
                            ];
                        @endphp
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                            @foreach($psychActors as $pa)
                            <label wire:key="pa-{{ \Illuminate\Support\Str::slug($pa) }}" class="flex items-center gap-2 p-2.5 bg-white border border-rose-200 rounded-sm text-xs cursor-pointer hover:bg-rose-100/50 has-[:checked]:border-rose-600 has-[:checked]:bg-rose-100 has-[:checked]:font-bold transition-all">
                                <input type="checkbox" wire:model.live="special_protection.psychological_actors" value="{{ $pa }}" class="w-4 h-4 rounded text-rose-600 focus:ring-rose-500">
                                <span class="text-gray-800">{{ $pa }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endif

                </div>
            </div>

            {{-- 12. Situasi yang Ananda alami saat ini ? (pilih salah satu) --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('special_protection.current_situation') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-1">12. Situasi yang Ananda alami saat ini ?</label>
                <p class="text-xs text-gray-500 mb-3 leading-relaxed">(pilih salah satu)</p>
                @php
                    $situations = [
                        'Senang lebih dekat dengan orang tua',
                        'Senang memiliki waktu bersama lebih banyak dengan orang tua',
                        'Senang memiliki kesempatan belajar dengan orang tua lebih banyak',
                        'Senang memiliki waktu luang untuk menyalurkan hobi lebih banyak',
                        'Senang memiliki waktu lebih banyak untuk membantu orang tua',
                        'Kurang nyaman karena orang tua kurang perhatian',
                        'Lebih nyaman sendiri',
                        'Kondisi di atas tidak menggambarkan kondisi saya'
                    ];
                @endphp
                <div class="space-y-2">
                    @foreach($situations as $sit)
                    <label wire:key="csit-{{ \Illuminate\Support\Str::slug($sit) }}" class="flex items-start gap-3 p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50 transition-all">
                        <input type="radio" 
                               wire:model.live="special_protection.current_situation" 
                               value="{{ $sit }}" 
                               class="mt-0.5 w-4 h-4 text-rose-600"
                               @click="'{{ $sit }}' === 'Kondisi di atas tidak menggambarkan kondisi saya' ? scrollToRevealed('block-custom-situation') : null">
                        <span class="text-xs sm:text-sm text-gray-800 {{ $sit === 'Kondisi di atas tidak menggambarkan kondisi saya' ? 'font-semibold text-gray-700' : '' }}">
                            {{ $sit }}
                        </span>
                    </label>
                    @endforeach
                </div>
                @error('special_protection.current_situation') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror

                {{-- Isian manual jika opsi kondisi tidak menggambarkan kondisi saya --}}
                <div id="block-custom-situation" 
                     x-show="special_protection?.current_situation === 'Kondisi di atas tidak menggambarkan kondisi saya'" 
                     style="{{ ($special_protection['current_situation'] ?? '') === 'Kondisi di atas tidak menggambarkan kondisi saya' ? '' : 'display: none;' }}" 
                     class="mt-3 p-4 bg-amber-50/60 border border-amber-200 rounded-sm space-y-2 animate-in fade-in">
                    <label class="block text-xs sm:text-sm font-bold text-amber-900">
                        Kondisi di atas tidak menggambarkan kondisi saya. Kondisi saya saat ini:
                    </label>
                    <textarea wire:model.live.debounce.300ms="special_protection.current_situation_custom" 
                              rows="3" 
                              class="w-full p-3 bg-white border border-amber-300 rounded-sm focus:outline-none focus:border-amber-600 text-xs sm:text-sm text-gray-800 placeholder-gray-400" 
                              placeholder="Tuliskan secara singkat situasi atau kondisi yang Ananda alami saat ini..."></textarea>
                    @error('special_protection.current_situation_custom') <span class="text-xs text-red-500 mt-1 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
                </div>
            </div>

            {{-- 13. Jika mengalami kekerasan, kemana pertama kali Ananda meminta pertolongan ? Pilih salah satu --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('special_protection.report_to') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-1">13. Jika mengalami kekerasan, kemana pertama kali Ananda meminta pertolongan ?</label>
                <p class="text-xs text-gray-500 mb-3 leading-relaxed">Pilih salah satu</p>
                @php
                    $reporters = [
                        'Teman',
                        'Orang Tua',
                        'Guru',
                        'Saudara Kandung',
                        'Anggota Keluarga Lain',
                        'Pemuka Agama',
                        'RT/RW/Kepala Desa/Lurah',
                        'KPAI (Komisi Perlindungan Anak Indonesia)',
                        'KPAD (komisi Perlindungan Anak Daerah)',
                        'UPTD PPA',
                        'PUSPAGA (Pusat Pembelajaran Keluarga)',
                        'PATBM (Perlindungan Anak Terpadu Berbasis Masyarakat)',
                        'Pekerja sosial',
                        'Psikolog di Puskesmas',
                        'Tidak mengalami',
                        'Tidak tahu melapor kemana'
                    ];
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @foreach($reporters as $rep)
                    <label wire:key="rt-{{ \Illuminate\Support\Str::slug($rep) }}" class="flex items-center gap-2 p-2 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50 transition-all text-xs">
                        <input type="radio" wire:model.live="special_protection.report_to" value="{{ $rep }}" class="w-3.5 h-3.5 text-rose-600">
                        <span class="text-gray-800">{{ $rep }}</span>
                    </label>
                    @endforeach
                </div>
                @error('special_protection.report_to') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 14. Apa harapan Ananda untuk perbaikan perlindungan anak di Kabupaten Blitar ? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('special_protection.wishes') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-900 mb-2">14. Apa harapan Ananda untuk perbaikan perlindungan anak di Kabupaten Blitar ? <span class="text-xs text-gray-500 font-normal font-sans">(Opsional)</span></label>
                <textarea wire:model.live.debounce.300ms="special_protection.wishes" rows="4" class="w-full p-4 bg-[#FDFCF8] border @error('special_protection.wishes') border-red-500 @else border-[#EAE5D9] @enderror rounded-sm focus:outline-none focus:border-[#1E715B] text-sm text-gray-800 placeholder-gray-400" placeholder="Tuliskan harapan Ananda di sini (opsional)..."></textarea>
                @error('special_protection.wishes') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>
        </div>
    </div>
</div>
