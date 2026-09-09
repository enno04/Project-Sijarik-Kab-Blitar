@if ($paginator->total() > 0)
    <nav role="navigation" aria-label="Navigasi Paginasi Modern" class="flex flex-col lg:flex-row items-center justify-between gap-3.5 bg-white px-4 py-3.5 sm:px-5 sm:py-3.5 rounded-2xl border border-gray-200/90 shadow-2xs">
        {{-- Sisi Kiri: Ringkasan Data & Pilihan Data Per Halaman --}}
        <div class="flex flex-wrap items-center gap-3 text-xs text-gray-600 w-full lg:w-auto justify-between lg:justify-start">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center justify-center w-7 h-7 rounded-xl bg-emerald-50 text-[#1E715B] border border-emerald-200/60 shadow-2xs shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </span>
                <span class="font-medium text-gray-600">
                    Menampilkan 
                    <strong class="font-bold text-gray-900 font-mono">{{ $paginator->firstItem() ?? 0 }}</strong>
                    sampai 
                    <strong class="font-bold text-gray-900 font-mono">{{ $paginator->lastItem() ?? 0 }}</strong>
                    dari total 
                    <strong class="font-bold text-[#1E715B] font-mono">{{ $paginator->total() }}</strong> 
                    data
                </span>
            </div>

            <div class="flex items-center gap-1.5 pl-3 border-l border-gray-200">
                <label for="pagination-per-page-{{ $paginator->currentPage() }}" class="text-[11px] font-semibold text-gray-500">Data Per Halaman:</label>
                <select id="pagination-per-page-{{ $paginator->currentPage() }}" 
                        onchange="var u = new URL(window.location.href); u.searchParams.set('per_page', this.value); u.searchParams.set('page', '1'); window.location.href = u.toString();" 
                        class="rounded-xl border border-gray-200 bg-gray-50 hover:bg-gray-100/80 px-2.5 py-1 text-xs font-bold font-mono text-gray-700 cursor-pointer shadow-2xs focus:outline-none focus:ring-2 focus:ring-[#1E715B]/30 focus:border-[#1E715B] transition">
                    @foreach([10, 20, 50, 100] as $size)
                        <option value="{{ $size }}" {{ $paginator->perPage() == $size ? 'selected' : '' }}>
                            {{ $size }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Sisi Kanan: Kontrol Navigasi Halaman & Lompat Cepat --}}
        @if ($paginator->lastPage() > 1)
            <div class="flex flex-col sm:flex-row items-center gap-2 w-full lg:w-auto justify-center lg:justify-end">
                {{-- Quick Page Jumper (Bila Halaman > 2 di layar desktop/tablet) --}}
                @if ($paginator->lastPage() > 2)
                    <div class="hidden sm:flex items-center gap-1.5 pr-2.5 mr-1 border-r border-gray-200 text-xs">
                        <span class="text-[11px] text-gray-500 font-medium">Lompat:</span>
                        <form onsubmit="event.preventDefault(); var p = parseInt(this.page.value, 10); if(p >= 1 && p <= {{ $paginator->lastPage() }}){ var u = new URL(window.location.href); u.searchParams.set('page', p); window.location.href = u.toString(); }" class="flex items-center gap-1">
                            <input type="number" name="page" min="1" max="{{ $paginator->lastPage() }}" placeholder="{{ $paginator->currentPage() }}" 
                                   class="w-12 px-2 py-1 text-xs text-center font-mono font-bold bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#1E715B]/30 focus:border-[#1E715B] shadow-2xs" />
                            <button type="submit" title="Lompat ke halaman" class="p-1 text-gray-500 hover:text-white hover:bg-[#1E715B] rounded-lg border border-gray-200 hover:border-[#1E715B] transition shadow-2xs cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </form>
                    </div>
                @endif

                {{-- Tampilan Navigasi Khusus Mobile (Touch-Friendly) --}}
                <div class="flex items-center justify-between w-full sm:hidden gap-2 pt-1">
                    @if ($paginator->onFirstPage())
                        <span class="px-3.5 py-2 text-xs font-medium text-gray-400 bg-gray-50 border border-gray-200 rounded-xl cursor-not-allowed">
                            &laquo; Sebelumnya
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="px-3.5 py-2 text-xs font-semibold text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 active:bg-gray-100 transition shadow-2xs">
                            &laquo; Sebelumnya
                        </a>
                    @endif

                    <span class="text-xs font-mono font-bold text-gray-700 px-3 py-1.5 bg-gray-50 border border-gray-200 rounded-xl">
                        {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
                    </span>

                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="px-3.5 py-2 text-xs font-semibold text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 active:bg-gray-100 transition shadow-2xs">
                            Berikutnya &raquo;
                        </a>
                    @else
                        <span class="px-3.5 py-2 text-xs font-medium text-gray-400 bg-gray-50 border border-gray-200 rounded-xl cursor-not-allowed">
                            Berikutnya &raquo;
                        </span>
                    @endif
                </div>

                {{-- Segmented Navigation Pill (Desktop & Tablet) --}}
                <div class="hidden sm:inline-flex items-center p-1 gap-1 rounded-xl bg-gray-50 border border-gray-200/80 shadow-2xs">
                    {{-- First Page Link (<<) --}}
                    @if ($paginator->onFirstPage())
                        <span aria-disabled="true" title="Halaman Pertama" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-300 cursor-not-allowed">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/></svg>
                        </span>
                    @else
                        <a href="{{ $paginator->url(1) }}" title="Halaman Pertama" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-600 hover:text-[#1E715B] hover:bg-white hover:shadow-2xs active:scale-95 transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/></svg>
                        </a>
                    @endif

                    {{-- Previous Page Link (<) --}}
                    @if ($paginator->onFirstPage())
                        <span aria-disabled="true" title="Sebelumnya" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-300 cursor-not-allowed">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" title="Sebelumnya" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-600 hover:text-[#1E715B] hover:bg-white hover:shadow-2xs active:scale-95 transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        </a>
                    @endif

                    {{-- Page Numbers & Ellipsis --}}
                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <span class="w-8 h-8 flex items-center justify-center text-xs text-gray-400 font-mono select-none">
                                &hellip;
                            </span>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page" class="w-8 h-8 flex items-center justify-center rounded-lg bg-gradient-to-br from-[#1E715B] to-[#145344] text-white font-bold text-xs shadow-xs font-mono ring-2 ring-[#1E715B]/20">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-700 hover:text-[#1E715B] hover:bg-white hover:shadow-2xs font-semibold text-xs transition font-mono active:scale-95 cursor-pointer" aria-label="Halaman {{ $page }}">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link (>) --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" title="Berikutnya" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-600 hover:text-[#1E715B] hover:bg-white hover:shadow-2xs active:scale-95 transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    @else
                        <span aria-disabled="true" title="Berikutnya" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-300 cursor-not-allowed">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </span>
                    @endif

                    {{-- Last Page Link (>>) --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->url($paginator->lastPage()) }}" title="Halaman Terakhir" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-600 hover:text-[#1E715B] hover:bg-white hover:shadow-2xs active:scale-95 transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/></svg>
                        </a>
                    @else
                        <span aria-disabled="true" title="Halaman Terakhir" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-300 cursor-not-allowed">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/></svg>
                        </span>
                    @endif
                </div>
            </div>
        @else
            {{-- Bila Hanya 1 Halaman: Tampilkan Status Selesai / Lengkap --}}
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-gray-50 border border-gray-200 text-xs font-semibold text-gray-600 shadow-2xs font-mono">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Halaman 1 / 1 &bull; Semua data ditampilkan
                </span>
            </div>
        @endif
    </nav>
@endif
