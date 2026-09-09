<footer class="w-full border-t border-[#EAE5D9] bg-[#F2ECE4]/90 mt-auto">
    <div class="max-w-md mx-auto px-6 py-5 flex flex-col items-center gap-3 text-center">

        {{-- Logo --}}
        <div class="flex items-center justify-center gap-3">
            <img src="{{ asset('logos/bappeda.png') }}"    alt="Bappeda"          class="h-8 w-auto object-contain">
            <img src="{{ asset('logos/kab-blitar.png') }}" alt="Kabupaten Blitar" class="h-7 w-auto object-contain">
        </div>

        {{-- Nama --}}
        <div class="flex flex-col items-center gap-0.5">
            <span class="font-serif italic text-gray-800 font-bold text-sm leading-tight">SI JARIK</span>
            <span class="text-[11px] font-mono text-gray-400">
                {{ \App\Models\SiteSetting::get('footer_text', 'Bappeda Kabupaten Blitar') }}
            </span>
        </div>

        {{-- Kontak --}}
        @if(\App\Models\SiteSetting::get('show_contact', true))
        @php
            $email = \App\Models\SiteSetting::get('contact_email');
            $phone = \App\Models\SiteSetting::get('contact_phone');
        @endphp
        @if($email || $phone)
        <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-1.5 text-[11px] font-mono text-gray-500">
            @if($email)
            <a href="mailto:{{ $email }}" class="flex items-center gap-1.5 hover:text-[#1E715B] transition-colors">
                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                {{ $email }}
            </a>
            @endif
            @if($phone)
            <a href="tel:{{ $phone }}" class="flex items-center gap-1.5 hover:text-[#1E715B] transition-colors">
                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                {{ $phone }}
            </a>
            @endif
        </div>
        @endif
        @endif

    </div>
</footer>