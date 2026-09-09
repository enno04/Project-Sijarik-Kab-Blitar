<x-admin-layout title="Edit Data Responden">
    <div class="max-w-3xl mx-auto py-4">
        {{-- Breadcrumb & Back --}}
        <div class="mb-6 flex items-center justify-between">
            <div>
                <a href="{{ route('admin.respondents.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-gray-500 hover:text-[#1E715B] transition-colors py-1 px-2 -ml-2 rounded-lg hover:bg-gray-100">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m15 18-6-6 6-6"/></svg>
                    <span>Kembali ke Daftar Responden</span>
                </a>
                <h2 class="text-2xl font-black font-serif text-[#1C1917] tracking-tight mt-1">Edit Data Demografi Responden</h2>
                <p class="text-xs text-gray-500 font-mono mt-0.5">ID Responden #{{ $respondent->id }} &bull; Terdaftar: {{ optional($respondent->created_at)->format('d/m/Y H:i') }} WIB</p>
            </div>
            <a href="{{ route('admin.respondents.show', $respondent->id) }}" class="px-3 py-1.5 text-xs font-semibold text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition shadow-xs">
                Lihat Detail Lengkap
            </a>
        </div>

        @if(session('error'))
            <div class="mb-5 p-4 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl flex items-center gap-2">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-6 sm:p-8" x-data="respondentEditForm()">
            <form method="POST" action="{{ route('admin.respondents.update', $respondent) }}">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    {{-- 1. Nama Lengkap --}}
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                            Nama Lengkap Responden <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name', $respondent->name) }}" required 
                            class="w-full rounded-xl border border-gray-300 bg-gray-50/50 px-4 py-2.5 text-sm focus:outline-none focus:border-[#1E715B] focus:bg-white focus:ring-1 focus:ring-[#1E715B] transition font-medium @error('name') border-rose-500 @enderror"
                            placeholder="Contoh: Enno Lerian">
                        @error('name')<p class="text-xs text-rose-500 mt-1 font-mono">{{ $message }}</p>@enderror
                    </div>

                    {{-- 2. Tanggal Lahir & Preview Umur --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                                Tanggal Lahir (DOB) <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" name="dob" x-model="dob" @change="calculateAge()" required 
                                class="w-full rounded-xl border border-gray-300 bg-gray-50/50 px-4 py-2.5 text-sm focus:outline-none focus:border-[#1E715B] focus:bg-white focus:ring-1 focus:ring-[#1E715B] transition font-mono @error('dob') border-rose-500 @enderror">
                            @error('dob')<p class="text-xs text-rose-500 mt-1 font-mono">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                                Perhitungan Umur Otomatis
                            </label>
                            <div class="h-[42px] px-4 rounded-xl border border-gray-200 bg-gray-100 flex items-center justify-between">
                                <span class="text-sm font-bold" :class="age !== null && age >= 10 && age <= 18 ? 'text-emerald-700' : 'text-amber-700'" x-text="age !== null ? age + ' Tahun' : '-'">
                                    {{ $respondent->age !== null ? $respondent->age . ' Tahun' : '-' }}
                                </span>
                                <span class="text-[11px] font-mono text-gray-500" x-text="ageDescription"></span>
                            </div>
                        </div>
                    </div>

                    {{-- 3. Jenis Kelamin --}}
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                            Jenis Kelamin <span class="text-rose-500">*</span>
                        </label>
                        @php
                            $currGender = old('gender', in_array($respondent->gender, ['Perempuan', 'P']) ? 'P' : 'L');
                        @endphp
                        <div class="grid grid-cols-2 gap-4">
                            <label class="flex items-center gap-3 p-3 border rounded-xl cursor-pointer transition-all hover:bg-gray-50 has-[:checked]:border-[#1E715B] has-[:checked]:bg-[#1E715B]/5">
                                <input type="radio" name="gender" value="L" {{ $currGender === 'L' ? 'checked' : '' }} class="text-[#1E715B] focus:ring-[#1E715B]">
                                <span class="text-sm font-bold text-gray-800">Laki-laki</span>
                            </label>
                            <label class="flex items-center gap-3 p-3 border rounded-xl cursor-pointer transition-all hover:bg-gray-50 has-[:checked]:border-[#1E715B] has-[:checked]:bg-[#1E715B]/5">
                                <input type="radio" name="gender" value="P" {{ $currGender === 'P' ? 'checked' : '' }} class="text-[#1E715B] focus:ring-[#1E715B]">
                                <span class="text-sm font-bold text-gray-800">Perempuan</span>
                            </label>
                        </div>
                        @error('gender')<p class="text-xs text-rose-500 mt-1 font-mono">{{ $message }}</p>@enderror
                    </div>

                    {{-- 4. Wilayah Domisili (Kecamatan & Desa) --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-gray-100">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                                Kecamatan <span class="text-rose-500">*</span>
                            </label>
                            <select name="district_id" x-model="selectedDistrictId" @change="onDistrictChange()" required 
                                class="w-full rounded-xl border border-gray-300 bg-gray-50/50 px-4 py-2.5 text-sm focus:outline-none focus:border-[#1E715B] focus:bg-white focus:ring-1 focus:ring-[#1E715B] transition">
                                <option value="">-- Pilih Kecamatan --</option>
                                @foreach($districts as $d)
                                    <option value="{{ $d->id }}" {{ (string)$respondent->district_id === (string)$d->id ? 'selected' : '' }}>
                                        Kec. {{ $d->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('district_id')<p class="text-xs text-rose-500 mt-1 font-mono">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                                Desa / Kelurahan <span class="text-rose-500">*</span>
                            </label>
                            <select name="village_id" x-model="selectedVillageId" required 
                                class="w-full rounded-xl border border-gray-300 bg-gray-50/50 px-4 py-2.5 text-sm focus:outline-none focus:border-[#1E715B] focus:bg-white focus:ring-1 focus:ring-[#1E715B] transition">
                                <option value="">-- Pilih Desa / Kelurahan --</option>
                                <template x-for="v in filteredVillages" :key="v.id">
                                    <option :value="v.id" :selected="String(v.id) === String(selectedVillageId)" x-text="v.name"></option>
                                </template>
                            </select>
                            @error('village_id')<p class="text-xs text-rose-500 mt-1 font-mono">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    {{-- 5. Status Pendidikan & Nama Sekolah --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-gray-100">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                                Status Pendidikan <span class="text-rose-500">*</span>
                            </label>
                            <select name="education_status" x-model="educationStatus" required 
                                class="w-full rounded-xl border border-gray-300 bg-gray-50/50 px-4 py-2.5 text-sm focus:outline-none focus:border-[#1E715B] focus:bg-white focus:ring-1 focus:ring-[#1E715B] transition">
                                <option value="Bersekolah">Bersekolah</option>
                                <option value="Putus sekolah">Putus sekolah</option>
                                <option value="Belum pernah bersekolah">Belum pernah bersekolah</option>
                            </select>
                            @error('education_status')<p class="text-xs text-rose-500 mt-1 font-mono">{{ $message }}</p>@enderror
                        </div>

                        <div x-show="educationStatus === 'Bersekolah'">
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                                Nama Sekolah
                            </label>
                            <input type="text" name="school_name" value="{{ old('school_name', $respondent->school_name) }}" 
                                class="w-full rounded-xl border border-gray-300 bg-gray-50/50 px-4 py-2.5 text-sm focus:outline-none focus:border-[#1E715B] focus:bg-white focus:ring-1 focus:ring-[#1E715B] transition"
                                placeholder="Contoh: SMK HARAPAN / SMPN 1">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" x-show="educationStatus === 'Bersekolah'">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                                Jalur Pendidikan
                            </label>
                            <select name="education_type" class="w-full rounded-xl border border-gray-300 bg-gray-50/50 px-4 py-2.5 text-sm focus:outline-none focus:border-[#1E715B] focus:bg-white focus:ring-1 focus:ring-[#1E715B] transition">
                                <option value="Formal" {{ old('education_type', $respondent->education_type) === 'Formal' ? 'selected' : '' }}>Formal</option>
                                <option value="Pendidikan Kesetaraan" {{ old('education_type', $respondent->education_type) === 'Pendidikan Kesetaraan' ? 'selected' : '' }}>Pendidikan Kesetaraan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                                Jenjang Pendidikan Formal
                            </label>
                            <select name="formal_level" class="w-full rounded-xl border border-gray-300 bg-gray-50/50 px-4 py-2.5 text-sm focus:outline-none focus:border-[#1E715B] focus:bg-white focus:ring-1 focus:ring-[#1E715B] transition">
                                <option value="SMA/SMK/MA" {{ old('formal_level', $respondent->formal_level) === 'SMA/SMK/MA' ? 'selected' : '' }}>SMA/SMK/MA</option>
                                <option value="SMP/MTs" {{ old('formal_level', $respondent->formal_level) === 'SMP/MTs' ? 'selected' : '' }}>SMP/MTs</option>
                                <option value="SD/MI" {{ old('formal_level', $respondent->formal_level) === 'SD/MI' ? 'selected' : '' }}>SD/MI</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-gray-100">
                    <a href="{{ route('admin.respondents.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1E715B] hover:bg-[#165b49] text-white text-sm font-bold shadow-xs hover:shadow transition-all flex items-center gap-2 cursor-pointer">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function respondentEditForm() {
            const allDistricts = @json($districts);
            const initialDob = "{{ old('dob', optional($respondent->dob)->format('Y-m-d')) }}";
            const initialDistrictId = "{{ old('district_id', $respondent->district_id) }}";
            const initialVillageId = "{{ old('village_id', $respondent->village_id) }}";

            return {
                dob: initialDob,
                age: null,
                ageDescription: '',
                selectedDistrictId: initialDistrictId,
                selectedVillageId: initialVillageId,
                filteredVillages: [],
                educationStatus: "{{ old('education_status', $respondent->education_status ?? 'Bersekolah') }}",

                init() {
                    this.onDistrictChange(false);
                    this.calculateAge();
                },

                calculateAge() {
                    if (!this.dob) {
                        this.age = null;
                        this.ageDescription = 'Pilih tanggal';
                        return;
                    }
                    const birthDate = new Date(this.dob);
                    const today = new Date();
                    let age = today.getFullYear() - birthDate.getFullYear();
                    const m = today.getMonth() - birthDate.getMonth();
                    if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                        age--;
                    }
                    this.age = Math.max(0, age);
                    if (this.age < 10) {
                        this.ageDescription = '⚠️ Di bawah 10 thn';
                    } else if (this.age > 18) {
                        this.ageDescription = '⚠️ Di atas 18 thn';
                    } else {
                        this.ageDescription = '✓ Rentang valid (10-18)';
                    }
                },

                onDistrictChange(resetVillage = true) {
                    const dist = allDistricts.find(d => String(d.id) === String(this.selectedDistrictId));
                    this.filteredVillages = dist ? (dist.villages || []) : [];
                    if (resetVillage) {
                        this.selectedVillageId = '';
                    }
                }
            };
        }
    </script>
</x-admin-layout>
