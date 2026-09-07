{{-- LANGKAH 3: II. Lingkungan Keluarga dan Pengasuhan Alternatif --}}
<div class="mb-6 border-b border-[#EAE5D9] pb-4">
    <div class="text-xs font-mono text-[#1E715B] font-bold tracking-[0.2em] uppercase mb-1 sm:mb-2">Langkah 3 dari {{ $maxSteps }}</div>
    <div class="text-xs sm:text-sm font-semibold tracking-wide text-gray-500 font-sans mb-1">Pemenuhan Hak dan Perlindungan Anak</div>
    <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold font-serif text-[#1C1917]">II. Lingkungan Keluarga dan Pengasuhan Alternatif</h2>
</div>

@if($this->stepHasErrors(3))
<div class="step-error-banner mb-6 p-4 bg-rose-50 border-2 border-rose-300 rounded-sm text-rose-900 animate-in fade-in flex items-start gap-3 shadow-xs">
    <x-lucide-alert-triangle class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" />
    <div>
        <h4 class="font-bold text-sm text-rose-900">Perhatian: Formulir Belum Lengkap</h4>
        <p class="text-xs text-rose-700 mt-0.5 leading-relaxed font-medium">
            Lengkapi isian bertanda merah di bawah ini sebelum berpindah ke halaman selanjutnya.
        </p>
    </div>
</div>
@endif

<div class="space-y-8">
    {{-- ==================== 2.1 Lingkungan Keluarga ==================== --}}
    <div class="bg-white border border-[#EAE5D9] rounded-sm p-4 sm:p-6 md:p-8 shadow-xs">
        <div class="flex items-center gap-3 pb-3 border-b border-[#EAE5D9] mb-6">
            <span class="px-2.5 py-1 bg-amber-100 text-amber-800 font-mono font-bold text-xs rounded-sm">2.1</span>
            <h3 class="text-base sm:text-lg font-bold text-gray-900 font-serif">2.1 Lingkungan Keluarga</h3>
        </div>

        <div class="space-y-6">
            {{-- 1. Dengan siapakah Ananda tinggal saat ini? --}}
            <div class="p-3 rounded-sm @error('family_environment.lives_with') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">1. Dengan siapakah Ananda tinggal saat ini?</label>
                @php
                    $livingWith = [
                        'Orang tua',
                        'Saudara',
                        'Kakek nenek',
                        'Orang lain',
                        'Panti Asuhan',
                        'Pondok pesantren',
                        'Kos',
                        'LPKA'
                    ];
                @endphp
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                    @foreach($livingWith as $lw)
                    <label class="flex items-center justify-center p-3 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-amber-600 has-[:checked]:bg-amber-50/70 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="family_environment.lives_with" value="{{ $lw }}" class="sr-only">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $lw }}</span>
                    </label>
                    @endforeach
                </div>
                @error('family_environment.lives_with') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 2. Apakah Ananda merasa aman, nyaman, dan bahagia di lingkungan keluargamu? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('family_environment.feel_comfortable') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">2. Apakah Ananda merasa aman, nyaman, dan bahagia di lingkungan keluargamu?</label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                    @foreach(['Sangat nyaman', 'Nyaman', 'Kurang nyaman', 'Tidak nyaman'] as $comf)
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-amber-600 has-[:checked]:bg-amber-50/70 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="family_environment.feel_comfortable" value="{{ $comf }}" class="sr-only">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $comf }}</span>
                    </label>
                    @endforeach
                </div>
                @error('family_environment.feel_comfortable') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 3. Ketika mempunyai masalah, kepada siapa Ananda paling sering biasanya bercerita? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('family_environment.confide_to') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">3. Ketika mempunyai masalah, kepada siapa Ananda paling sering biasanya bercerita? (Pilih salah satu)</label>
                @php
                    $confides = [
                        'Ayah',
                        'Ibu',
                        'Saudara',
                        'Keluarga lainnya',
                        'Guru',
                        'Teman',
                        'Konselor/BK',
                        'Tidak bercerita kepada siapa pun'
                    ];
                @endphp
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                    @foreach($confides as $cf)
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-amber-600 has-[:checked]:bg-amber-50/70 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="family_environment.confide_to" value="{{ $cf }}" class="sr-only">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $cf }}</span>
                    </label>
                    @endforeach
                </div>
                @error('family_environment.confide_to') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 4. Menurut Ananda, informasi atau pengetahuan apa yang paling dibutuhkan orang tua agar anak dapat tumbuh dengan baik? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('family_environment.parent_knowledge_needed') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">4. Menurut Ananda, informasi atau pengetahuan apa yang paling dibutuhkan orang tua agar anak dapat tumbuh dengan baik? (Pilih salah satu)</label>
                @php
                    $parentKnowledge = [
                        'Cara mendidik anak tanpa kekerasan',
                        'Komunikasi dengan anak',
                        'Kesehatan mental anak',
                        'Penggunaan internet dan media sosial',
                        'Pencegahan perundungan',
                        'Pencegahan perkawinan anak',
                        'Gizi dan tumbuh kembang anak'
                    ];
                @endphp
                <div class="space-y-2">
                    @foreach($parentKnowledge as $pk)
                    <label class="flex items-start gap-3 p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-amber-600 has-[:checked]:bg-amber-50/70 transition-all">
                        <input type="radio" wire:model.live="family_environment.parent_knowledge_needed" value="{{ $pk }}" class="mt-0.5 w-4 h-4 text-amber-700">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $pk }}</span>
                    </label>
                    @endforeach
                </div>
                @error('family_environment.parent_knowledge_needed') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>
        </div>
    </div>

    {{-- ==================== 2.2 Pencegahan Perkawinan Anak ==================== --}}
    <div class="bg-white border border-[#EAE5D9] rounded-sm p-4 sm:p-6 md:p-8 shadow-xs">
        <div class="flex items-center gap-3 pb-3 border-b border-[#EAE5D9] mb-6">
            <span class="px-2.5 py-1 bg-rose-100 text-rose-800 font-mono font-bold text-xs rounded-sm">2.2</span>
            <h3 class="text-base sm:text-lg font-bold text-gray-900 font-serif">2.2 Pencegahan Perkawinan Anak</h3>
        </div>

        <div class="space-y-6">
            {{-- 1. Menurut Ananda, pada usia berapa seseorang sebaiknya menikah? --}}
            <div class="p-3 rounded-sm @error('early_marriage_prevention.ideal_marriage_age') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">1. Menurut Ananda, pada usia berapa seseorang sebaiknya menikah?</label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    @foreach(['Di bawah 19 tahun', '19 tahun atau lebih', 'Tidak tahu'] as $ageOpt)
                    <label class="flex items-center justify-center p-3 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="early_marriage_prevention.ideal_marriage_age" value="{{ $ageOpt }}" class="sr-only">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $ageOpt }}</span>
                    </label>
                    @endforeach
                </div>
                @error('early_marriage_prevention.ideal_marriage_age') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 2. Menurut Ananda, apa yang dapat menyebabkan anak menikah di usia dini ? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('early_marriage_prevention.cause_child_marriage') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">2. Menurut Ananda, apa yang dapat menyebabkan anak menikah di usia dini ? (Pilih salah satu)</label>
                @php
                    $causesEarlyMarriage = [
                        'Kesulitan ekonomi',
                        'Putus sekolah',
                        'Kurangnya pengetahuan',
                        'Dorongan keluarga',
                        'Pergaulan bebas',
                        'Keinginan sendiri'
                    ];
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @foreach($causesEarlyMarriage as $cm)
                    <label class="flex items-center gap-2.5 p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50 transition-all">
                        <input type="radio" wire:model.live="early_marriage_prevention.cause_child_marriage" value="{{ $cm }}" class="w-3.5 h-3.5 text-rose-600">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $cm }}</span>
                    </label>
                    @endforeach
                </div>
                @error('early_marriage_prevention.cause_child_marriage') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 3. Apakah Ananda pernah mendengar istilah “Anak sebagai pelopor dan pelapor ”? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('early_marriage_prevention.knows_2p') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">3. Apakah Ananda pernah mendengar istilah “Anak sebagai pelopor dan pelapor ”?</label>
                <div class="grid grid-cols-2 gap-3 max-w-xs">
                    @foreach(['Ya', 'Tidak'] as $opt)
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="early_marriage_prevention.knows_2p" value="{{ $opt }}" class="sr-only" @click="'{{ $opt }}' === 'Ya' ? scrollToRevealed('block-2p-involvement') : null">
                        <span class="text-sm text-gray-800">{{ $opt }}</span>
                    </label>
                    @endforeach
                </div>
                @error('early_marriage_prevention.knows_2p') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror

                <div id="block-2p-involvement" x-show="early_marriage_prevention?.knows_2p === 'Ya'" style="{{ ($early_marriage_prevention['knows_2p'] ?? '') === 'Ya' ? '' : 'display: none;' }}" class="mt-4 p-4 bg-rose-50/60 border border-rose-200 rounded-sm space-y-4 animate-in fade-in">
                    <div>
                        <label class="block text-xs font-bold text-rose-900 mb-2">4. Jika ya, Apakah Ananda pernah terlibat sebagai pelopor dan pelapor?</label>
                        <div class="flex gap-4">
                            @foreach(['Ya', 'Tidak'] as $ans)
                            <label class="flex items-center gap-2 text-xs text-gray-800 cursor-pointer">
                                <input type="radio" wire:model.live="early_marriage_prevention.involved_in_2p" value="{{ $ans }}" class="w-3.5 h-3.5 text-rose-600" @click="'{{ $ans }}' === 'Ya' ? scrollToRevealed('block-2p-activity') : null">
                                <span>{{ $ans }}</span>
                            </label>
                            @endforeach
                        </div>
                        @error('early_marriage_prevention.involved_in_2p') <span class="text-xs text-red-500 mt-1 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                    </div>

                    <div id="block-2p-activity" x-show="early_marriage_prevention?.involved_in_2p === 'Ya'" style="{{ ($early_marriage_prevention['involved_in_2p'] ?? '') === 'Ya' ? '' : 'display: none;' }}" class="pt-3 border-t border-rose-200">
                        <label class="block text-xs font-bold text-rose-900 mb-2">5. Jika ya, sebutkan</label>
                        @php
                            $act2p = [
                                'Mengikuti kegiatan PIK R (Pusat Informasi Konseling Remaja)',
                                'Aktiif dalam Forum Anak',
                                'Mengikuti kegiatan ekstrakurikuler sekolah',
                                'Mengikuti kegiatan karang taruna',
                                'Voluenter atau komunitas berbasis anak'
                            ];
                        @endphp
                        <div class="space-y-2">
                            @foreach($act2p as $ap)
                            <label class="flex items-center gap-2.5 p-2 bg-white border border-rose-100 rounded-sm text-xs cursor-pointer hover:bg-rose-100/50 has-[:checked]:border-rose-600 has-[:checked]:bg-rose-100">
                                <input type="radio" wire:model.live="early_marriage_prevention.activity_2p" value="{{ $ap }}" class="w-3.5 h-3.5 text-rose-600">
                                <span class="text-gray-800">{{ $ap }}</span>
                            </label>
                            @endforeach
                        </div>
                        @error('early_marriage_prevention.activity_2p') <span class="text-xs text-red-500 mt-1 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== 2.3 Ruang Publik Ramah Anak ==================== --}}
    <div class="bg-white border border-[#EAE5D9] rounded-sm p-4 sm:p-6 md:p-8 shadow-xs">
        <div class="flex items-center gap-3 pb-3 border-b border-[#EAE5D9] mb-6">
            <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 font-mono font-bold text-xs rounded-sm">2.3</span>
            <h3 class="text-base sm:text-lg font-bold text-gray-900 font-serif">2.3 Ruang Publik Ramah Anak</h3>
        </div>

        <div class="space-y-6">
            {{-- 1. Menurut Ananda apakah Fasilitas Publik (gratis) berupa Ruang Bermain di Kabupaten Blitar sudah Ramah dan Aman untuk Anak? --}}
            <div class="p-3 rounded-sm @error('child_friendly_public_space.is_play_space_friendly') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">1. Menurut Ananda apakah Fasilitas Publik (gratis) berupa Ruang Bermain di Kabupaten Blitar sudah Ramah dan Aman untuk Anak?</label>
                <div class="grid grid-cols-2 gap-3 max-w-xs">
                    @foreach(['Ya', 'Tidak'] as $opt)
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="child_friendly_public_space.is_play_space_friendly" value="{{ $opt }}" class="sr-only">
                        <span class="text-sm text-gray-800">{{ $opt }}</span>
                    </label>
                    @endforeach
                </div>
                @error('child_friendly_public_space.is_play_space_friendly') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 2. Menurut Ananda, bagaimanakah kondisi fisik serta sarana prasana Ruang Bermain yang ada? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('child_friendly_public_space.play_space_condition') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">2. Menurut Ananda, bagaimanakah kondisi fisik serta sarana prasana Ruang Bermain yang ada?</label>
                @php
                    $playSpaceCond = [
                        'Jumlah Cukup, Kondisi Terawat',
                        'Jumlah Cukup, Kondisi Kurang Terawat',
                        'Jumlah Kurang, Kondisi Terawat',
                        'Jumlah Kurang, Kondisi Kurang Terawat'
                    ];
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @foreach($playSpaceCond as $psc)
                    <label class="flex items-center gap-2.5 p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50 transition-all">
                        <input type="radio" wire:model.live="child_friendly_public_space.play_space_condition" value="{{ $psc }}" class="w-3.5 h-3.5 text-emerald-600">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $psc }}</span>
                    </label>
                    @endforeach
                </div>
                @error('child_friendly_public_space.play_space_condition') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 3. Masukan untuk Fasilitas Rumah Bermain yang Ramah Anak --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('child_friendly_public_space.play_space_input') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">3. Masukan untuk Fasilitas Rumah Bermain yang Ramah Anak (Pilih salah satu)</label>
                @php
                    $playInputs = [
                        'Mainannya lebih banyak dan beragam.',
                        'Permainannya aman digunakan.',
                        'Tempat bermain lebih bersih dan rapi.',
                        'Ditambah tempat berteduh agar tidak kepanasan atau kehujanan.',
                        'Ditambah tempat duduk untuk anak dan pendamping.',
                        'Ditambah pohon atau taman agar lebih sejuk.',
                        'Ditambah lampu agar lebih terang dan aman.',
                        'Ditambah tempat sampah dan tempat cuci tangan.',
                        'Bisa digunakan oleh semua anak, termasuk anak penyandang disabilitas.',
                        'Ditambah papan petunjuk atau aturan bermain yang mudah dipahami.',
                        'Ditambah kegiatan bermain, belajar, atau kreativitas bersama.',
                        'Lainnya'
                    ];
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @foreach($playInputs as $pi)
                    <label class="flex items-start gap-2.5 p-2 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50 transition-all">
                        <input type="radio" wire:model.live="child_friendly_public_space.play_space_input" value="{{ $pi }}" class="mt-0.5 w-3.5 h-3.5 text-emerald-600">
                        <span class="text-xs text-gray-800 leading-relaxed">{{ $pi }}</span>
                    </label>
                    @endforeach
                </div>
                @error('child_friendly_public_space.play_space_input') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 4. Bagaimana Ananda berangkat ke Sekolah? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('child_friendly_public_space.transport_to_school') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">4. Bagaimana Ananda berangkat ke Sekolah?</label>
                @php
                    $transports = [
                        'Diantar Keluarga',
                        'Menggunakan kendaraan umum',
                        'Menggunakan fasilitas layanan antar jemput Sekolah',
                        'Mengendarai Kendaraan Bermotor',
                        'Menggunakan Sepeda',
                        'Berjalan kaki'
                    ];
                @endphp
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                    @foreach($transports as $tr)
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="child_friendly_public_space.transport_to_school" value="{{ $tr }}" class="sr-only">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $tr }}</span>
                    </label>
                    @endforeach
                </div>
                @error('child_friendly_public_space.transport_to_school') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 5 & 6. Petugas penyeberangan & Fasilitas pejalan kaki --}}
            <div class="pt-6 border-t border-[#EAE5D9] grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="p-3 rounded-sm @error('child_friendly_public_space.has_crossing_officer') bg-rose-50/50 border border-red-300 @enderror">
                    <label class="block text-xs sm:text-sm font-bold text-gray-800 mb-2">5. Apakah tersedia fasilitas dan petugas yang membantu penyeberangan di sekitar sekolah?</label>
                    <div class="flex gap-4">
                        @foreach(['Ya', 'Tidak'] as $opt)
                        <label class="flex items-center gap-2 text-xs sm:text-sm text-gray-800 cursor-pointer">
                            <input type="radio" wire:model.live="child_friendly_public_space.has_crossing_officer" value="{{ $opt }}" class="w-4 h-4 text-emerald-600">
                            <span>{{ $opt }}</span>
                        </label>
                        @endforeach
                    </div>
                    @error('child_friendly_public_space.has_crossing_officer') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
                </div>
                <div class="p-3 rounded-sm @error('child_friendly_public_space.has_safe_sidewalk') bg-rose-50/50 border border-red-300 @enderror">
                    <label class="block text-xs sm:text-sm font-bold text-gray-800 mb-2">6. Apakah tersedia fasilitas untuk pejalan kaki yang aman di sekitar sekolah?</label>
                    <div class="flex gap-4">
                        @foreach(['Ya', 'Tidak'] as $opt)
                        <label class="flex items-center gap-2 text-xs sm:text-sm text-gray-800 cursor-pointer">
                            <input type="radio" wire:model.live="child_friendly_public_space.has_safe_sidewalk" value="{{ $opt }}" class="w-4 h-4 text-emerald-600">
                            <span>{{ $opt }}</span>
                        </label>
                        @endforeach
                    </div>
                    @error('child_friendly_public_space.has_safe_sidewalk') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
                </div>
            </div>
        </div>
    </div>
</div>
