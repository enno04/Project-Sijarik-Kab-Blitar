<div class="w-full min-h-screen flex flex-col">
    <!-- Top Nav -->
    <nav class="w-full bg-[#F2ECE4]/95 backdrop-blur-md border-b border-[#EAE5D9] sticky top-0 z-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 py-2.5 flex justify-between items-center">
            <div class="font-bold font-serif text-base sm:text-lg tracking-tight text-[#1c1917] flex items-center gap-2 sm:gap-3">
                <x-lucide-clipboard-list class="w-4 h-4 sm:w-5 sm:h-5 text-[#1E715B]" /> SI JARIK
            </div>
            <a href="/" class="text-[10px] sm:text-xs font-mono text-gray-500 hover:text-gray-900 transition-colors uppercase tracking-widest flex items-center gap-1 sm:gap-2 border border-gray-200 px-2 sm:px-3 py-1 sm:py-1.5 rounded-sm bg-white shadow-sm">
                <x-lucide-arrow-left class="w-3 h-3"/> Beranda
            </a>
        </div>
        <!-- Progress Bar -->
        <div class="w-full h-1 bg-[#EAE5D9]">
            <div class="h-full bg-[#1E715B] transition-all duration-500 ease-out" :style="'width: ' + ($wire.step / 5) * 100 + '%'"></div>
        </div>
    </nav>

    <main class="w-full max-w-4xl mx-auto px-4 sm:px-6 py-10 md:py-16">
        
        @if (session()->has('success'))
            <div class="mb-10 p-6 bg-white border border-[#1E715B]/30 shadow-md rounded-sm text-center">
                <div class="w-16 h-16 bg-[#1E715B]/10 rounded-full flex items-center justify-center mx-auto mb-4">
                    <x-lucide-check-circle class="w-8 h-8 text-[#1E715B]" />
                </div>
                <h3 class="text-2xl font-bold font-serif text-[#1C1917] mb-2">Terima Kasih!</h3>
                <p class="text-gray-600">{{ session('success') }}</p>
                <button wire:click="$set('step', 1)" class="mt-6 px-6 py-2 border border-gray-300 rounded-sm text-sm font-semibold text-gray-700 hover:bg-gray-50">Isi Kuesioner Baru</button>
            </div>
        @endif

        <form wire:submit.prevent="submit" class="relative">
            
            <!-- STEP 1: PROFIL RESPONDEN -->
            <div x-show="$wire.step === 1" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="mb-6 border-b border-[#EAE5D9] pb-4">
                    <div class="text-xs font-mono text-[#1E715B] font-bold tracking-[0.2em] uppercase mb-3">Langkah 1 dari 5</div>
                    <h2 class="text-3xl md:text-4xl font-bold font-serif text-[#1C1917]">Profil Responden</h2>
                    <p class="text-gray-500 mt-3 font-medium leading-relaxed">Sistem akan membatasi pengisian hanya satu kali per data. Ditujukan untuk anak usia 10-18 tahun.</p>
                </div>

                <div class="space-y-8 bg-white p-8 md:p-10 border border-[#EAE5D9] shadow-sm rounded-sm">
                    <!-- Nama & TTL -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-sm font-bold text-gray-800 mb-2">1. Nama Lengkap</label>
                            <input type="text" wire:model="name" class="w-full px-4 py-3 bg-[#FDFCF8] border rounded-sm focus:outline-none focus:ring-1 transition-all @error('name') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-[#EAE5D9] focus:border-[#1E715B] focus:ring-[#1E715B] @enderror">
                            @error('name') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-800 mb-2">2. Tanggal Lahir</label>
                            <input type="date" wire:model="dob" 
                                min="{{ now()->subYears(18)->format('Y-m-d') }}" 
                                max="{{ now()->subYears(10)->format('Y-m-d') }}" 
                                class="w-full px-4 py-3 bg-[#FDFCF8] border rounded-sm focus:outline-none focus:ring-1 transition-all @error('dob') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-[#EAE5D9] focus:border-[#1E715B] focus:ring-[#1E715B] @enderror">
                            @error('dob') 
                                <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> 
                            @else
                                <p class="text-[10px] mt-2 text-gray-400 font-mono uppercase tracking-wide">Pilih rentang usia 10 - 18 thn.</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Jenis Kelamin & Alamat -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-6 border-t border-[#EAE5D9]/50">
                        <div>
                            <label class="block text-sm font-bold text-gray-800 mb-3">3. Jenis Kelamin</label>
                            <div class="flex gap-4">
                                <label class="flex-1 flex items-center gap-3 p-3 border border-[#EAE5D9] bg-[#FDFCF8] rounded-sm cursor-pointer hover:bg-gray-50 has-[:checked]:border-[#1E715B] has-[:checked]:bg-[#1E715B]/5 transition-all @error('gender') border-red-500 @enderror">
                                    <input type="radio" wire:model="gender" value="L" class="w-4 h-4 text-[#1E715B]"> Laki-laki
                                </label>
                                <label class="flex-1 flex items-center gap-3 p-3 border border-[#EAE5D9] bg-[#FDFCF8] rounded-sm cursor-pointer hover:bg-gray-50 has-[:checked]:border-[#1E715B] has-[:checked]:bg-[#1E715B]/5 transition-all @error('gender') border-red-500 @enderror">
                                    <input type="radio" wire:model="gender" value="P" class="w-4 h-4 text-[#1E715B]"> Perempuan
                                </label>
                            </div>
                            @error('gender') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-800 mb-3">4a. Kecamatan</label>
                            <select wire:model.live="district_id" class="w-full px-4 py-3 bg-[#FDFCF8] border rounded-sm focus:outline-none focus:ring-1 transition-all @error('district_id') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-[#EAE5D9] focus:border-[#1E715B] @enderror">
                                <option value="">Pilih Kecamatan...</option>
                                @foreach($districts as $district)
                                    <option value="{{ $district->id }}">{{ $district->name }}</option>
                                @endforeach
                            </select>
                            @error('district_id') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                        </div>
                    </div>

                    @if(!empty($villages))
                    <div class="animate-in fade-in slide-in-from-top-4 duration-300">
                        <label class="block text-sm font-bold text-gray-800 mb-3">4b. Desa/Kelurahan</label>
                        <select wire:model="village_id" class="w-full px-4 py-3 bg-[#FDFCF8] border rounded-sm focus:outline-none focus:ring-1 transition-all @error('village_id') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-[#EAE5D9] focus:border-[#1E715B] @enderror">
                            <option value="">Pilih Desa/Kelurahan...</option>
                            @foreach($villages as $village)
                                <option value="{{ $village->id }}">{{ $village->name }}</option>
                            @endforeach
                        </select>
                        @error('village_id') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                    </div>
                    @endif

                    <!-- Pendidikan -->
                    <div class="pt-6 border-t border-[#EAE5D9]/50">
                        <label class="block text-sm font-bold text-gray-800 mb-3">5. Status pendidikan Ananda:</label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            @foreach(['Bersekolah', 'Belum pernah bersekolah', 'Putus sekolah'] as $status)
                                <label class="flex items-center gap-3 p-4 border border-[#EAE5D9] bg-[#FDFCF8] rounded-sm cursor-pointer hover:bg-gray-50 has-[:checked]:border-[#1E715B] has-[:checked]:bg-[#1E715B]/5 transition-all @error('profile.education_status') border-red-500 @enderror">
                                    <input type="radio" wire:model.live="profile.education_status" value="{{ $status }}" class="w-4 h-4 text-[#1E715B]"> <span class="font-medium">{{ $status }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('profile.education_status') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                    </div>

                    <!-- BERSEKOLAH -->
                    @if(isset($profile['education_status']) && $profile['education_status'] == 'Bersekolah')
                        <div class="p-8 bg-[#FCF8F3] border @error('profile.education_type') border-red-500 @else border-[#E8D9C8] @enderror rounded-sm animate-in fade-in zoom-in-95 space-y-8">
                            <div>
                                <label class="block text-sm font-bold text-[#8C6D46] mb-4">a. Jenis pendidikan yang sedang diikuti:</label>
                                <div class="flex gap-4">
                                    <label class="flex items-center gap-3"><input type="radio" wire:model.live="profile.education_type" value="Formal" class="w-4 h-4 text-[#1E715B]"> <span class="font-medium text-gray-800">Formal</span></label>
                                    <label class="flex items-center gap-3"><input type="radio" wire:model.live="profile.education_type" value="Pendidikan Kesetaraan" class="w-4 h-4 text-[#1E715B]"> <span class="font-medium text-gray-800">Pendidikan Kesetaraan</span></label>
                                </div>
                                @error('profile.education_type') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                            </div>
                            
                            @if(isset($profile['education_type']) && $profile['education_type'] == 'Formal')
                            <div class="pt-6 border-t border-[#E8D9C8]/60">
                                <label class="block text-sm font-bold text-[#8C6D46] mb-3">b. Jenjang & Nama Sekolah</label>
                                <div class="flex flex-col sm:flex-row gap-4">
                                    <div class="flex-1">
                                        <select wire:model="profile.formal_level" class="w-full px-4 py-3 bg-white border @error('profile.formal_level') border-red-500 @else border-[#EAE5D9] @enderror rounded-sm focus:outline-none focus:border-[#1E715B]">
                                            <option value="">Pilih Jenjang...</option>
                                            <option value="SD/MI">SD/MI</option>
                                            <option value="SMP/MTs">SMP/MTs</option>
                                            <option value="SMA/SMK/MA">SMA/SMK/MA</option>
                                        </select>
                                        @error('profile.formal_level') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                                    </div>
                                    <div class="flex-1">
                                        <input type="text" wire:model="profile.school_name" class="w-full px-4 py-3 bg-white border border-[#EAE5D9] rounded-sm focus:outline-none focus:border-[#1E715B]" placeholder="Ketik nama sekolah (opsional)...">
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if(isset($profile['education_type']) && $profile['education_type'] == 'Pendidikan Kesetaraan')
                            <div class="pt-6 border-t border-[#E8D9C8]/60">
                                <label class="block text-sm font-bold text-[#8C6D46] mb-3">c. Program Kesetaraan</label>
                                <div class="flex flex-wrap gap-6">
                                    @foreach(['Paket A', 'Paket B', 'Paket C'] as $paket)
                                    <label class="flex items-center gap-3">
                                        <input type="radio" wire:model="profile.equality_program" value="{{ $paket }}" class="w-4 h-4 text-[#1E715B]"> <span class="font-medium text-gray-800">{{ $paket }}</span>
                                    </label>
                                    @endforeach
                                </div>
                                @error('profile.equality_program') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                            </div>
                            @endif
                        </div>
                    @endif

                    <!-- BELUM PERNAH BERSEKOLAH -->
                    @if(isset($profile['education_status']) && $profile['education_status'] == 'Belum pernah bersekolah')
                        <div class="p-8 bg-rose-50 border @error('profile.reason_never_school') border-red-500 @else border-rose-100 @enderror rounded-sm animate-in fade-in zoom-in-95 space-y-4">
                            <label class="block text-sm font-bold text-rose-800 mb-5">Mengapa Ananda belum pernah bersekolah? (Pilih satu yang paling sesuai)</label>
                            @php
                                $reasons = [
                                    'Orang tua/wali belum mendaftarkan saya ke sekolah.',
                                    'Saya tidak memiliki biaya untuk bersekolah.',
                                    'Sekolah terlalu jauh atau sulit dijangkau.',
                                    'Saya harus membantu orang tua bekerja atau mengurus keluarga.',
                                    'Kondisi kesehatan atau disabilitas membuat saya belum bisa bersekolah.',
                                    'Saya belum memiliki dokumen yang diperlukan (misalnya akta kelahiran, kartu identitas, atau kartu keluarga).',
                                    'Saya tidak diizinkan bersekolah.'
                                ];
                            @endphp
                            <div class="space-y-3">
                                @foreach($reasons as $reason)
                                    <label class="flex items-start gap-4 cursor-pointer hover:bg-white/50 p-3 rounded-sm transition-colors border border-transparent has-[:checked]:border-rose-200 has-[:checked]:bg-white">
                                        <input type="radio" wire:model="profile.reason_never_school" value="{{ $reason }}" class="mt-1 w-4 h-4 text-rose-600 focus:ring-rose-500"> 
                                        <span class="text-gray-800 text-sm leading-relaxed font-medium">{{ $reason }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('profile.reason_never_school') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                        </div>
                    @endif

                    <!-- PUTUS SEKOLAH -->
                    @if(isset($profile['education_status']) && $profile['education_status'] == 'Putus sekolah')
                        <div class="p-8 bg-rose-50 border border-rose-100 rounded-sm animate-in fade-in zoom-in-95 space-y-8 shadow-sm">
                            <div>
                                <label class="block text-sm font-bold text-rose-800 mb-4">a. Jenjang terakhir yang pernah ditempuh:</label>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                    @foreach(['PAUD/ TK', 'SD/MI', 'SMP/MTs', 'SMA/SMK/MA', 'Paket A', 'Paket B', 'Paket C'] as $lvl)
                                    <label class="flex items-center gap-3 p-3 bg-white border border-rose-200 rounded-sm cursor-pointer hover:bg-rose-100 has-[:checked]:border-rose-500 has-[:checked]:bg-rose-100 transition-colors @error('profile.last_level') border-red-500 @enderror">
                                        <input type="radio" wire:model.live="profile.last_level" value="{{ $lvl }}" class="w-4 h-4 text-rose-600 focus:ring-rose-500">
                                        <span class="text-sm font-semibold text-gray-800">{{ $lvl }}</span>
                                    </label>
                                    @endforeach
                                </div>
                                @error('profile.last_level') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                            </div>
                            
                            @php
                                $kelasMap = [
                                    'SD/MI' => ['Kelas 1', 'Kelas 2', 'Kelas 3', 'Kelas 4', 'Kelas 5', 'Kelas 6'],
                                    'SMP/MTs' => ['Kelas 7', 'Kelas 8', 'Kelas 9'],
                                    'SMA/SMK/MA' => ['Kelas 10', 'Kelas 11', 'Kelas 12'],
                                    'Paket A' => ['Kelas 5', 'Kelas 6'],
                                    'Paket B' => ['Kelas 7', 'Kelas 8', 'Kelas 9'],
                                    'Paket C' => ['Kelas 10', 'Kelas 11', 'Kelas 12']
                                ];
                                $selectedLvl = $profile['last_level'] ?? null;
                            @endphp

                            @if($selectedLvl && array_key_exists($selectedLvl, $kelasMap))
                            <div class="pt-6 border-t border-rose-200/60 animate-in fade-in duration-300">
                                <label class="block text-sm font-bold text-rose-800 mb-3">b. Kelas terakhir (Otomatis berdasarkan jenjang):</label>
                                <select wire:model="profile.last_class" class="w-full md:w-1/2 px-4 py-3 bg-white border @error('profile.last_class') border-red-500 @else border-rose-200 @enderror rounded-sm focus:outline-none focus:border-rose-500 shadow-sm">
                                    <option value="">Pilih Kelas...</option>
                                    @foreach($kelasMap[$selectedLvl] as $kls)
                                        <option value="{{ $kls }}">{{ $kls }}</option>
                                    @endforeach
                                </select>
                                @error('profile.last_class') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                            </div>
                            @endif

                            <div class="pt-6 border-t border-rose-200/60">
                                <label class="block text-sm font-bold text-rose-800 mb-4">c. Mengapa Ananda berhenti sekolah? (Pilih satu jawaban)</label>
                                @php
                                    $dropoutReasons = [
                                        'Saya harus membantu orang tua bekerja atau mengurus keluarga.',
                                        'Orang tua/wali tidak mengizinkan saya melanjutkan sekolah.',
                                        'Biaya sekolah atau biaya pendukung sekolah terlalu berat bagi keluarga saya.',
                                        'Saya lebih memilih bekerja atau mencari penghasilan.',
                                        'Saya menikah atau harus mengurus keluarga.',
                                        'Saya sedang hamil atau memiliki anak.',
                                        'Saya sering sakit atau memiliki kondisi disabilitas sehingga tidak bisa melanjutkan sekolah.',
                                        'Sekolah terlalu jauh atau sulit dijangkau.',
                                        'Saya merasa tidak nyaman atau tidak aman di sekolah (misalnya karena dibully atau mengalami kekerasan).',
                                        'Saya kesulitan mengikuti pelajaran sehingga memilih berhenti sekolah.',
                                        'Saya tidak ingin melanjutkan sekolah.',
                                        'Saya tidak memiliki dokumen yang diperlukan untuk sekolah (misalnya akta kelahiran atau Kartu Keluarga).',
                                        'Sekolah saya tutup, pindah, atau ada alasan lain yang membuat saya tidak bisa melanjutkan sekolah.'
                                    ];
                                @endphp
                                <div class="space-y-3 @error('profile.reason_dropout') p-2 border border-red-500 rounded-sm @enderror">
                                    @foreach($dropoutReasons as $dr)
                                        <label class="flex items-start gap-4 cursor-pointer hover:bg-white/50 p-3 rounded-sm transition-colors border border-transparent has-[:checked]:border-rose-200 has-[:checked]:bg-white">
                                            <input type="radio" wire:model="profile.reason_dropout" value="{{ $dr }}" class="mt-1 w-4 h-4 text-rose-600 focus:ring-rose-500"> 
                                            <span class="text-gray-800 text-sm leading-relaxed font-medium">{{ $dr }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('profile.reason_dropout') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- STEP 2, 3, 4, 5 Minimal implementation -->
            <div x-show="$wire.step === 2" style="display: none;">
                <div class="mb-6 border-b border-[#EAE5D9] pb-4"><h2 class="text-3xl font-bold font-serif text-[#1C1917]">Hak Sipil & Partisipasi Anak</h2></div>
                <div class="space-y-8 bg-white p-8 border border-[#EAE5D9] rounded-sm">
                    <label class="block text-sm font-bold text-gray-800 mb-3">1. Apakah Ananda memiliki Akta Kelahiran?</label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-3"><input type="radio" wire:model="civil_rights.has_akta" value="Ya" class="w-4 h-4 text-[#1E715B]"> Ya</label>
                        <label class="flex items-center gap-3"><input type="radio" wire:model="civil_rights.has_akta" value="Tidak" class="w-4 h-4 text-[#1E715B]"> Tidak</label>
                    </div>
                    @error('civil_rights.has_akta') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                </div>
            </div>
            <div x-show="$wire.step === 3" style="display: none;">
                <div class="mb-6 border-b border-[#EAE5D9] pb-4"><h2 class="text-3xl font-bold font-serif text-[#1C1917]">Lingkungan Keluarga</h2></div>
                <div class="space-y-8 bg-white p-8 border border-[#EAE5D9] rounded-sm">
                    <label class="block text-sm font-bold text-gray-800 mb-3">1. Dengan siapakah Ananda tinggal saat ini?</label>
                    <select wire:model="family_environment.lives_with" class="w-full px-4 py-3 bg-[#FDFCF8] border border-[#EAE5D9] rounded-sm">
                        <option value="">Pilih...</option><option value="Orang tua">Orang tua</option><option value="Lainnya">Lainnya</option>
                    </select>
                    @error('family_environment.lives_with') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                </div>
            </div>
            <div x-show="$wire.step === 4" style="display: none;">
                <div class="mb-6 border-b border-[#EAE5D9] pb-4"><h2 class="text-3xl font-bold font-serif text-[#1C1917]">Kesehatan & Kegiatan Luang</h2></div>
                <div class="space-y-8 bg-white p-8 border border-[#EAE5D9] rounded-sm">
                    <label class="block text-sm font-bold text-gray-800 mb-3">1. Hal apa yang paling mengganggu kesehatan anak-anak saat ini?</label>
                    <select wire:model="health_and_welfare.main_issue" class="w-full px-4 py-3 bg-[#FDFCF8] border border-[#EAE5D9] rounded-sm">
                        <option value="">Pilih Isu...</option><option value="Kurang gizi">Kurang gizi</option><option value="Lainnya">Lainnya</option>
                    </select>
                    @error('health_and_welfare.main_issue') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                </div>
            </div>
            <div x-show="$wire.step === 5" style="display: none;">
                <div class="mb-6 border-b border-[#EAE5D9] pb-4"><h2 class="text-3xl font-bold font-serif text-[#1C1917]">Perlindungan Khusus</h2></div>
                <div class="space-y-8 bg-white p-8 border border-[#EAE5D9] rounded-sm">
                    <label class="block text-sm font-bold text-gray-800 mb-3">1. Di mana anak paling sering merasa tidak aman?</label>
                    <select wire:model="special_protection.unsafe_place" class="w-full px-4 py-3 bg-[#FDFCF8] border border-[#EAE5D9] rounded-sm">
                        <option value="">Pilih Tempat...</option><option value="Rumah">Rumah</option><option value="Jalan umum">Jalan umum</option>
                    </select>
                    @error('special_protection.unsafe_place') <span class="text-xs text-red-500 mt-2 flex items-center gap-1 font-bold"><x-lucide-alert-circle class="w-3 h-3"/> {{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Navigation Buttons -->
            <div class="mt-6 flex items-center justify-between">
                @if($step > 1)
                    <button type="button" wire:click="prevStep" class="px-6 py-3 border border-gray-300 text-gray-700 font-bold hover:bg-gray-50 transition-colors rounded-sm flex items-center gap-2">
                        <x-lucide-arrow-left class="w-4 h-4" /> Kembali
                    </button>
                @else
                    <div></div>
                @endif

                @if($step < 5)
                    <button type="button" wire:click="nextStep" wire:loading.attr="disabled" wire:target="nextStep" class="px-8 py-3 justify-center bg-[#1E715B] text-white font-bold hover:bg-[#155a47] transition-colors rounded-sm shadow-md flex items-center gap-2 disabled:opacity-75 disabled:cursor-wait">
                        <span wire:loading.remove wire:target="nextStep" class="flex items-center gap-2">Lanjut <x-lucide-arrow-right class="w-4 h-4" /></span>
                        <span wire:loading.flex wire:target="nextStep" class="items-center gap-2"><x-lucide-loader-2 class="w-4 h-4 animate-spin" /> Memproses</span>
                    </button>
                @else
                    <button type="submit" class="px-10 py-4 justify-center bg-[#1C1917] text-white font-bold hover:bg-black transition-colors rounded-sm shadow-xl flex items-center gap-2 text-lg disabled:opacity-75 disabled:cursor-wait" wire:loading.attr="disabled">
                        <span wire:loading.remove class="flex items-center gap-2">Simpan Kuesioner <x-lucide-send class="w-5 h-5" /></span>
                        <span wire:loading.flex class="items-center gap-2"><x-lucide-loader-2 class="w-5 h-5 animate-spin" /> Menyimpan Data...</span>
                    </button>
                @endif
            </div>

        </form>
    </main>
    <!-- Footer -->
    <!-- Footer -->
    <!-- Footer -->
    <footer class="w-full border-t border-[#EAE5D9] bg-[#F2ECE4]/95 mt-auto py-5 md:py-6">
        <div class="max-w-5xl mx-auto px-4 md:px-6 flex flex-row justify-between items-center gap-3 sm:gap-6 text-xs text-gray-500 font-mono">
            <!-- Left Side: Logos & Branding -->
            <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0">
                <div class="flex items-center gap-1.5 sm:gap-2">
                    <img src="{{ asset('logos/bappeda.png') }}" alt="Bappeda" class="h-8 sm:h-10 md:h-11 w-auto object-contain">
                    <img src="{{ asset('logos/kota-blitar.png') }}" alt="Kabupaten Blitar" class="h-8 sm:h-10 md:h-11 w-auto object-contain">
                </div>
                <div class="h-6 w-px bg-[#D4CFC6] mx-0.5 hidden sm:block"></div>
                <div class="flex flex-col text-left">
                    <span class="font-serif italic text-gray-800 font-bold text-xs sm:text-sm leading-tight">SI JARIK</span> 
                    <span class="text-[9px] sm:text-[10px] text-gray-500 font-sans leading-tight">Sistem Informasi Jaring Aspirasi Anak</span>
                </div>
            </div>

            <!-- Right Side: Contacts (Aligned to Right) -->
            <div class="flex flex-col sm:flex-row items-end sm:items-center gap-1 sm:gap-6 text-right">
                <a href="mailto:bappeda@blitarkab.go.id" class="hover:text-[#1E715B] transition-colors text-[10px] sm:text-xs">
                    bappeda@blitarkab.go.id
                </a>
                <span class="text-gray-300 hidden sm:inline">|</span> 
                <a href="tel:+6299999999999" class="hover:text-[#1E715B] transition-colors text-[10px] sm:text-xs">
                    +62 9999-9999-9999
                </a>
            </div>
        </div>
    </footer>
</div>












