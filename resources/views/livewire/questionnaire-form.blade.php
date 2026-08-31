<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100 p-4 font-sans">
    <div class="w-full max-w-3xl backdrop-blur-lg bg-white/40 border border-white/40 shadow-2xl rounded-3xl p-8 relative overflow-hidden">
        
        <!-- Decoration -->
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-blue-400 rounded-full mix-blend-multiply filter blur-2xl opacity-30"></div>
        <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-purple-400 rounded-full mix-blend-multiply filter blur-2xl opacity-30"></div>

        <div class="relative z-10">
            <h1 class="text-3xl font-bold text-gray-800 mb-2 text-center">SI JARIK</h1>
            <p class="text-gray-600 text-center mb-8">Sistem Jaring Aspirasi Anak Blitar</p>

            @if (session()->has('success'))
                <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 backdrop-blur-md">
                    {{ session('success') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 backdrop-blur-md">
                    {{ session('error') }}
                </div>
            @endif

            <form wire:submit.prevent="submit">
                <!-- STEP 1: Profil -->
                <div x-show="$wire.step === 1" x-transition>
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b border-gray-300/50 pb-2">1. Profil Responden</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                            <input type="text" wire:model="name" class="mt-1 block w-full rounded-xl border-gray-300 bg-white/50 backdrop-blur-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3" required>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Lahir (Usia 10-18 tahun)</label>
                            <input type="date" wire:model="dob" class="mt-1 block w-full rounded-xl border-gray-300 bg-white/50 backdrop-blur-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
                            <div class="mt-2 space-x-4">
                                <label class="inline-flex items-center">
                                    <input type="radio" wire:model="gender" value="L" class="text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                    <span class="ml-2 text-gray-700">Laki-laki</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" wire:model="gender" value="P" class="text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                    <span class="ml-2 text-gray-700">Perempuan</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kecamatan</label>
                            <select wire:model.live="district_id" class="mt-1 block w-full rounded-xl border-gray-300 bg-white/50 backdrop-blur-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3" required>
                                <option value="">Pilih Kecamatan</option>
                                @foreach($districts as $district)
                                    <option value="{{ $district->id }}">{{ $district->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        @if(!empty($villages))
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Desa / Kelurahan</label>
                            <select wire:model="village_id" class="mt-1 block w-full rounded-xl border-gray-300 bg-white/50 backdrop-blur-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3" required>
                                <option value="">Pilih Desa/Kelurahan</option>
                                @foreach($villages as $village)
                                    <option value="{{ $village->id }}">{{ $village->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- STEP 2: Pendidikan -->
                <div x-show="$wire.step === 2" x-transition style="display: none;">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b border-gray-300/50 pb-2">2. Status Pendidikan</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status Pendidikan Saat Ini</label>
                            <select wire:model.live="education_status" class="block w-full rounded-xl border-gray-300 bg-white/50 backdrop-blur-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3">
                                <option value="">Pilih Status</option>
                                <option value="Bersekolah">Bersekolah</option>
                                <option value="Belum pernah bersekolah">Belum Pernah Bersekolah</option>
                                <option value="Putus sekolah">Putus Sekolah</option>
                            </select>
                        </div>

                        <!-- Jika Bersekolah -->
                        @if($education_status == 'Bersekolah')
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Jenis Pendidikan</label>
                                <select wire:model.live="education_type" class="mt-1 block w-full rounded-xl border-gray-300 bg-white/50 backdrop-blur-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3">
                                    <option value="">Pilih Jenis</option>
                                    <option value="Formal">Formal</option>
                                    <option value="Kesetaraan">Kesetaraan</option>
                                </select>
                            </div>
                            
                            @if($education_type == 'Formal')
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Jenjang</label>
                                    <select wire:model="formal_level" class="mt-1 block w-full rounded-xl border-gray-300 bg-white/50 backdrop-blur-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3">
                                        <option value="">Pilih Jenjang</option>
                                        <option value="SD/MI">SD/MI</option>
                                        <option value="SMP/MTs">SMP/MTs</option>
                                        <option value="SMA/SMK/MA">SMA/SMK/MA</option>
                                    </select>
                                </div>
                            @endif
                        @endif

                        <!-- Jika Belum Pernah -->
                        @if($education_status == 'Belum pernah bersekolah')
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Mengapa belum pernah bersekolah?</label>
                                <textarea wire:model="reason_never_school" class="mt-1 block w-full rounded-xl border-gray-300 bg-white/50 backdrop-blur-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3"></textarea>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- STEP 3: Sipil & Partisipasi -->
                <div x-show="$wire.step === 3" x-transition style="display: none;">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b border-gray-300/50 pb-2">3. Hak Sipil & Partisipasi</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Apakah Ananda memiliki Akta Kelahiran?</label>
                            <select wire:model="has_akta" class="block w-full rounded-xl border-gray-300 bg-white/50 backdrop-blur-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3">
                                <option value="">Pilih...</option>
                                <option value="Ya">Ya</option>
                                <option value="Tidak">Tidak</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- STEP 4: Selesai Skeleton -->
                <div x-show="$wire.step === 4" x-transition style="display: none;">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b border-gray-300/50 pb-2">4. Konfirmasi</h2>
                    <p class="text-gray-700 mb-4">Pastikan data yang Anda isi sudah benar. Tekan Kirim untuk menyimpan aspirasi Anda.</p>
                </div>


                <!-- Navigasi Bawah -->
                <div class="mt-8 flex justify-between items-center border-t border-gray-300/50 pt-4">
                    @if($step > 1)
                        <button type="button" wire:click="prevStep" class="px-6 py-2 rounded-xl bg-gray-200 text-gray-700 hover:bg-gray-300 transition duration-300 font-semibold shadow-sm">
                            Kembali
                        </button>
                    @else
                        <div></div>
                    @endif

                    @if($step < 4)
                        <button type="button" wire:click="nextStep" class="px-6 py-2 rounded-xl bg-indigo-600 text-white hover:bg-indigo-700 transition duration-300 font-semibold shadow-md">
                            Selanjutnya
                        </button>
                    @else
                        <button type="submit" class="px-6 py-2 rounded-xl bg-gradient-to-r from-blue-500 to-indigo-600 text-white hover:from-blue-600 hover:to-indigo-700 transition duration-300 font-bold shadow-md flex items-center" wire:loading.attr="disabled">
                            <span wire:loading.remove>Kirim Aspirasi</span>
                            <span wire:loading>Memproses...</span>
                        </button>
                    @endif
                </div>

            </form>
        </div>
    </div>
</div>
