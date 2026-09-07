{{-- LANGKAH 2: Pemenuhan Hak dan Perlindungan Anak - I. Hak Sipil dan Kebebasan --}}
<div class="mb-6 border-b border-[#EAE5D9] pb-4">
    <div class="text-xs font-mono text-[#1E715B] font-bold tracking-[0.2em] uppercase mb-1 sm:mb-2">Langkah 2 dari {{ $maxSteps }}</div>
    <div class="text-xs sm:text-sm font-semibold tracking-wide text-gray-500 font-sans mb-1">Pemenuhan Hak dan Perlindungan Anak</div>
    <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold font-serif text-[#1C1917]">I. Hak Sipil dan Kebebasan</h2>
</div>

@if($this->stepHasErrors(2))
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
    {{-- ==================== 1.1 Hak Identitas Anak ==================== --}}
    <div class="bg-white border border-[#EAE5D9] rounded-sm p-4 sm:p-6 md:p-8 shadow-xs">
        <div class="flex items-center gap-3 pb-3 border-b border-[#EAE5D9] mb-6">
            <span class="px-2.5 py-1 bg-[#1E715B]/10 text-[#1E715B] font-mono font-bold text-xs rounded-sm">1.1</span>
            <h3 class="text-base sm:text-lg font-bold text-gray-900 font-serif">1.1 Hak Identitas Anak</h3>
        </div>

        <div class="space-y-6">
            {{-- 1. Apakah Ananda memiliki Akta Kelahiran? --}}
            <div class="p-3 rounded-sm @error('civil_rights.has_akta') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">1. Apakah Ananda memiliki Akta Kelahiran?</label>
                <div class="grid grid-cols-2 gap-3 max-w-xs">
                    @foreach(['Ya', 'Tidak'] as $opt)
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-[#1E715B] has-[:checked]:bg-emerald-50/50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="civil_rights.has_akta" value="{{ $opt }}" class="sr-only">
                        <span class="text-sm text-gray-800">{{ $opt }}</span>
                    </label>
                    @endforeach
                </div>
                @error('civil_rights.has_akta') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 2. Kartu identitas apakah yang Ananda miliki? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('civil_rights.id_card') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">2. Kartu identitas apakah yang Ananda miliki?</label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    @foreach(['KIA', 'KTP', 'Tidak memiliki keduanya'] as $opt)
                    <label class="flex items-center justify-center p-3 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-[#1E715B] has-[:checked]:bg-emerald-50/50 has-[:checked]:font-bold transition-all text-center">
                        <input type="radio" wire:model.live="civil_rights.id_card" value="{{ $opt }}" class="sr-only">
                        <span class="text-sm text-gray-800">{{ $opt }}</span>
                    </label>
                    @endforeach
                </div>
                @error('civil_rights.id_card') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 3. Jika Ananda belum memiliki Akta Kelahiran atau Kartu Identitas (KIA/KTP)... --}}
            <div x-show="civil_rights?.id_card === 'Tidak memiliki keduanya' || civil_rights?.has_akta === 'Tidak'" style="{{ (($civil_rights['id_card'] ?? '') === 'Tidak memiliki keduanya' || ($civil_rights['has_akta'] ?? '') === 'Tidak') ? '' : 'display: none;' }}">
            <div class="pt-6 border-t border-[#EAE5D9] bg-amber-50/50 p-4 sm:p-5 rounded-sm animate-in fade-in @error('civil_rights.reason_no_id') border border-red-300 @enderror">
                <label class="block text-sm font-bold text-amber-900 mb-3">3. Jika Ananda belum memiliki Akta Kelahiran atau Kartu Identitas (KIA/KTP), menurut Ananda apa penyebabnya?</label>
                @php
                    $reasonsNoId = [
                        'Orang tua/wali belum mengurus',
                        'Belum tahu manfaat Akta Kelahiran atau KIA',
                        'Persyaratan dokumen belum lengkap',
                        'Sedang dalam proses pengurusan',
                        'Tidak tahu'
                    ];
                @endphp
                <div class="space-y-2.5">
                    @foreach($reasonsNoId as $rn)
                    <label class="flex items-start gap-3 p-2.5 bg-white border border-amber-200 rounded-sm cursor-pointer hover:bg-amber-100/50 has-[:checked]:border-amber-600 has-[:checked]:bg-amber-100/70 transition-all">
                        <input type="radio" wire:model.live="civil_rights.reason_no_id" value="{{ $rn }}" class="mt-0.5 w-4 h-4 text-amber-700">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $rn }}</span>
                    </label>
                    @endforeach
                </div>
                @error('civil_rights.reason_no_id') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>
            </div>

            {{-- 4. Menurut Ananda seberapa pentingkah kepemilikan Akta Kelahiran dan Kartu Identitas (KIA / KTP)? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('civil_rights.importance_level') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">4. Menurut Ananda seberapa pentingkah kepemilikan Akta Kelahiran dan Kartu Identitas (KIA / KTP)?</label>
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5">
                    @foreach(['Sangat penting', 'Penting', 'Kurang penting', 'Tidak penting', 'Tidak tahu'] as $imp)
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-[#1E715B] has-[:checked]:bg-emerald-50/50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="civil_rights.importance_level" value="{{ $imp }}" class="sr-only">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $imp }}</span>
                    </label>
                    @endforeach
                </div>
                @error('civil_rights.importance_level') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 5. Menurut Ananda, Akta Kelahiran dan Kartu Identitas (KIA atau KTP) berguna untuk apa? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('civil_rights.benefit') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">5. Menurut Ananda, Akta Kelahiran dan Kartu Identitas (KIA atau KTP) berguna untuk apa? (Pilih salah satu)</label>
                @php
                    $benefits = [
                        'Sebagai bukti identitas diri',
                        'Memudahkan mendaftar sekolah',
                        'Memudahkan memperoleh layanan kesehatan',
                        'Memudahkan mengakses bantuan atau layanan pemerintah',
                        'Melindungi hak anak sebagai warga negara',
                        'Tidak tahu'
                    ];
                @endphp
                <div class="space-y-2">
                    @foreach($benefits as $ben)
                    <label class="flex items-start gap-3 p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-[#1E715B] has-[:checked]:bg-emerald-50/50 transition-all">
                        <input type="radio" wire:model.live="civil_rights.benefit" value="{{ $ben }}" class="mt-0.5 w-4 h-4 text-[#1E715B]">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $ben }}</span>
                    </label>
                    @endforeach
                </div>
                @error('civil_rights.benefit') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 6. Apakah Ananda pernah mendapat penjelasan tentang pentingnya Akta Kelahiran dan Kartu Identitas (KIA/KTP)? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('civil_rights.got_explanation') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">6. Apakah Ananda pernah mendapat penjelasan tentang pentingnya Akta Kelahiran dan Kartu Identitas (KIA/KTP)?</label>
                <div class="grid grid-cols-3 gap-3 max-w-md">
                    @foreach(['Ya', 'Belum pernah', 'Tidak ingat'] as $exp)
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-[#1E715B] has-[:checked]:bg-emerald-50/50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="civil_rights.got_explanation" value="{{ $exp }}" class="sr-only">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $exp }}</span>
                    </label>
                    @endforeach
                </div>
                @error('civil_rights.got_explanation') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror

                {{-- 7. Siapa yang pernah menjelaskan kepada Ananda? --}}
                <div x-show="civil_rights?.got_explanation === 'Ya'" style="{{ ($civil_rights['got_explanation'] ?? '') === 'Ya' ? '' : 'display: none;' }}" class="mt-4 p-4 bg-emerald-50/60 border @error('civil_rights.who_explained') border-red-400 bg-rose-50/60 @else border-emerald-200 @enderror rounded-sm animate-in fade-in">
                    <label class="block text-xs sm:text-sm font-bold text-[#1E715B] mb-2">7. Siapa yang pernah menjelaskan kepada Ananda? (Pilih satu jawaban)</label>
                    @php
                        $explainers = [
                            'Orang tua/wali',
                            'Guru/sekolah',
                            'Petugas Dispendukcapil',
                            'Perangkat desa/kelurahan',
                            'Petugas di puskesmas/posyandu',
                            'Media sosial atau internet',
                            'Teman'
                        ];
                    @endphp
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        @foreach($explainers as $ex)
                        <label class="flex items-center gap-2.5 p-2 bg-white border border-emerald-100 rounded-sm cursor-pointer hover:bg-emerald-100/50 has-[:checked]:border-[#1E715B] has-[:checked]:bg-emerald-100">
                            <input type="radio" wire:model.live="civil_rights.who_explained" value="{{ $ex }}" class="w-3.5 h-3.5 text-[#1E715B]">
                            <span class="text-xs text-gray-800">{{ $ex }}</span>
                        </label>
                        @endforeach
                    </div>
                    @error('civil_rights.who_explained') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== 1.2 Partisipasi Anak ==================== --}}
    <div class="bg-white border border-[#EAE5D9] rounded-sm p-4 sm:p-6 md:p-8 shadow-xs">
        <div class="flex items-center gap-3 pb-3 border-b border-[#EAE5D9] mb-6">
            <span class="px-2.5 py-1 bg-sky-100 text-sky-800 font-mono font-bold text-xs rounded-sm">1.2</span>
            <h3 class="text-base sm:text-lg font-bold text-gray-900 font-serif">1.2 Partisipasi Anak</h3>
        </div>

        <div class="space-y-6">
            {{-- 1. Apakah Ananda pernah mendengar tentang Forum Anak? --}}
            <div class="p-3 rounded-sm @error('child_participation.knows_forum_anak') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">1. Apakah Ananda pernah mendengar tentang Forum Anak?</label>
                <div class="grid grid-cols-2 gap-3 max-w-xs">
                    @foreach(['Ya', 'Tidak'] as $opt)
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-sky-600 has-[:checked]:bg-sky-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="child_participation.knows_forum_anak" value="{{ $opt }}" class="sr-only">
                        <span class="text-sm text-gray-800">{{ $opt }}</span>
                    </label>
                    @endforeach
                </div>
                @error('child_participation.knows_forum_anak') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 2. Apakah Ananda terlibat aktif dalam organisasi anak termasuk Forum Anak? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('child_participation.active_in_org') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">2. Apakah Ananda terlibat aktif dalam organisasi anak termasuk Forum Anak?</label>
                <div class="grid grid-cols-2 gap-3 max-w-xs">
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-sky-600 has-[:checked]:bg-sky-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="child_participation.active_in_org" value="Ya" class="sr-only" @click="scrollToRevealed('block-org-details')">
                        <span class="text-sm text-gray-800 font-semibold">Ya</span>
                    </label>
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-sky-600 has-[:checked]:bg-sky-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="child_participation.active_in_org" value="Tidak" class="sr-only">
                        <span class="text-sm text-gray-800 font-semibold">Tidak</span>
                    </label>
                </div>
                <p class="text-xs text-gray-500 mt-2 flex items-center gap-1.5 font-medium">
                    <span class="text-sky-600 font-bold">*</span>
                    <span>Jika memilih <strong>Tidak</strong> &rarr; Lanjut no. 6</span>
                </p>
                @error('child_participation.active_in_org') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror

                {{-- Pertanyaan 3, 4, 5 (Muncul jika Ya) --}}
                <div id="block-org-details" x-show="child_participation?.active_in_org === 'Ya'" style="{{ ($child_participation['active_in_org'] ?? '') === 'Ya' ? '' : 'display: none;' }}" class="mt-4 p-4 sm:p-5 bg-sky-50/60 border border-sky-200 rounded-sm space-y-5 animate-in fade-in">
                    <div>
                        <label class="block text-sm font-bold text-sky-900 mb-2.5">3. Jika ya, dimana Ananda terlibat?</label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                            @foreach(['Lingkungan Tempat Tinggal', 'Lingkungan Sekolah', 'Lainnya'] as $loc)
                            <label class="flex items-center gap-2.5 p-2.5 bg-white border border-sky-200 rounded-sm cursor-pointer hover:bg-sky-100/50 has-[:checked]:border-sky-600 has-[:checked]:bg-sky-100 transition-all text-xs sm:text-sm">
                                <input type="radio" wire:model.live="child_participation.where_involved" value="{{ $loc }}" class="w-4 h-4 text-sky-600">
                                <span class="text-gray-800">{{ $loc }}</span>
                            </label>
                            @endforeach
                        </div>
                        @error('child_participation.where_involved') <span class="text-xs text-red-500 mt-1.5 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                    </div>

                    <div class="pt-4 border-t border-sky-200/70">
                        <label class="block text-sm font-bold text-sky-900 mb-2.5">4. Organisasi yang Ananda ikuti bergerak di bidang apa?</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5">
                            @foreach(['Keagamaan', 'Pendidikan', 'Kesehatan', 'Sosial Kemasyarakatan', 'Kegemaran/Hobi'] as $fld)
                            <label class="flex items-center gap-2.5 p-2.5 bg-white border border-sky-200 rounded-sm cursor-pointer hover:bg-sky-100/50 has-[:checked]:border-sky-600 has-[:checked]:bg-sky-100 transition-all text-xs sm:text-sm">
                                <input type="radio" wire:model.live="child_participation.org_field" value="{{ $fld }}" class="w-4 h-4 text-sky-600">
                                <span class="text-gray-800">{{ $fld }}</span>
                            </label>
                            @endforeach
                        </div>
                        @error('child_participation.org_field') <span class="text-xs text-red-500 mt-1.5 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                    </div>

                    <div class="pt-4 border-t border-sky-200/70">
                        <label class="block text-sm font-bold text-sky-900 mb-1.5">5. Sebutkan organisasinya</label>
                        <input type="text" wire:model.live.debounce.300ms="child_participation.org_name" class="w-full px-3.5 py-2.5 bg-white border @error('child_participation.org_name') border-red-500 @else border-sky-300 @enderror rounded-sm text-sm focus:outline-none focus:border-sky-600 focus:ring-1 focus:ring-sky-600" placeholder="Tuliskan nama organisasi yang Ananda ikuti...">
                        @error('child_participation.org_name') <span class="text-xs text-red-500 mt-1.5 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- 6. Menurut Ananda, apakah Ananda sudah punya kesempatan untuk menyampaikan pendapat atau keinginan di lingkungan sekitar? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('child_participation.opinion_opportunity') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">6. Menurut Ananda, apakah Ananda sudah punya kesempatan untuk menyampaikan pendapat atau keinginan di lingkungan sekitar?</label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                    @foreach(['Selalu', 'Sering', 'Kadang-kadang', 'Tidak pernah'] as $opp)
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-sky-600 has-[:checked]:bg-sky-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="child_participation.opinion_opportunity" value="{{ $opp }}" class="sr-only">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $opp }}</span>
                    </label>
                    @endforeach
                </div>
                @error('child_participation.opinion_opportunity') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 7. Jika ingin menyampaikan usulan kepada pemerintah, media apa yang paling Ananda inginkan? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('child_participation.desired_media') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">7. Jika ingin menyampaikan usulan kepada pemerintah, media apa yang paling Ananda inginkan?</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @foreach(['Forum Anak', 'Sekolah', 'Musyawarah Desa/Kelurahan', 'Media sosial', 'Layanan pengaduan pemerintah'] as $med)
                    <label class="flex items-center gap-2.5 p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-sky-600 has-[:checked]:bg-sky-50 transition-all">
                        <input type="radio" wire:model.live="child_participation.desired_media" value="{{ $med }}" class="w-3.5 h-3.5 text-sky-600">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $med }}</span>
                    </label>
                    @endforeach
                </div>
                @error('child_participation.desired_media') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 8. Menurut Ananda, hal apa yang paling perlu diperbaiki atau lebih diperhatikan agar anak-anak di Kabupaten Blitar semakin nyaman dan bahagia? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('child_participation.priority_improvement') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">8. Menurut Ananda, hal apa yang paling perlu diperbaiki atau lebih diperhatikan agar anak-anak di Kabupaten Blitar semakin nyaman dan bahagia? (Pilih salah satu)</label>
                @php
                    $priorities = [
                        'Sekolah dan pendidikan yang ramah anak',
                        'Kesehatan anak',
                        'Tempat bermain yang aman dan menyenangkan',
                        'Lingkungan yang bersih dan nyaman',
                        'Jalan yang aman untuk anak',
                        'Perlindungan anak dari kekerasan, perundungan (bullying), dan hal yang membahayakan',
                        'Informasi dan penggunaan internet yang aman',
                        'Kegiatan seni, budaya, dan olahraga'
                    ];
                @endphp
                <div class="space-y-2">
                    @foreach($priorities as $pri)
                    <label class="flex items-start gap-3 p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-sky-600 has-[:checked]:bg-sky-50 transition-all">
                        <input type="radio" wire:model.live="child_participation.priority_improvement" value="{{ $pri }}" class="mt-0.5 w-4 h-4 text-sky-600">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $pri }}</span>
                    </label>
                    @endforeach
                </div>
                @error('child_participation.priority_improvement') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 9. Apakah Ananda penyandang disabilitas? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('child_participation.is_disabled') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">9. Apakah Ananda penyandang disabilitas?</label>
                <div class="grid grid-cols-2 gap-3 max-w-xs">
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-purple-600 has-[:checked]:bg-purple-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="child_participation.is_disabled" value="Ya" class="sr-only" @click="scrollToRevealed('block-disability-access')">
                        <span class="text-sm text-gray-800 font-semibold">Ya</span>
                    </label>
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-purple-600 has-[:checked]:bg-purple-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="child_participation.is_disabled" value="Tidak" class="sr-only">
                        <span class="text-sm text-gray-800 font-semibold">Tidak</span>
                    </label>
                </div>
                <p class="text-xs text-gray-500 mt-2 flex items-center gap-1.5 font-medium">
                    <span class="text-purple-600 font-bold">*</span>
                    <span>Jika memilih <strong>Tidak</strong> &rarr; Lanjut ke bagian 1.3 Informasi Layak Anak</span>
                </p>
                @error('child_participation.is_disabled') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror

                {{-- Pertanyaan 10 & 11 (Muncul jika Ya) --}}
                <div id="block-disability-access" x-show="child_participation?.is_disabled === 'Ya'" style="{{ ($child_participation['is_disabled'] ?? '') === 'Ya' ? '' : 'display: none;' }}" class="mt-4 p-4 sm:p-5 bg-purple-50/60 border border-purple-200 rounded-sm space-y-5 animate-in fade-in">
                    <div>
                        <label class="block text-sm font-bold text-purple-900 mb-2.5">10. Menurut Ananda apakah penyandang disabilitas sudah dapat dengan baik memanfaatkan akses publik?</label>
                        <div class="grid grid-cols-2 gap-3 max-w-xs">
                            <label class="flex items-center justify-center p-2.5 bg-white border border-purple-200 rounded-sm cursor-pointer hover:bg-purple-100/50 has-[:checked]:border-purple-600 has-[:checked]:bg-purple-100 has-[:checked]:font-bold transition-all text-sm text-center">
                                <input type="radio" wire:model.live="child_participation.public_access_good" value="Ya" class="sr-only">
                                <span class="text-gray-800 font-semibold">Ya</span>
                            </label>
                            <label class="flex items-center justify-center p-2.5 bg-white border border-purple-200 rounded-sm cursor-pointer hover:bg-purple-100/50 has-[:checked]:border-purple-600 has-[:checked]:bg-purple-100 has-[:checked]:font-bold transition-all text-sm text-center">
                                <input type="radio" wire:model.live="child_participation.public_access_good" value="Tidak" class="sr-only" @click="scrollToRevealed('block-disability-facilities')">
                                <span class="text-gray-800 font-semibold">Tidak</span>
                            </label>
                        </div>
                        <p class="text-xs text-purple-800/80 mt-2 flex items-center gap-1.5 font-medium">
                            <span class="text-purple-600 font-bold">*</span>
                            <span>Jika memilih <strong>Ya</strong> &rarr; Lanjut ke bagian 1.3 Informasi Layak Anak</span>
                        </p>
                        @error('child_participation.public_access_good') <span class="text-xs text-red-500 mt-1.5 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                    </div>

                    <div id="block-disability-facilities" x-show="child_participation?.public_access_good === 'Tidak'" style="{{ ($child_participation['public_access_good'] ?? '') === 'Tidak' ? '' : 'display: none;' }}" class="pt-4 border-t border-purple-200/70 animate-in fade-in">
                        <label class="block text-sm font-bold text-purple-900 mb-2.5">11. Jika tidak, fasilitas apa yang perlu diperbaiki untuk meningkatkan akses penyandang disabilitas? (Pilih salah satu)</label>
                        @php
                            $disFacilities = [
                                'Fasilitas Kesehatan',
                                'Fasilitas Pendidikan',
                                'Fasilitas Olahraga',
                                'Fasilitas Perhubungan/Transportasi',
                                'Taman/Ruang Terbuka',
                                'Fasilitas Perdagangan',
                                'Fasilitas Umum lainnya'
                            ];
                        @endphp
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @foreach($disFacilities as $df)
                            <label class="flex items-center gap-2.5 p-2.5 bg-white border border-purple-200 rounded-sm text-xs sm:text-sm cursor-pointer hover:bg-purple-100/50 has-[:checked]:border-purple-600 has-[:checked]:bg-purple-100 transition-all">
                                <input type="radio" wire:model.live="child_participation.facility_to_improve" value="{{ $df }}" class="w-4 h-4 text-purple-600">
                                <span class="text-gray-800">{{ $df }}</span>
                            </label>
                            @endforeach
                        </div>
                        @error('child_participation.facility_to_improve') <span class="text-xs text-red-500 mt-1.5 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== 1.3 Informasi Layak Anak ==================== --}}
    <div class="bg-white border border-[#EAE5D9] rounded-sm p-4 sm:p-6 md:p-8 shadow-xs">
        <div class="flex items-center gap-3 pb-3 border-b border-[#EAE5D9] mb-6">
            <span class="px-2.5 py-1 bg-teal-100 text-teal-800 font-mono font-bold text-xs rounded-sm">1.3</span>
            <h3 class="text-base sm:text-lg font-bold text-gray-900 font-serif">1.3 Informasi Layak Anak</h3>
        </div>

        <div class="space-y-6">
            {{-- 1. Fasilitas layanan Informasi Layak Anak di bawah ini, manakah yang pernah Ananda manfaatkan? --}}
            <div class="p-3 rounded-sm @error('child_participation.info_facility_used') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">1. Fasilitas layanan Informasi Layak Anak di bawah ini, manakah yang pernah Ananda manfaatkan? (Pilih salah satu)</label>
                @php
                    $infoFacilities = [
                        'Perpusatakaan',
                        'Taman/ Pojok Baca',
                        'Rumah Pintar',
                        'Radio',
                        'Media Cetak',
                        'Internet',
                        'Tidak ada satupun'
                    ];
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5">
                    @foreach($infoFacilities as $inf)
                    <label class="flex items-center gap-2.5 p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-teal-600 has-[:checked]:bg-teal-50 transition-all">
                        <input type="radio" wire:model.live="child_participation.info_facility_used" value="{{ $inf }}" class="w-3.5 h-3.5 text-teal-600" @click="'{{ $inf }}' !== 'Tidak ada satupun' ? scrollToRevealed('block-facility-condition') : null">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $inf }}</span>
                    </label>
                    @endforeach
                </div>
                @error('child_participation.info_facility_used') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 2. Bagaimanakah kondisi sarana prasana yang pernah Ananda manfaatkan ada? --}}
            <div id="block-facility-condition" x-show="child_participation?.info_facility_used && child_participation?.info_facility_used !== 'Tidak ada satupun'" style="{{ (!empty($child_participation['info_facility_used']) && $child_participation['info_facility_used'] !== 'Tidak ada satupun') ? '' : 'display: none;' }}" class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('child_participation.facility_condition') bg-rose-50/50 border border-red-300 @enderror animate-in fade-in">
                <label class="block text-sm font-bold text-gray-800 mb-3">2. Bagaimanakah kondisi sarana prasana yang pernah Ananda manfaatkan ada?</label>
                <div class="grid grid-cols-2 gap-3 max-w-xs">
                    @foreach(['Baik', 'Tidak Baik'] as $knd)
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-teal-600 has-[:checked]:bg-teal-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="child_participation.facility_condition" value="{{ $knd }}" class="sr-only">
                        <span class="text-sm text-gray-800">{{ $knd }}</span>
                    </label>
                    @endforeach
                </div>
                @error('child_participation.facility_condition') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 3. Informasi apa yang paling dibutuhkan anak saat ini? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('child_participation.info_needed') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">3. Informasi apa yang paling dibutuhkan anak saat ini? (Pilih salah satu)</label>
                @php
                    $infoNeeds = [
                        'Pendidikan',
                        'Beasiswa',
                        'Kesehatan',
                        'Perlindungan anak',
                        'Kegiatan anak',
                        'Pelatihan dan pengembangan diri',
                        'Bahaya narkoba',
                        'Keamanan berinternet'
                    ];
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @foreach($infoNeeds as $in)
                    <label class="flex items-center gap-2.5 p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-teal-600 has-[:checked]:bg-teal-50 transition-all">
                        <input type="radio" wire:model.live="child_participation.info_needed" value="{{ $in }}" class="w-3.5 h-3.5 text-teal-600">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $in }}</span>
                    </label>
                    @endforeach
                </div>
                @error('child_participation.info_needed') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 4. Dari mana Ananda paling sering memperoleh informasi? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('child_participation.info_source') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">4. Dari mana Ananda paling sering memperoleh informasi? (Pilih salah satu)</label>
                @php
                    $infoSources = [
                        'Orang tua',
                        'Guru',
                        'Teman',
                        'Forum Anak',
                        'Media sosial',
                        'Website Pemerintah'
                    ];
                @endphp
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                    @foreach($infoSources as $is)
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-teal-600 has-[:checked]:bg-teal-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="child_participation.info_source" value="{{ $is }}" class="sr-only">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $is }}</span>
                    </label>
                    @endforeach
                </div>
                @error('child_participation.info_source') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>
        </div>
    </div>
</div>
