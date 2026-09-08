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
                <label class="block text-sm font-bold text-gray-800 mb-1">4. Apakah orang tua/ lingkungan sekitar Ananda mengingatkan dan memberitahu tentang perilaku hidup bersih dan sehat ?</label>
                <p class="text-xs text-gray-500 mb-3 leading-relaxed">Pilihlah frekuensi yang sesuai untuk setiap pihak di bawah ini (bisa memilih satu atau lebih pihak):</p>

                <div class="sm:hidden text-[11px] text-[#1E715B] font-medium flex items-center gap-1.5 mb-2.5 bg-emerald-50/80 px-2.5 py-1.5 rounded border border-emerald-200/60">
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
                                $subjects = [
                                    'Ayah' => 'Ayah',
                                    'Ibu' => 'Ibu',
                                    'Keluarga Lainnya' => 'Keluarga Lainnya',
                                    'Lingkungan Sekitar' => 'Lingkungan Sekitar',
                                ];
                                $columns = ['Tidak Pernah', 'Jarang', 'Kadang-kadang', 'Sering', 'Selalu'];
                            @endphp
                            @foreach($subjects as $subjKey => $subjLabel)
                            @php
                                $currentVal = $health_and_welfare['clean_habit_reminded'][$subjKey] ?? '';
                                $slugKey = \Illuminate\Support\Str::slug($subjKey);
                            @endphp
                            <tr class="hover:bg-teal-50/20 transition-colors {{ !empty($currentVal) ? 'bg-emerald-50/15' : '' }}">
                                <td class="sticky left-0 z-10 bg-[#FDFCF8] py-3 px-3 sm:px-4 border-r border-[#EAE5D9] shadow-[1px_0_0_0_#EAE5D9]">
                                    <div class="flex items-center justify-between gap-1.5">
                                        <span class="text-xs sm:text-sm font-bold text-gray-800">{{ $subjLabel }}</span>
                                        @if(!empty($currentVal))
                                        <button type="button" 
                                                wire:click="$set('health_and_welfare.clean_habit_reminded.{{ $subjKey }}', '')"
                                                class="text-[10px] text-gray-400 hover:text-rose-600 font-normal underline cursor-pointer"
                                                title="Kosongkan pilihan untuk {{ $subjLabel }}">
                                            Batal
                                        </button>
                                        @endif
                                    </div>
                                    @if(!empty($currentVal))
                                    <div class="text-[10px] text-teal-700 font-medium mt-0.5 sm:hidden">
                                        Pilihan: <span class="font-bold">{{ $currentVal }}</span>
                                    </div>
                                    @endif
                                </td>
                                @foreach($columns as $col)
                                @php
                                    $isSelected = ($currentVal === $col);
                                @endphp
                                <td class="py-2.5 px-1 sm:px-2 text-center align-middle transition-colors {{ $isSelected ? 'bg-teal-50/80 font-bold' : 'hover:bg-teal-50/30' }}">
                                    <label class="flex flex-col items-center justify-center p-2 rounded cursor-pointer group">
                                        <input type="radio" 
                                               name="clean_habit_{{ $slugKey }}"
                                               wire:model.live="health_and_welfare.clean_habit_reminded.{{ $subjKey }}" 
                                               value="{{ $col }}" 
                                               class="w-4 h-4 sm:w-4.5 sm:h-4.5 text-[#1E715B] focus:ring-[#1E715B] border-gray-300 cursor-pointer">
                                        <span class="sr-only">{{ $subjLabel }} - {{ $col }}</span>
                                    </label>
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @error('health_and_welfare.clean_habit_reminded') 
                <span class="text-xs text-red-500 mt-2.5 flex items-center gap-1 font-bold">
                    <x-lucide-alert-circle class="w-3.5 h-3.5 shrink-0"/> {{ $message }}
                </span> 
                @enderror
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
                <label class="block text-sm font-bold text-gray-800 mb-1">6. Apakah Ananda di dukung saat belajar dan mengerjakan tugas sekolah?</label>
                <p class="text-xs text-gray-500 mb-3 leading-relaxed">Pilihlah frekuensi yang sesuai untuk setiap pihak di bawah ini (bisa memilih satu atau lebih pihak):</p>

                <div class="sm:hidden text-[11px] text-[#1E715B] font-medium flex items-center gap-1.5 mb-2.5 bg-emerald-50/80 px-2.5 py-1.5 rounded border border-emerald-200/60">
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
                                $studySubjects = [
                                    'Ayah' => 'Ayah',
                                    'Ibu' => 'Ibu',
                                    'Keluarga Lainnya' => 'Keluarga Lainnya',
                                    'Lingkungan Sekitar' => 'Lingkungan Sekitar',
                                ];
                                $columns = ['Tidak Pernah', 'Jarang', 'Kadang-kadang', 'Sering', 'Selalu'];
                            @endphp
                            @foreach($studySubjects as $subjKey => $subjLabel)
                            @php
                                $currentVal = $health_and_welfare['study_support'][$subjKey] ?? '';
                                $slugKey = \Illuminate\Support\Str::slug($subjKey);
                            @endphp
                            <tr class="hover:bg-teal-50/20 transition-colors {{ !empty($currentVal) ? 'bg-emerald-50/15' : '' }}">
                                <td class="sticky left-0 z-10 bg-[#FDFCF8] py-3 px-3 sm:px-4 border-r border-[#EAE5D9] shadow-[1px_0_0_0_#EAE5D9]">
                                    <div class="flex items-center justify-between gap-1.5">
                                        <span class="text-xs sm:text-sm font-bold text-gray-800">{{ $subjLabel }}</span>
                                        @if(!empty($currentVal))
                                        <button type="button" 
                                                wire:click="$set('health_and_welfare.study_support.{{ $subjKey }}', '')"
                                                class="text-[10px] text-gray-400 hover:text-rose-600 font-normal underline cursor-pointer"
                                                title="Kosongkan pilihan untuk {{ $subjLabel }}">
                                            Batal
                                        </button>
                                        @endif
                                    </div>
                                    @if(!empty($currentVal))
                                    <div class="text-[10px] text-teal-700 font-medium mt-0.5 sm:hidden">
                                        Pilihan: <span class="font-bold">{{ $currentVal }}</span>
                                    </div>
                                    @endif
                                </td>
                                @foreach($columns as $col)
                                @php
                                    $isSelected = ($currentVal === $col);
                                @endphp
                                <td class="py-2.5 px-1 sm:px-2 text-center align-middle transition-colors {{ $isSelected ? 'bg-teal-50/80 font-bold' : 'hover:bg-teal-50/30' }}">
                                    <label class="flex flex-col items-center justify-center p-2 rounded cursor-pointer group">
                                        <input type="radio" 
                                               name="study_support_{{ $slugKey }}"
                                               wire:model.live="health_and_welfare.study_support.{{ $subjKey }}" 
                                               value="{{ $col }}" 
                                               class="w-4 h-4 sm:w-4.5 sm:h-4.5 text-[#1E715B] focus:ring-[#1E715B] border-gray-300 cursor-pointer">
                                        <span class="sr-only">{{ $subjLabel }} - {{ $col }}</span>
                                    </label>
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @error('health_and_welfare.study_support') 
                <span class="text-xs text-red-500 mt-2.5 flex items-center gap-1 font-bold">
                    <x-lucide-alert-circle class="w-3.5 h-3.5 shrink-0"/> {{ $message }}
                </span> 
                @enderror
            </div>

            {{-- 7. Apakah Ananda didukung saat memanfaatkan waktu luang atau beraktivitas selain belajar seperti: olah raga, bermain, menyanyi, melukis dan lain-lain? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('health_and_welfare.leisure_support') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-1">7. Apakah Ananda didukung saat memanfaatkan waktu luang atau beraktivitas selain belajar seperti: olah raga, bermain, menyanyi, melukis dan lain-lain?</label>
                <p class="text-xs text-gray-500 mb-3 leading-relaxed">Pilihlah frekuensi yang sesuai untuk setiap pihak di bawah ini (bisa memilih satu atau lebih pihak):</p>

                <div class="sm:hidden text-[11px] text-[#1E715B] font-medium flex items-center gap-1.5 mb-2.5 bg-emerald-50/80 px-2.5 py-1.5 rounded border border-emerald-200/60">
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
                                $leisureSubjects = [
                                    'Ayah' => 'Ayah',
                                    'Ibu' => 'Ibu',
                                    'Keluarga Lainnya' => 'Keluarga Lainnya',
                                    'Lingkungan Sekitar' => 'Lingkungan Sekitar',
                                ];
                                $columns = ['Tidak Pernah', 'Jarang', 'Kadang-kadang', 'Sering', 'Selalu'];
                            @endphp
                            @foreach($leisureSubjects as $subjKey => $subjLabel)
                            @php
                                $currentVal = $health_and_welfare['leisure_support'][$subjKey] ?? '';
                                $slugKey = \Illuminate\Support\Str::slug($subjKey);
                            @endphp
                            <tr class="hover:bg-teal-50/20 transition-colors {{ !empty($currentVal) ? 'bg-emerald-50/15' : '' }}">
                                <td class="sticky left-0 z-10 bg-[#FDFCF8] py-3 px-3 sm:px-4 border-r border-[#EAE5D9] shadow-[1px_0_0_0_#EAE5D9]">
                                    <div class="flex items-center justify-between gap-1.5">
                                        <span class="text-xs sm:text-sm font-bold text-gray-800">{{ $subjLabel }}</span>
                                        @if(!empty($currentVal))
                                        <button type="button" 
                                                wire:click="$set('health_and_welfare.leisure_support.{{ $subjKey }}', '')"
                                                class="text-[10px] text-gray-400 hover:text-rose-600 font-normal underline cursor-pointer"
                                                title="Kosongkan pilihan untuk {{ $subjLabel }}">
                                            Batal
                                        </button>
                                        @endif
                                    </div>
                                    @if(!empty($currentVal))
                                    <div class="text-[10px] text-teal-700 font-medium mt-0.5 sm:hidden">
                                        Pilihan: <span class="font-bold">{{ $currentVal }}</span>
                                    </div>
                                    @endif
                                </td>
                                @foreach($columns as $col)
                                @php
                                    $isSelected = ($currentVal === $col);
                                @endphp
                                <td class="py-2.5 px-1 sm:px-2 text-center align-middle transition-colors {{ $isSelected ? 'bg-teal-50/80 font-bold' : 'hover:bg-teal-50/30' }}">
                                    <label class="flex flex-col items-center justify-center p-2 rounded cursor-pointer group">
                                        <input type="radio" 
                                               name="leisure_support_{{ $slugKey }}"
                                               wire:model.live="health_and_welfare.leisure_support.{{ $subjKey }}" 
                                               value="{{ $col }}" 
                                               class="w-4 h-4 sm:w-4.5 sm:h-4.5 text-[#1E715B] focus:ring-[#1E715B] border-gray-300 cursor-pointer">
                                        <span class="sr-only">{{ $subjLabel }} - {{ $col }}</span>
                                    </label>
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @error('health_and_welfare.leisure_support') 
                <span class="text-xs text-red-500 mt-2.5 flex items-center gap-1 font-bold">
                    <x-lucide-alert-circle class="w-3.5 h-3.5 shrink-0"/> {{ $message }}
                </span> 
                @enderror
            </div>

            {{-- 8. Dukungan apa yang paling sering Ananda terima? (Dapat memilih 3 jawaban) --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('health_and_welfare.support_types') bg-rose-50/50 border border-red-300 @enderror">
                <div class="flex items-start justify-between gap-2 mb-1">
                    <div>
                        <label class="block text-sm font-bold text-gray-800">8. Dukungan apa yang paling sering Ananda terima? (Dapat memilih minimal 1 dan maksimal 3 jawaban)</label>
                        <p class="text-xs text-gray-500 mt-0.5">Pilih 1 sampai 3 jenis dukungan yang paling sering Ananda rasakan.</p>
                    </div>
                    @if(!empty($health_and_welfare['support_types']) && count((array)$health_and_welfare['support_types']) > 0)
                    <button type="button" 
                            wire:click="$set('health_and_welfare.support_types', [])"
                            class="text-[11px] text-gray-400 hover:text-rose-600 font-normal underline cursor-pointer shrink-0 mt-0.5"
                            title="Kosongkan seluruh pilihan dukungan">
                        Batal
                    </button>
                    @endif
                </div>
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
                    $selectedSupports = is_array($health_and_welfare['support_types'] ?? null) 
                        ? $health_and_welfare['support_types'] 
                        : [];
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 mt-3">
                    @foreach($supportOptions as $idx => $so)
                    @php
                        $isChecked = in_array($so, $selectedSupports);
                    @endphp
                    <div wire:key="support-opt-{{ $idx }}-{{ \Illuminate\Support\Str::slug($so) }}"
                         wire:click="toggleSupportType('{{ addslashes($so) }}')"
                         class="flex items-center gap-2.5 p-2.5 bg-white border border-[#EAE5D9] rounded-sm cursor-pointer hover:bg-[#FDFCF8] {{ $isChecked ? 'border-teal-600 bg-teal-50 font-bold shadow-2xs' : '' }} transition-all select-none">
                        <input type="checkbox" 
                               @checked($isChecked)
                               tabindex="-1"
                               class="w-4 h-4 rounded text-teal-600 focus:ring-teal-500 cursor-pointer pointer-events-none">
                        <span class="text-xs sm:text-sm text-gray-800">{{ $so }}</span>
                    </div>
                    @endforeach
                </div>
                @error('health_and_welfare.support_types') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3.5 h-3.5"/> {{ $message }}</span> @enderror
            </div>

            {{-- 9. Apakah Lingkungan Sekitar Ananda mendorong beribadah? --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('health_and_welfare.worship_encouraged') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-1">9. Apakah Lingkungan Sekitar Ananda mendorong beribadah?</label>
                <p class="text-xs text-gray-500 mb-3 leading-relaxed">Pilihlah frekuensi yang sesuai untuk setiap pihak di bawah ini (bisa memilih satu atau lebih pihak):</p>

                <div class="sm:hidden text-[11px] text-[#1E715B] font-medium flex items-center gap-1.5 mb-2.5 bg-emerald-50/80 px-2.5 py-1.5 rounded border border-emerald-200/60">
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
                                $worshipSubjects = [
                                    'Ayah' => 'Ayah',
                                    'Ibu' => 'Ibu',
                                    'Lingkungan Sekitar' => 'Lingkungan Sekitar',
                                ];
                                $columns = ['Tidak Pernah', 'Jarang', 'Kadang-kadang', 'Sering', 'Selalu'];
                            @endphp
                            @foreach($worshipSubjects as $subjKey => $subjLabel)
                            @php
                                $currentVal = $health_and_welfare['worship_encouraged'][$subjKey] ?? '';
                                $slugKey = \Illuminate\Support\Str::slug($subjKey);
                            @endphp
                            <tr class="hover:bg-teal-50/20 transition-colors {{ !empty($currentVal) ? 'bg-emerald-50/15' : '' }}">
                                <td class="sticky left-0 z-10 bg-[#FDFCF8] py-3 px-3 sm:px-4 border-r border-[#EAE5D9] shadow-[1px_0_0_0_#EAE5D9]">
                                    <div class="flex items-center justify-between gap-1.5">
                                        <span class="text-xs sm:text-sm font-bold text-gray-800">{{ $subjLabel }}</span>
                                        @if(!empty($currentVal))
                                        <button type="button" 
                                                wire:click="$set('health_and_welfare.worship_encouraged.{{ $subjKey }}', '')"
                                                class="text-[10px] text-gray-400 hover:text-rose-600 font-normal underline cursor-pointer"
                                                title="Kosongkan pilihan untuk {{ $subjLabel }}">
                                            Batal
                                        </button>
                                        @endif
                                    </div>
                                    @if(!empty($currentVal))
                                    <div class="text-[10px] text-teal-700 font-medium mt-0.5 sm:hidden">
                                        Pilihan: <span class="font-bold">{{ $currentVal }}</span>
                                    </div>
                                    @endif
                                </td>
                                @foreach($columns as $col)
                                @php
                                    $isSelected = ($currentVal === $col);
                                @endphp
                                <td class="py-2.5 px-1 sm:px-2 text-center align-middle transition-colors {{ $isSelected ? 'bg-teal-50/80 font-bold' : 'hover:bg-teal-50/30' }}">
                                    <label class="flex flex-col items-center justify-center p-2 rounded cursor-pointer group">
                                        <input type="radio" 
                                               name="worship_encouraged_{{ $slugKey }}"
                                               wire:model.live="health_and_welfare.worship_encouraged.{{ $subjKey }}" 
                                               value="{{ $col }}" 
                                               class="w-4 h-4 sm:w-4.5 sm:h-4.5 text-[#1E715B] focus:ring-[#1E715B] border-gray-300 cursor-pointer">
                                        <span class="sr-only">{{ $subjLabel }} - {{ $col }}</span>
                                    </label>
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @error('health_and_welfare.worship_encouraged') 
                <span class="text-xs text-red-500 mt-2.5 flex items-center gap-1 font-bold">
                    <x-lucide-alert-circle class="w-3.5 h-3.5 shrink-0"/> {{ $message }}
                </span> 
                @enderror
            </div>

            {{-- 10. Apakah lingkungan sekitar memberi kesempatan bagi Ananda untuk mengungkapkan pendapat... --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('health_and_welfare.opinion_encouraged') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-1">10. Apakah lingkungan sekitar memberi kesempatan bagi Ananda untuk mengungkapkan pendapat terutama terkait hal-hal yang menyangkut kebutuhan dan urusan yang menyangkut Ananda?</label>
                <p class="text-xs text-gray-500 mb-3 leading-relaxed">Pilihlah frekuensi yang sesuai untuk setiap pihak di bawah ini (bisa memilih satu atau lebih pihak):</p>

                <div class="sm:hidden text-[11px] text-[#1E715B] font-medium flex items-center gap-1.5 mb-2.5 bg-emerald-50/80 px-2.5 py-1.5 rounded border border-emerald-200/60">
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
                                $opinionSubjects = [
                                    'Ayah' => 'Ayah',
                                    'Ibu' => 'Ibu',
                                    'Lingkungan Sekitar' => 'Lingkungan Sekitar',
                                ];
                                $columns = ['Tidak Pernah', 'Jarang', 'Kadang-kadang', 'Sering', 'Selalu'];
                            @endphp
                            @foreach($opinionSubjects as $subjKey => $subjLabel)
                            @php
                                $currentVal = $health_and_welfare['opinion_encouraged'][$subjKey] ?? '';
                                $slugKey = \Illuminate\Support\Str::slug($subjKey);
                            @endphp
                            <tr class="hover:bg-teal-50/20 transition-colors {{ !empty($currentVal) ? 'bg-emerald-50/15' : '' }}">
                                <td class="sticky left-0 z-10 bg-[#FDFCF8] py-3 px-3 sm:px-4 border-r border-[#EAE5D9] shadow-[1px_0_0_0_#EAE5D9]">
                                    <div class="flex items-center justify-between gap-1.5">
                                        <span class="text-xs sm:text-sm font-bold text-gray-800">{{ $subjLabel }}</span>
                                        @if(!empty($currentVal))
                                        <button type="button" 
                                                wire:click="$set('health_and_welfare.opinion_encouraged.{{ $subjKey }}', '')"
                                                class="text-[10px] text-gray-400 hover:text-rose-600 font-normal underline cursor-pointer"
                                                title="Kosongkan pilihan untuk {{ $subjLabel }}">
                                            Batal
                                        </button>
                                        @endif
                                    </div>
                                    @if(!empty($currentVal))
                                    <div class="text-[10px] text-teal-700 font-medium mt-0.5 sm:hidden">
                                        Pilihan: <span class="font-bold">{{ $currentVal }}</span>
                                    </div>
                                    @endif
                                </td>
                                @foreach($columns as $col)
                                @php
                                    $isSelected = ($currentVal === $col);
                                @endphp
                                <td class="py-2.5 px-1 sm:px-2 text-center align-middle transition-colors {{ $isSelected ? 'bg-teal-50/80 font-bold' : 'hover:bg-teal-50/30' }}">
                                    <label class="flex flex-col items-center justify-center p-2 rounded cursor-pointer group">
                                        <input type="radio" 
                                               name="opinion_encouraged_{{ $slugKey }}"
                                               wire:model.live="health_and_welfare.opinion_encouraged.{{ $subjKey }}" 
                                               value="{{ $col }}" 
                                               class="w-4 h-4 sm:w-4.5 sm:h-4.5 text-[#1E715B] focus:ring-[#1E715B] border-gray-300 cursor-pointer">
                                        <span class="sr-only">{{ $subjLabel }} - {{ $col }}</span>
                                    </label>
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @error('health_and_welfare.opinion_encouraged') 
                <span class="text-xs text-red-500 mt-2.5 flex items-center gap-1 font-bold">
                    <x-lucide-alert-circle class="w-3.5 h-3.5 shrink-0"/> {{ $message }}
                </span> 
                @enderror
            </div>

            {{-- 11. Apakah orang tua/ lingkungan sekitar mengajak Ananda untuk membantu mengerjakan pekerjaan rumah... --}}
            <div class="pt-6 border-t border-[#EAE5D9] p-3 rounded-sm @error('health_and_welfare.chores_encouraged') bg-rose-50/50 border border-red-300 @enderror">
                <label class="block text-sm font-bold text-gray-800 mb-1">11. Apakah orang tua/ lingkungan sekitar mengajak Ananda untuk membantu mengerjakan pekerjaan rumah seperti membersihkan kamar, mencuci piring dll?</label>
                <p class="text-xs text-gray-500 mb-3 leading-relaxed">Pilihlah frekuensi yang sesuai untuk setiap pihak di bawah ini (bisa memilih satu atau lebih pihak):</p>

                <div class="sm:hidden text-[11px] text-[#1E715B] font-medium flex items-center gap-1.5 mb-2.5 bg-emerald-50/80 px-2.5 py-1.5 rounded border border-emerald-200/60">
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
                                $choresSubjects = [
                                    'Ayah' => 'Ayah',
                                    'Ibu' => 'Ibu',
                                    'Lingkungan Sekitar' => 'Lingkungan Sekitar',
                                ];
                                $columns = ['Tidak Pernah', 'Jarang', 'Kadang-kadang', 'Sering', 'Selalu'];
                            @endphp
                            @foreach($choresSubjects as $subjKey => $subjLabel)
                            @php
                                $currentVal = $health_and_welfare['chores_encouraged'][$subjKey] ?? '';
                                $slugKey = \Illuminate\Support\Str::slug($subjKey);
                            @endphp
                            <tr class="hover:bg-teal-50/20 transition-colors {{ !empty($currentVal) ? 'bg-emerald-50/15' : '' }}">
                                <td class="sticky left-0 z-10 bg-[#FDFCF8] py-3 px-3 sm:px-4 border-r border-[#EAE5D9] shadow-[1px_0_0_0_#EAE5D9]">
                                    <div class="flex items-center justify-between gap-1.5">
                                        <span class="text-xs sm:text-sm font-bold text-gray-800">{{ $subjLabel }}</span>
                                        @if(!empty($currentVal))
                                        <button type="button" 
                                                wire:click="$set('health_and_welfare.chores_encouraged.{{ $subjKey }}', '')"
                                                class="text-[10px] text-gray-400 hover:text-rose-600 font-normal underline cursor-pointer"
                                                title="Kosongkan pilihan untuk {{ $subjLabel }}">
                                            Batal
                                        </button>
                                        @endif
                                    </div>
                                    @if(!empty($currentVal))
                                    <div class="text-[10px] text-teal-700 font-medium mt-0.5 sm:hidden">
                                        Pilihan: <span class="font-bold">{{ $currentVal }}</span>
                                    </div>
                                    @endif
                                </td>
                                @foreach($columns as $col)
                                @php
                                    $isSelected = ($currentVal === $col);
                                @endphp
                                <td class="py-2.5 px-1 sm:px-2 text-center align-middle transition-colors {{ $isSelected ? 'bg-teal-50/80 font-bold' : 'hover:bg-teal-50/30' }}">
                                    <label class="flex flex-col items-center justify-center p-2 rounded cursor-pointer group">
                                        <input type="radio" 
                                               name="chores_encouraged_{{ $slugKey }}"
                                               wire:model.live="health_and_welfare.chores_encouraged.{{ $subjKey }}" 
                                               value="{{ $col }}" 
                                               class="w-4 h-4 sm:w-4.5 sm:h-4.5 text-[#1E715B] focus:ring-[#1E715B] border-gray-300 cursor-pointer">
                                        <span class="sr-only">{{ $subjLabel }} - {{ $col }}</span>
                                    </label>
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @error('health_and_welfare.chores_encouraged') 
                <span class="text-xs text-red-500 mt-2.5 flex items-center gap-1 font-bold">
                    <x-lucide-alert-circle class="w-3.5 h-3.5 shrink-0"/> {{ $message }}
                </span> 
                @enderror
            </div>
        </div>
    </div>
</div>
