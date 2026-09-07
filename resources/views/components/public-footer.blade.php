<footer class="w-full border-t border-[#EAE5D9] bg-[#F2ECE4]/90 mt-auto pt-8 pb-16 sm:py-6">
    <div class="max-w-5xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-6 md:gap-4 text-xs text-gray-500 font-mono">
        
        <!-- Branding Section -->
        <div class="flex flex-col sm:flex-row items-center gap-4 sm:gap-4 flex-wrap justify-center text-center sm:text-left">
            <div class="flex items-center justify-center gap-3 sm:gap-4">
                <img src="{{ asset('logos/bappeda.png') }}" alt="Bappeda" class="h-9 sm:h-10 w-auto object-contain drop-shadow-sm">
                <img src="{{ asset('logos/kab-blitar.png') }}" alt="Kabupaten Blitar" class="h-8 sm:h-9 w-auto object-contain drop-shadow-sm">
            </div>
            
            <div class="h-8 w-px bg-[#D4CFC6] mx-2 hidden sm:block"></div>
            
            <div class="flex flex-col">
                <span class="font-serif italic text-gray-800 font-bold text-base leading-tight">SI JARIK</span> 
                <span class="text-[11px] font-sans tracking-wide mt-0.5">{{ \App\Models\SiteSetting::get('footer_text', 'Bappeda Kabupaten Blitar') }}</span>
            </div>
        </div>
        
        <!-- Contact Section -->
        @if(\App\Models\SiteSetting::get('show_contact', true))
        <div class="flex flex-col sm:flex-row items-center gap-3 sm:gap-6 text-center w-full md:w-auto pt-6 border-t border-[#D4CFC6]/50 md:border-0 md:pt-0">
            @if(\App\Models\SiteSetting::get('contact_email'))
            <a href="mailto:{{ \App\Models\SiteSetting::get('contact_email') }}" class="hover:text-[#1E715B] transition-colors flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                {{ \App\Models\SiteSetting::get('contact_email') }}
            </a>
            @endif
            
            @if(\App\Models\SiteSetting::get('contact_email') && \App\Models\SiteSetting::get('contact_phone'))
            <span class="text-[#D4CFC6] hidden sm:inline">|</span> 
            @endif

            @if(\App\Models\SiteSetting::get('contact_phone'))
            <a href="tel:{{ \App\Models\SiteSetting::get('contact_phone') }}" class="hover:text-[#1E715B] transition-colors flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                Hubungi {{ \App\Models\SiteSetting::get('contact_phone') }}
            </a>
            @endif
        </div>
        @endif
        
    </div>
</footer>