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
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50 has-[:checked]:font-bold text-center transition-all">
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
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50 has-[:checked]:font-bold text-center transition-all">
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
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="education_and_culture.gadget_allowed" value="{{ $opt }}" class="sr-only">
                        <span class="text-sm text-gray-800">{{ $opt }}</span>
                    </label>
                    @endforeach
                </div>
                @error('education_and_culture.gadget_allowed') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror

                {{-- 4. Jika Ya, kepemilikan gadget Ananda? --}}
                <div x-show="education_and_culture?.gadget_allowed === 'Ya'" style="{{ ($education_and_culture['gadget_allowed'] ?? '') === 'Ya' ? '' : 'display: none;' }}" class="mt-4 p-4 bg-indigo-50/50 border @error('education_and_culture.gadget_ownership') border-red-400 bg-rose-50/60 @else border-indigo-200 @enderror rounded-sm animate-in fade-in">
                    <label class="block text-xs sm:text-sm font-bold text-indigo-900 mb-2">4. Jika Ya, kepemilikan gadget Ananda?</label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                        @foreach(['Milik Sendiri', 'Pinjam Orang tua', 'Milik bersama dengan saudara/orang tua'] as $own)
                        <label class="flex items-center gap-2 p-2 bg-white border border-indigo-100 rounded-sm text-xs cursor-pointer hover:bg-indigo-100/50 has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-100">
                            <input type="radio" wire:model.live="education_and_culture.gadget_ownership" value="{{ $own }}" class="w-3.5 h-3.5 text-indigo-600">
                            <span class="text-gray-800">{{ $own }}</span>
                        </label>
                        @endforeach
                    </div>
                    @error('education_and_culture.gadget_ownership') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
                </div>
            </div>

            {{-- 6. Apa aktivitas yang paling sering Ananda lakukan selain belajar? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('education_and_culture.frequent_leisure_activity') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">5. Apa aktivitas yang paling sering Ananda lakukan selain belajar? (Pilih salah satu)</label>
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
                    <label class="flex items-center justify-center p-2 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50 text-center transition-all">
                        <input type="radio" wire:model.live="education_and_culture.frequent_leisure_activity" value="{{ $la }}" class="sr-only">
                        <span class="text-xs text-gray-800">{{ $la }}</span>
                    </label>
                    @endforeach
                </div>
                @error('education_and_culture.frequent_leisure_activity') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 7. Diluar untuk belajar, penggunaan gadget paling sering untuk ? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('education_and_culture.gadget_main_usage') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">6. Diluar untuk belajar, penggunaan gadget paling sering untuk ?</label>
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
                    <label class="flex items-center gap-2.5 p-2 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50 transition-all">
                        <input type="radio" wire:model.live="education_and_culture.gadget_main_usage" value="{{ $gu }}" class="w-3.5 h-3.5 text-indigo-600">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $gu }}</span>
                    </label>
                    @endforeach
                </div>
                @error('education_and_culture.gadget_main_usage') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror

                {{-- 8. Jika Ananda main game online, apa jenis game yang sering dimainkan ? --}}
                <div x-show="education_and_culture?.gadget_main_usage === 'Main game online'" style="{{ ($education_and_culture['gadget_main_usage'] ?? '') === 'Main game online' ? '' : 'display: none;' }}" class="mt-4 p-4 bg-purple-50/50 border @error('education_and_culture.game_genres') border-red-400 bg-rose-50/60 @else border-purple-200 @enderror rounded-sm space-y-2 animate-in fade-in">
                    <label class="block text-xs sm:text-sm font-bold text-purple-900 mb-2">7. Jika Ananda main game online, apa jenis game yang sering dimainkan ? (Pilih minimal 1)</label>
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
                        <label class="flex items-center gap-2 p-2 bg-white border border-purple-100 rounded-sm text-xs cursor-pointer hover:bg-purple-100/50 has-[:checked]:border-purple-600 has-[:checked]:bg-purple-100">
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
                <label class="block text-sm font-bold text-gray-800 mb-3">8. Kegiatan apa yang ingin lebih banyak difasilitasi pemerintah?</label>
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
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50 has-[:checked]:font-bold text-center transition-all">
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
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50 has-[:checked]:font-bold text-center transition-all">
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
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50 has-[:checked]:font-bold text-center transition-all">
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
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50 has-[:checked]:font-bold text-center transition-all">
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
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="special_protection.gadget_usage_duration" value="{{ $dur }}" class="sr-only">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $dur }}</span>
                    </label>
                    @endforeach
                </div>
                @error('special_protection.gadget_usage_duration') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 6. Selama menggunakan internet, apakah Ananda pernah mengalami hal berikut ? --}}
            <div class="pt-6 border-t border-[#EAE5D9]">
                <label class="block text-sm font-bold text-gray-800 mb-1">5. Selama menggunakan internet, apakah Ananda pernah mengalami hal berikut ?</label>
                @php
                    $netExp = [
                        'Melihat iklan judi',
                        'Melihat tayangan atau iklan tidak sopan',
                        'Ditipu',
                        'Dibully',
                        'Dimintai uang/pulsa',
                        'Diancam',
                        'Diajak bertemu',
                        'Diperlihatkan atau dikirimi gambar/foto/ video tidak sopan',
                        'Diminta mengirim/ membuat foto/ video tidak sopan'
                    ];
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-3">
                    @foreach($netExp as $ne)
                    <label class="flex items-center gap-2 p-2 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50 transition-all text-xs">
                        <input type="checkbox" wire:model.live="special_protection.internet_experiences" value="{{ $ne }}" class="w-4 h-4 rounded text-rose-600 focus:ring-rose-500">
                        <span class="text-gray-800">{{ $ne }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- 7. Apakah Ananda pernah mengalami kekerasan baik secara verbal, psikis, maupun fisik? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('special_protection.experienced_violence') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">6. Apakah Ananda pernah mengalami kekerasan baik secara verbal, psikis, maupun fisik?</label>
                <div class="grid grid-cols-2 gap-3 max-w-xs">
                    @foreach(['Ya', 'Tidak'] as $opt)
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="special_protection.experienced_violence" value="{{ $opt }}" class="sr-only">
                        <span class="text-sm text-gray-800">{{ $opt }}</span>
                    </label>
                    @endforeach
                </div>
                @error('special_protection.experienced_violence') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror

                <div x-show="special_protection?.experienced_violence === 'Ya'" style="{{ ($special_protection['experienced_violence'] ?? '') === 'Ya' ? '' : 'display: none;' }}" class="mt-4 p-4 bg-rose-50/70 border border-rose-200 rounded-sm space-y-4 animate-in fade-in">
                    <div>
                        <label class="block text-xs font-bold text-rose-900 mb-1">7. Apakah Ananda pernah mengalami hal-hal sebagai berikut?</label>
                        <p class="text-[11px] text-gray-500 mb-2 italic">Jika Ananda merasa tidak nyaman, Ananda dapat meninggalkan pertanyaan ini.</p>
                        @php
                            $physicalList = ['Dicubit', 'Dijewer', 'Dijambak (ditarik rambutnya)', 'Dipukul', 'Ditendang', 'Diinjak', 'Ditampar', 'Didorong', 'Dikurung', 'Ditarik'];
                        @endphp
                        <div class="flex flex-wrap gap-2">
                            @foreach($physicalList as $pl)
                            <label class="flex items-center gap-1.5 px-2.5 py-1.5 bg-white border border-rose-200 rounded-sm text-xs cursor-pointer has-[:checked]:bg-rose-600 has-[:checked]:text-white">
                                <input type="checkbox" wire:model.live="special_protection.physical_violence" value="{{ $pl }}" class="sr-only">
                                <span>{{ $pl }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-3 border-t border-rose-200">
                        <label class="block text-xs font-bold text-rose-900 mb-1">8. Siapa yang paling sering melakukannya? (Jawaban Boleh Lebih Dari Satu)</label>
                        @php
                            $actors = ['Ayah', 'Ibu', 'Kakak/Adik', 'Kakek/Nenek', 'Asisten Rumah Tangga', 'Saudara Lainnya', 'Teman'];
                        @endphp
                        <div class="flex flex-wrap gap-2 mt-2">
                            @foreach($actors as $act)
                            <label class="flex items-center gap-1.5 px-2.5 py-1.5 bg-white border border-rose-200 rounded-sm text-xs cursor-pointer has-[:checked]:bg-rose-600 has-[:checked]:text-white">
                                <input type="checkbox" wire:model.live="special_protection.violence_actors" value="{{ $act }}" class="sr-only">
                                <span>{{ $act }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-3 border-t border-rose-200">
                        <label class="block text-xs font-bold text-rose-900 mb-1">9. Pengalaman kekerasan psikis/verbal yang pernah dialami:</label>
                        @php
                            $psychList = ['Dibandingkan dengan anak lain', 'Dibully', 'Dipelototin', 'Dibentak', 'Dimarahi', 'Dihina', 'Diusir', 'Dipermalukan'];
                        @endphp
                        <div class="flex flex-wrap gap-2">
                            @foreach($psychList as $psl)
                            <label class="flex items-center gap-1.5 px-2.5 py-1.5 bg-white border border-rose-200 rounded-sm text-xs cursor-pointer has-[:checked]:bg-rose-600 has-[:checked]:text-white">
                                <input type="checkbox" wire:model.live="special_protection.psychological_violence" value="{{ $psl }}" class="sr-only">
                                <span>{{ $psl }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- 12. Situasi yang Ananda alami saat ini ? (pilih salah satu) --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('special_protection.current_situation') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">10. Situasi yang Ananda alami saat ini ? (Pilih salah satu)</label>
                @php
                    $situations = [
                        'Senang lebih dekat dengan orang tua',
                        'Senang memiliki waktu bersama lebih banyak dengan orang tua',
                        'Senang memiliki kesempatan belajar dengan orang tua lebih banyak',
                        'Senang memiliki waktu luang untuk menyalurkan hobi lebih banyak',
                        'Senang memiliki waktu lebih banyak untuk membantu orang tua',
                        'Kurang nyaman karena orang tua kurang perhatian',
                        'Lebih nyaman sendiri'
                    ];
                @endphp
                <div class="space-y-2">
                    @foreach($situations as $sit)
                    <label class="flex items-start gap-3 p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50 transition-all">
                        <input type="radio" wire:model.live="special_protection.current_situation" value="{{ $sit }}" class="mt-0.5 w-4 h-4 text-rose-600">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $sit }}</span>
                    </label>
                    @endforeach
                </div>
                @error('special_protection.current_situation') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 13. Jika mengalami kekerasan, kemana pertama kali Ananda meminta pertolongan ? Pilih salah satu --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('special_protection.report_to') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">11. Jika mengalami kekerasan, kemana pertama kali Ananda meminta pertolongan ? (Pilih salah satu)</label>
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
                    <label class="flex items-center gap-2 p-2 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50 transition-all text-xs">
                        <input type="radio" wire:model.live="special_protection.report_to" value="{{ $rep }}" class="w-3.5 h-3.5 text-rose-600">
                        <span class="text-gray-800">{{ $rep }}</span>
                    </label>
                    @endforeach
                </div>
                @error('special_protection.report_to') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 14. Apa harapan Ananda untuk perbaikan perlindungan anak di Kabupaten Blitar ? --}}
            <div class="pt-6 border-t border-[#EAE5D9]">
                <label class="block text-sm font-bold text-gray-900 mb-2">12. Apa harapan Ananda untuk perbaikan perlindungan anak di Kabupaten Blitar ?</label>
                <textarea wire:model.live.debounce.300ms="special_protection.wishes" rows="4" class="w-full p-4 bg-[#FDFCF8] border border-[#EAE5D9] rounded-sm focus:outline-none focus:border-[#1E715B] text-sm text-gray-800 placeholder-gray-400" placeholder="Tuliskan harapan Ananda di sini..."></textarea>
            </div>
        </div>
    </div>
</div>
