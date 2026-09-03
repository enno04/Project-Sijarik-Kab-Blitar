{{-- LANGKAH 4: III. Kesehatan dan Kesejahteraan Dasar --}}
<div class="mb-6 border-b border-[#EAE5D9] pb-4">
    <div class="text-xs font-mono text-[#1E715B] font-bold tracking-[0.2em] uppercase mb-1 sm:mb-2">Langkah 4 dari {{ $maxSteps }}</div>
    <div class="text-xs sm:text-sm font-semibold tracking-wide text-gray-500 font-sans mb-1">Pemenuhan Hak dan Perlindungan Anak</div>
    <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold font-serif text-[#1C1917]">III. Kesehatan dan Kesejahteraan Dasar</h2>
</div>

@if($this->stepHasErrors(4))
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
    <div class="bg-white border border-[#EAE5D9] rounded-sm p-4 sm:p-6 md:p-8 shadow-xs">
        <div class="space-y-6">
            {{-- 1. Apakah pelayanan kesehatan untuk anak sudah mudah diakses? --}}
            <div class="p-3 rounded-sm @error('health_and_welfare.access_easy') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">1. Apakah pelayanan kesehatan untuk anak sudah mudah diakses?</label>
                <div class="grid grid-cols-2 gap-3 max-w-xs">
                    @foreach(['Ya', 'Tidak'] as $opt)
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="health_and_welfare.access_easy" value="{{ $opt }}" class="sr-only">
                        <span class="text-sm text-gray-800">{{ $opt }}</span>
                    </label>
                    @endforeach
                </div>
                @error('health_and_welfare.access_easy') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 2. Menurut Ananda, hal apa yang paling mengganggu kesehatan anak-anak saat ini? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('health_and_welfare.main_issue') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">2. Menurut Ananda, hal apa yang paling mengganggu kesehatan anak-anak saat ini? (Pilih salah satu)</label>
                @php
                    $healthIssues = [
                        'Kurang gizi',
                        'Masalah kesehatan mental (sering sedih, cemas, atau stres)',
                        'Perundungan (bullying)',
                        'Kebiasaan merokok',
                        'Penyalahgunaan narkoba',
                        'Kurangnya pengetahuan tentang kesehatan reproduksi'
                    ];
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @foreach($healthIssues as $hi)
                    <label class="flex items-center gap-2.5 p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50 transition-all">
                        <input type="radio" wire:model.live="health_and_welfare.main_issue" value="{{ $hi }}" class="w-3.5 h-3.5 text-emerald-600">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $hi }}</span>
                    </label>
                    @endforeach
                </div>
                @error('health_and_welfare.main_issue') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 3. Layanan apa yang paling perlu ditingkatkan? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('health_and_welfare.service_to_improve') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">3. Layanan apa yang paling perlu ditingkatkan?</label>
                @php
                    $servicesToImprove = [
                        'Pelayanan di puskesmas agar lebih ramah dan nyaman untuk anak',
                        'Tempat untuk curhat atau berkonsultasi dengan psikolog/konselor',
                        'Edukasi tentang makanan bergizi dan hidup sehat',
                        'UKS (Unit Kesehatan Sekolah)',
                        'Pelayanan di rumah sakit daerah agar lebih baik'
                    ];
                @endphp
                <div class="space-y-2">
                    @foreach($servicesToImprove as $si)
                    <label class="flex items-start gap-3 p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50 transition-all">
                        <input type="radio" wire:model.live="health_and_welfare.service_to_improve" value="{{ $si }}" class="mt-0.5 w-4 h-4 text-emerald-600">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $si }}</span>
                    </label>
                    @endforeach
                </div>
                @error('health_and_welfare.service_to_improve') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 4. Apakah orang tua/ lingkungan sekitar Ananda mengingatkan dan memberitahu tentang perilaku hidup bersih dan sehat ? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('health_and_welfare.clean_habit_reminded') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-2">4. Apakah orang tua/ lingkungan sekitar Ananda mengingatkan dan memberitahu tentang perilaku hidup bersih dan sehat ?</label>
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
                    @foreach(['Tidak Pernah', 'Jarang', 'Kadang-kadang', 'Sering', 'Selalu'] as $sc)
                    <label class="flex items-center justify-center p-2 bg-[#FDFCF8] border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-emerald-50 text-center has-[:checked]:border-teal-600 has-[:checked]:bg-teal-50 has-[:checked]:font-bold transition-all">
                        <input type="radio" wire:model.live="health_and_welfare.clean_habit_reminded" value="{{ $sc }}" class="sr-only">
                        <span class="text-xs text-gray-800">{{ $sc }}</span>
                    </label>
                    @endforeach
                </div>
                @error('health_and_welfare.clean_habit_reminded') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 5. Apakah Ananda merokok? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('health_and_welfare.smokes') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-3">5. Apakah Ananda merokok?</label>
                <div class="grid grid-cols-2 gap-3 max-w-xs">
                    @foreach(['Ya', 'Tidak'] as $opt)
                    <label class="flex items-center justify-center p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50 has-[:checked]:font-bold text-center transition-all">
                        <input type="radio" wire:model.live="health_and_welfare.smokes" value="{{ $opt }}" class="sr-only">
                        <span class="text-sm text-gray-800">{{ $opt }}</span>
                    </label>
                    @endforeach
                </div>
                @error('health_and_welfare.smokes') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 6. Apakah Ananda di dukung saat belajar dan mengerjakan tugas sekolah? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('health_and_welfare.study_support') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-2">6. Apakah Ananda di dukung saat belajar dan mengerjakan tugas sekolah?</label>
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
                    @foreach(['Tidak Pernah', 'Jarang', 'Kadang-kadang', 'Sering', 'Selalu'] as $sc)
                    <label class="flex items-center justify-center p-2 bg-[#FDFCF8] border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-emerald-50 text-center has-[:checked]:border-teal-600 has-[:checked]:bg-teal-50 has-[:checked]:font-bold transition-all">
                        <input type="radio" wire:model.live="health_and_welfare.study_support" value="{{ $sc }}" class="sr-only">
                        <span class="text-xs text-gray-800">{{ $sc }}</span>
                    </label>
                    @endforeach
                </div>
                @error('health_and_welfare.study_support') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 7. Apakah Ananda didukung saat memanfaatkan waktu luang atau beraktivitas selain belajar seperti: olahraga, bermain, menyanyi, melukis dan lain-lain? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('health_and_welfare.leisure_support') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-2">7. Apakah Ananda didukung saat memanfaatkan waktu luang atau beraktivitas selain belajar seperti: olahraga, bermain, menyanyi, melukis dan lain-lain?</label>
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
                    @foreach(['Tidak Pernah', 'Jarang', 'Kadang-kadang', 'Sering', 'Selalu'] as $sc)
                    <label class="flex items-center justify-center p-2 bg-[#FDFCF8] border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-emerald-50 text-center has-[:checked]:border-teal-600 has-[:checked]:bg-teal-50 has-[:checked]:font-bold transition-all">
                        <input type="radio" wire:model.live="health_and_welfare.leisure_support" value="{{ $sc }}" class="sr-only">
                        <span class="text-xs text-gray-800">{{ $sc }}</span>
                    </label>
                    @endforeach
                </div>
                @error('health_and_welfare.leisure_support') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 8. Dukungan apa yang paling sering Ananda terima? (Dapat memilih 3 jawaban) --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('health_and_welfare.support_types') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-1">8. Dukungan apa yang paling sering Ananda terima? (Dapat memilih minimal 1 dan maksimal 3 jawaban)</label>
                @php
                    $supportOptions = [
                        'Didampingi saat belajar',
                        'Diberi semangat atau motivasi',
                        'Disediakan buku atau alat belajar',
                        'Diikutkan les atau bimbingan belajar',
                        'Diikutkan kegiatan olahraga, seni, atau kegiatan lainnya',
                        'Diajak berdiskusi atau mendengarkan pendapat',
                        'Belum pernah mendapat dukungan'
                    ];
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 mt-3">
                    @foreach($supportOptions as $so)
                    <label class="flex items-center gap-2.5 p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] has-[:checked]:border-teal-600 has-[:checked]:bg-teal-50 transition-all">
                        <input type="checkbox" wire:model.live="health_and_welfare.support_types" value="{{ $so }}" class="w-4 h-4 rounded text-teal-600 focus:ring-teal-500">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $so }}</span>
                    </label>
                    @endforeach
                </div>
                @error('health_and_welfare.support_types') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 9. Apakah Lingkungan Sekitar Ananda mendorong beribadah? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('health_and_welfare.worship_encouraged') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-2">9. Apakah Lingkungan Sekitar Ananda mendorong beribadah?</label>
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
                    @foreach(['Tidak Pernah', 'Jarang', 'Kadang-kadang', 'Sering', 'Selalu'] as $sc)
                    <label class="flex items-center justify-center p-2 bg-[#FDFCF8] border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-emerald-50 text-center has-[:checked]:border-teal-600 has-[:checked]:bg-teal-50 has-[:checked]:font-bold transition-all">
                        <input type="radio" wire:model.live="health_and_welfare.worship_encouraged" value="{{ $sc }}" class="sr-only">
                        <span class="text-xs text-gray-800">{{ $sc }}</span>
                    </label>
                    @endforeach
                </div>
                @error('health_and_welfare.worship_encouraged') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 10. Apakah lingkungan sekitar memberi kesempatan bagi Ananda untuk mengungkapkan pendapat... --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('health_and_welfare.opinion_encouraged') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-2">10. Apakah lingkungan sekitar memberi kesempatan bagi Ananda untuk mengungkapkan pendapat terutama terkait hal-hal yang menyangkut kebutuhan dan urusan yang menyangkut Ananda?</label>
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
                    @foreach(['Tidak Pernah', 'Jarang', 'Kadang-kadang', 'Sering', 'Selalu'] as $sc)
                    <label class="flex items-center justify-center p-2 bg-[#FDFCF8] border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-emerald-50 text-center has-[:checked]:border-teal-600 has-[:checked]:bg-teal-50 has-[:checked]:font-bold transition-all">
                        <input type="radio" wire:model.live="health_and_welfare.opinion_encouraged" value="{{ $sc }}" class="sr-only">
                        <span class="text-xs text-gray-800">{{ $sc }}</span>
                    </label>
                    @endforeach
                </div>
                @error('health_and_welfare.opinion_encouraged') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 11. Apakah orang tua/ lingkungan sekitar mengajak Ananda untuk membantu mengerjakan pekerjaan rumah... --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('health_and_welfare.chores_encouraged') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-2">11. Apakah orang tua/ lingkungan sekitar mengajak Ananda untuk membantu mengerjakan pekerjaan rumah seperti membersihkan kamar, mencuci piring dll?</label>
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
                    @foreach(['Tidak Pernah', 'Jarang', 'Kadang-kadang', 'Sering', 'Selalu'] as $sc)
                    <label class="flex items-center justify-center p-2 bg-[#FDFCF8] border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-emerald-50 text-center has-[:checked]:border-teal-600 has-[:checked]:bg-teal-50 has-[:checked]:font-bold transition-all">
                        <input type="radio" wire:model.live="health_and_welfare.chores_encouraged" value="{{ $sc }}" class="sr-only">
                        <span class="text-xs text-gray-800">{{ $sc }}</span>
                    </label>
                    @endforeach
                </div>
                @error('health_and_welfare.chores_encouraged') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>
        </div>
    </div>
</div>
