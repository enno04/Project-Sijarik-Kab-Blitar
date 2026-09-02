<x-admin-layout>
    <div class="mb-8">
        <h1 class="text-3xl font-black font-serif text-[#1C1917] tracking-tight mb-2">Ganti Password</h1>
        <p class="text-sm text-gray-500">Perbarui kata sandi Anda untuk menjaga keamanan akun.</p>
    </div>

    <div class="bg-white border-2 border-[#1C1917] rounded-xl shadow-[4px_4px_0px_0px_#1C1917] overflow-hidden max-w-2xl">
        <div class="bg-[#F9F8F6] px-6 py-4 border-b-2 border-[#1C1917] flex items-center gap-3">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="text-[#1E715B]"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
            <h2 class="text-lg font-bold text-[#1C1917]">Formulir Ganti Password</h2>
        </div>
        <div class="p-6">
            <form action="{{ route('admin.password.update') }}" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Password Saat Ini</label>
                    <input type="password" name="current_password" required class="w-full bg-[#FDFCF8] border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-[#1E715B] focus:ring-2 focus:ring-[#1E715B]/20 transition-all font-medium">
                    @error('current_password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Password Baru</label>
                    <input type="password" name="password" required class="w-full bg-[#FDFCF8] border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-[#1E715B] focus:ring-2 focus:ring-[#1E715B]/20 transition-all font-medium">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" required class="w-full bg-[#FDFCF8] border-2 border-[#EAE5D9] rounded-xl px-4 py-3 focus:outline-none focus:border-[#1E715B] focus:ring-2 focus:ring-[#1E715B]/20 transition-all font-medium">
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" class="flex items-center gap-2 px-8 py-3 bg-[#1E715B] text-white font-bold text-lg border-2 border-[#1C1917] rounded-xl shadow-[4px_4px_0px_0px_#1C1917] hover:shadow-[2px_2px_0px_0px_#1C1917] hover:translate-x-[2px] hover:translate-y-[2px] active:translate-x-[4px] active:translate-y-[4px] active:shadow-none transition-all">
                        Simpan Password
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Handle Laravel Flash Success
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#1E715B',
                timer: 3000,
                timerProgressBar: true
            });
        @endif
    </script>
</x-admin-layout>