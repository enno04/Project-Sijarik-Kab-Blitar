import re

with open("resources/views/admin/respondents/show.blade.php", "r", encoding="utf-8") as f:
    orig = f.read()

# 1. Extract Top Bar up to @endphp
top_bar_match = re.search(r'([\s\S]*?\$wishText = \$specialProt\[\'wishes\'\] \?\? \$aspiration->additional_notes \?\? null;\s*@endphp)', orig)
assert top_bar_match
header_part = top_bar_match.group(1)

# Ensure print style has force expand rules and cleans highlight marks
print_style_replacement = """        @media print {
            body {
                background-color: #ffffff !important;
                color: #111827 !important;
            }
            .print\\:hidden {
                display: none !important;
            }
            section {
                break-inside: avoid;
                box-shadow: none !important;
                border-color: #cbd5e1 !important;
                margin-bottom: 1.5rem !important;
            }
            /* Force expand all accordion sections when printing / saving PDF */
            [x-show] {
                display: block !important;
                height: auto !important;
                opacity: 1 !important;
                visibility: visible !important;
            }
            mark.search-highlight {
                background: transparent !important;
                color: inherit !important;
                box-shadow: none !important;
                font-weight: inherit !important;
            }
        }"""

header_part = re.sub(r'@media print \{[\s\S]*?\}', print_style_replacement, header_part, count=1)

# 2. Modern In-Page Search & Floating Quick Dock Component
dock_component = """
    {{-- ==================== MODERN IN-PAGE SEARCH & FLOATING DOCK ==================== --}}
    <div x-data="{
        activeSection: 'profil',
        searchQuery: '',
        matchCount: 0,
        currentMatchIndex: 0,
        matches: [],
        searchTimeout: null,
        sectionsOpen: {
            'profil': true,
            'bagian-1': true,
            'bagian-2': true,
            'bagian-3': true,
            'bagian-4': true,
            'bagian-5': true,
            'aspirasi': true
        },

        init() {
            const sections = ['profil', 'bagian-1', 'bagian-2', 'bagian-3', 'bagian-4', 'bagian-5', 'aspirasi'];
            const mainEl = document.querySelector('main');

            const updateActive = () => {
                const scrollPos = (mainEl ? mainEl.scrollTop : window.scrollY) + 180;
                for (let i = sections.length - 1; i >= 0; i--) {
                    const el = document.getElementById(sections[i]);
                    if (el) {
                        let itemTop = 0;
                        if (mainEl) {
                            const mainRect = mainEl.getBoundingClientRect();
                            const elRect = el.getBoundingClientRect();
                            itemTop = elRect.top - mainRect.top + mainEl.scrollTop;
                        } else {
                            itemTop = el.offsetTop;
                        }
                        if (itemTop <= scrollPos) {
                            this.activeSection = sections[i];
                            break;
                        }
                    }
                }
            };

            if (mainEl) {
                mainEl.addEventListener('scroll', updateActive, { passive: true });
            }
            window.addEventListener('scroll', updateActive, { passive: true });
            setTimeout(updateActive, 150);

            // Shortcut keyboard Ctrl+F dan '/'
            window.addEventListener('keydown', (e) => {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'f') {
                    e.preventDefault();
                    const inp = document.getElementById('inpage-search-input');
                    if (inp) {
                        inp.focus();
                        inp.select();
                    }
                } else if (e.key === '/' && document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'TEXTAREA') {
                    e.preventDefault();
                    const inp = document.getElementById('inpage-search-input');
                    if (inp) {
                        inp.focus();
                        inp.select();
                    }
                }
            });
        },

        toggleSection(id) {
            this.sectionsOpen[id] = !this.sectionsOpen[id];
        },

        expandAll() {
            Object.keys(this.sectionsOpen).forEach(k => this.sectionsOpen[k] = true);
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'info',
                    title: 'Semua bagian dibuka',
                    showConfirmButton: false,
                    timer: 1500
                });
            }
        },

        collapseAll() {
            Object.keys(this.sectionsOpen).forEach(k => this.sectionsOpen[k] = false);
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'info',
                    title: 'Semua bagian diciutkan',
                    showConfirmButton: false,
                    timer: 1500
                });
            }
        },

        scrollTo(id) {
            if (this.sectionsOpen[id] !== undefined) {
                this.sectionsOpen[id] = true;
            }
            this.$nextTick(() => {
                const el = document.getElementById(id);
                if (!el) return;
                const mainEl = document.querySelector('main');
                if (mainEl) {
                    const mainRect = mainEl.getBoundingClientRect();
                    const elRect = el.getBoundingClientRect();
                    const relativeTop = elRect.top - mainRect.top + mainEl.scrollTop - 140;
                    mainEl.scrollTo({ top: Math.max(0, relativeTop), behavior: 'smooth' });
                } else {
                    try {
                        el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    } catch(e) {
                        window.scrollTo({ top: el.offsetTop - 140, behavior: 'smooth' });
                    }
                }
                this.activeSection = id;
            });
        },

        scrollToTop() {
            const mainEl = document.querySelector('main');
            if (mainEl) {
                mainEl.scrollTo({ top: 0, behavior: 'smooth' });
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
            this.activeSection = 'profil';
        },

        handleSearchInput() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                this.performSearch();
            }, 250);
        },

        clearSearch() {
            this.searchQuery = '';
            this.removeHighlights();
            this.matchCount = 0;
            this.currentMatchIndex = 0;
            this.matches = [];
        },

        removeHighlights() {
            const container = document.getElementById('respondent-content-area');
            if (!container) return;
            const highlighted = container.querySelectorAll('.search-highlight');
            highlighted.forEach(mark => {
                const parent = mark.parentNode;
                if (parent) {
                    while (mark.firstChild) {
                        parent.insertBefore(mark.firstChild, mark);
                    }
                    parent.removeChild(mark);
                    parent.normalize();
                }
            });
            this.matches = [];
        },

        performSearch() {
            this.removeHighlights();
            const query = this.searchQuery.trim();
            if (query.length < 2) {
                this.matchCount = 0;
                this.currentMatchIndex = 0;
                return;
            }

            const container = document.getElementById('respondent-content-area');
            if (!container) return;

            const walker = document.createTreeWalker(
                container,
                NodeFilter.SHOW_TEXT,
                {
                    acceptNode: function(node) {
                        if (!node.textContent || !node.textContent.trim()) return NodeFilter.FILTER_REJECT;
                        const parent = node.parentElement;
                        if (!parent) return NodeFilter.FILTER_REJECT;
                        const tag = parent.tagName.toLowerCase();
                        if (['script', 'style', 'noscript', 'mark', 'svg', 'path', 'button'].includes(tag)) {
                            return NodeFilter.FILTER_REJECT;
                        }
                        if (parent.closest('.search-ignore') || parent.closest('button')) {
                            return NodeFilter.FILTER_REJECT;
                        }
                        return NodeFilter.FILTER_ACCEPT;
                    }
                }
            );

            const nodesToReplace = [];
            const lowerQuery = query.toLowerCase();

            while (walker.nextNode()) {
                const node = walker.currentNode;
                if (node.textContent.toLowerCase().includes(lowerQuery)) {
                    nodesToReplace.push(node);
                }
            }

            const newlyHighlighted = [];
            const regex = new RegExp(`(${query.replace(/[.*+?^${}()|[\\]\\\\]/g, '\\\\$&')})`, 'gi');

            nodesToReplace.forEach(node => {
                const parent = node.parentNode;
                if (!parent) return;

                const text = node.textContent;
                const fragment = document.createDocumentFragment();
                let lastIdx = 0;
                let match;

                while ((match = regex.exec(text)) !== null) {
                    if (match.index > lastIdx) {
                        fragment.appendChild(document.createTextNode(text.substring(lastIdx, match.index)));
                    }

                    const mark = document.createElement('mark');
                    mark.className = 'search-highlight bg-amber-200 text-amber-950 font-bold px-1 py-0.5 rounded shadow-2xs transition-all duration-150 inline-block';
                    mark.textContent = match[0];
                    fragment.appendChild(mark);
                    newlyHighlighted.push(mark);

                    // Otomatis buka bagian jika sedang tertutup!
                    const section = parent.closest('section');
                    if (section && section.id && this.sectionsOpen[section.id] !== undefined) {
                        this.sectionsOpen[section.id] = true;
                    }

                    lastIdx = regex.lastIndex;
                }

                if (lastIdx < text.length) {
                    fragment.appendChild(document.createTextNode(text.substring(lastIdx)));
                }

                parent.replaceChild(fragment, node);
            });

            this.matches = newlyHighlighted;
            this.matchCount = newlyHighlighted.length;

            if (this.matchCount > 0) {
                this.currentMatchIndex = 1;
                this.focusCurrentMatch();
            } else {
                this.currentMatchIndex = 0;
            }
        },

        focusCurrentMatch() {
            if (!this.matches.length || this.currentMatchIndex < 1) return;

            this.matches.forEach(m => {
                m.classList.remove('ring-3', 'ring-amber-500', 'bg-amber-400', 'scale-105');
                m.classList.add('bg-amber-200');
            });

            const activeEl = this.matches[this.currentMatchIndex - 1];
            if (activeEl) {
                activeEl.classList.remove('bg-amber-200');
                activeEl.classList.add('ring-3', 'ring-amber-500', 'bg-amber-400', 'scale-105');

                const section = activeEl.closest('section');
                if (section && section.id && this.sectionsOpen[section.id] !== undefined) {
                    this.sectionsOpen[section.id] = true;
                }

                activeEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        },

        nextMatch() {
            if (this.matchCount <= 0) return;
            this.currentMatchIndex = this.currentMatchIndex >= this.matchCount ? 1 : this.currentMatchIndex + 1;
            this.focusCurrentMatch();
        },

        prevMatch() {
            if (this.matchCount <= 0) return;
            this.currentMatchIndex = this.currentMatchIndex <= 1 ? this.matchCount : this.currentMatchIndex - 1;
            this.focusCurrentMatch();
        }
    }" class="sticky top-0 z-30 mb-6 pt-1 pb-2 bg-[#FDFCF8]/95 backdrop-blur-md print:hidden">
        <div class="bg-white/95 backdrop-blur-md border-2 border-[#1C1917] rounded-2xl p-2.5 sm:p-3 shadow-[0_8px_24px_rgba(0,0,0,0.08),3px_3px_0px_0px_#1C1917] space-y-2.5">
            {{-- BARIS 1: INPUT SEARCH STABILO + KONTROL BUKA / TUTUP SEMUA --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                {{-- Kotak Pencarian --}}
                <div class="relative flex-1 max-w-xl flex items-center gap-1.5">
                    <div class="relative w-full">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-4 h-4 text-[#1E715B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        </div>
                        <input id="inpage-search-input"
                               type="text" 
                               x-model="searchQuery" 
                               @input="handleSearchInput()" 
                               @keydown.enter.prevent="if ($event.shiftKey) { prevMatch() } else { nextMatch() }"
                               @keydown.escape="clearSearch()"
                               placeholder="Cari semua isi teks / jawaban di detail... (Ctrl+F / ketik '/')" 
                               class="w-full pl-9 pr-24 py-2 text-xs bg-[#FDFCF8] border border-[#EAE5D9] rounded-xl focus:outline-none focus:border-[#1E715B] focus:ring-2 focus:ring-[#1E715B]/15 text-gray-800 placeholder-gray-400 transition-all font-sans">
                        
                        {{-- Counter & Clear Button inside input --}}
                        <div class="absolute inset-y-0 right-0 pr-2 flex items-center gap-1.5">
                            <template x-if="searchQuery.trim().length >= 2">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-mono font-bold transition-all"
                                      :class="matchCount > 0 ? 'bg-amber-100 text-amber-900 border border-amber-300' : 'bg-gray-100 text-gray-500 border border-gray-200'"
                                      x-text="matchCount > 0 ? (currentMatchIndex + ' / ' + matchCount) : '0 hasil'"></span>
                            </template>
                            <button type="button" 
                                    x-show="searchQuery.trim().length > 0" 
                                    @click="clearSearch()" 
                                    class="p-1 text-gray-400 hover:text-gray-700 hover:bg-gray-100 rounded-md transition cursor-pointer" 
                                    title="Bersihkan Pencarian (Esc)">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            </button>
                        </div>
                    </div>

                    {{-- Tombol Navigasi Prev/Next Match --}}
                    <div class="flex items-center gap-1 shrink-0" x-show="matchCount > 0" x-transition>
                        <button type="button" 
                                @click="prevMatch()" 
                                title="Temuan Sebelumnya (Shift + Enter)" 
                                class="p-2 bg-[#FDFCF8] hover:bg-gray-100 text-gray-700 border border-[#EAE5D9] rounded-xl transition active:scale-95 cursor-pointer shadow-2xs">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="18 15 12 9 6 15"/></svg>
                        </button>
                        <button type="button" 
                                @click="nextMatch()" 
                                title="Temuan Selanjutnya (Enter)" 
                                class="p-2 bg-[#FDFCF8] hover:bg-gray-100 text-gray-700 border border-[#EAE5D9] rounded-xl transition active:scale-95 cursor-pointer shadow-2xs">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                        </button>
                    </div>
                </div>

                {{-- Kontrol Buka/Tutup Semua Accordion --}}
                <div class="flex items-center gap-1.5 shrink-0 self-end sm:self-auto">
                    <button type="button" 
                            @click="expandAll()" 
                            class="px-3 py-2 bg-[#FDFCF8] hover:bg-emerald-50 hover:text-[#1E715B] hover:border-emerald-300 text-gray-700 border border-[#EAE5D9] rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-2xs cursor-pointer active:scale-95">
                        <svg class="w-3.5 h-3.5 text-[#1E715B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="7 13 12 18 17 13"/><polyline points="7 6 12 11 17 6"/></svg>
                        <span>Buka Semua</span>
                    </button>
                    <button type="button" 
                            @click="collapseAll()" 
                            class="px-3 py-2 bg-[#FDFCF8] hover:bg-rose-50 hover:text-rose-700 hover:border-rose-300 text-gray-700 border border-[#EAE5D9] rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-2xs cursor-pointer active:scale-95">
                        <svg class="w-3.5 h-3.5 text-rose-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="17 11 12 6 7 11"/><polyline points="17 18 12 13 7 18"/></svg>
                        <span>Tutup Semua</span>
                    </button>
                </div>
            </div>

            {{-- BARIS 2: SEGMENTED QUICK JUMP TABS --}}
            <div class="flex items-center justify-between gap-2 pt-1 border-t border-gray-100">
                <div class="hidden xl:flex items-center gap-1.5 pl-2.5 pr-2 py-1 bg-[#1E715B]/10 border border-[#1E715B]/20 rounded-xl text-[11px] font-mono font-bold text-[#1E715B] shrink-0">
                    <svg class="w-3.5 h-3.5 text-[#1E715B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                    <span>LOMPAT KE:</span>
                </div>

                {{-- Segmented Scrollable Buttons --}}
                <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar py-0.5 px-0.5 flex-1 scroll-smooth">
                    {{-- 1. Profil --}}
                    <button type="button" @click="scrollTo('profil')" title="Klik untuk melompat ke Profil Responden"
                            :class="activeSection === 'profil' 
                                ? 'bg-[#1E715B] text-white shadow-xs font-bold border-[#1E715B]' 
                                : 'bg-transparent text-gray-700 hover:bg-gray-100 hover:text-gray-900 border-transparent'"
                            class="px-3 py-1.5 text-xs rounded-xl border transition-all flex items-center gap-1.5 shrink-0 cursor-pointer active:scale-95">
                        <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <span>Profil</span>
                    </button>

                    {{-- 2. Hak Sipil --}}
                    <button type="button" @click="scrollTo('bagian-1')" title="Klik untuk melompat ke Bagian I. Hak Sipil & Kebebasan"
                            :class="activeSection === 'bagian-1' 
                                ? 'bg-[#1E715B] text-white shadow-xs font-bold border-[#1E715B]' 
                                : 'bg-transparent text-gray-700 hover:bg-gray-100 hover:text-gray-900 border-transparent'"
                            class="px-3 py-1.5 text-xs rounded-xl border transition-all flex items-center gap-1.5 shrink-0 cursor-pointer active:scale-95">
                        <span class="w-4 h-4 rounded-md text-[10px] font-mono font-bold flex items-center justify-center shrink-0"
                              :class="activeSection === 'bagian-1' ? 'bg-white/25 text-white' : 'bg-gray-100 text-gray-700'">I</span>
                        <span>Hak Sipil</span>
                    </button>

                    {{-- 3. Keluarga --}}
                    <button type="button" @click="scrollTo('bagian-2')" title="Klik untuk melompat ke Bagian II. Lingkungan Keluarga"
                            :class="activeSection === 'bagian-2' 
                                ? 'bg-[#1E715B] text-white shadow-xs font-bold border-[#1E715B]' 
                                : 'bg-transparent text-gray-700 hover:bg-gray-100 hover:text-gray-900 border-transparent'"
                            class="px-3 py-1.5 text-xs rounded-xl border transition-all flex items-center gap-1.5 shrink-0 cursor-pointer active:scale-95">
                        <span class="w-4 h-4 rounded-md text-[10px] font-mono font-bold flex items-center justify-center shrink-0"
                              :class="activeSection === 'bagian-2' ? 'bg-white/25 text-white' : 'bg-gray-100 text-gray-700'">II</span>
                        <span>Keluarga</span>
                    </button>

                    {{-- 4. Kesehatan --}}
                    <button type="button" @click="scrollTo('bagian-3')" title="Klik untuk melompat ke Bagian III. Kesehatan Dasar"
                            :class="activeSection === 'bagian-3' 
                                ? 'bg-[#1E715B] text-white shadow-xs font-bold border-[#1E715B]' 
                                : 'bg-transparent text-gray-700 hover:bg-gray-100 hover:text-gray-900 border-transparent'"
                            class="px-3 py-1.5 text-xs rounded-xl border transition-all flex items-center gap-1.5 shrink-0 cursor-pointer active:scale-95">
                        <span class="w-4 h-4 rounded-md text-[10px] font-mono font-bold flex items-center justify-center shrink-0"
                              :class="activeSection === 'bagian-3' ? 'bg-white/25 text-white' : 'bg-gray-100 text-gray-700'">III</span>
                        <span>Kesehatan</span>
                    </button>

                    {{-- 5. Pendidikan --}}
                    <button type="button" @click="scrollTo('bagian-4')" title="Klik untuk melompat ke Bagian IV. Pendidikan & Budaya"
                            :class="activeSection === 'bagian-4' 
                                ? 'bg-[#1E715B] text-white shadow-xs font-bold border-[#1E715B]' 
                                : 'bg-transparent text-gray-700 hover:bg-gray-100 hover:text-gray-900 border-transparent'"
                            class="px-3 py-1.5 text-xs rounded-xl border transition-all flex items-center gap-1.5 shrink-0 cursor-pointer active:scale-95">
                        <span class="w-4 h-4 rounded-md text-[10px] font-mono font-bold flex items-center justify-center shrink-0"
                              :class="activeSection === 'bagian-4' ? 'bg-white/25 text-white' : 'bg-gray-100 text-gray-700'">IV</span>
                        <span>Pendidikan</span>
                    </button>

                    {{-- 6. Perlindungan Khusus --}}
                    <button type="button" @click="scrollTo('bagian-5')" title="Klik untuk melompat ke Bagian V. Perlindungan Khusus"
                            :class="activeSection === 'bagian-5' 
                                ? 'bg-[#1E715B] text-white shadow-xs font-bold border-[#1E715B]' 
                                : 'bg-transparent text-gray-700 hover:bg-gray-100 hover:text-gray-900 border-transparent'"
                            class="px-3 py-1.5 text-xs rounded-xl border transition-all flex items-center gap-1.5 shrink-0 cursor-pointer active:scale-95">
                        <span class="w-4 h-4 rounded-md text-[10px] font-mono font-bold flex items-center justify-center shrink-0"
                              :class="activeSection === 'bagian-5' ? 'bg-white/25 text-white' : 'bg-gray-100 text-gray-700'">V</span>
                        <span>Perlindungan Khusus</span>
                    </button>

                    {{-- 7. Suara Anak (Aspirasi) --}}
                    @if(!empty($wishText))
                    <button type="button" @click="scrollTo('aspirasi')" title="Klik untuk melompat ke Suara & Harapan Anak"
                            :class="activeSection === 'aspirasi' 
                                ? 'bg-amber-500 text-amber-950 shadow-xs font-bold border-amber-600 ring-2 ring-amber-300' 
                                : 'bg-amber-50 text-amber-900 hover:bg-amber-100 border-amber-200'"
                            class="px-3 py-1.5 text-xs rounded-xl border transition-all flex items-center gap-1.5 shrink-0 cursor-pointer font-bold active:scale-95">
                        <svg class="w-3.5 h-3.5 text-amber-600 shrink-0" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <span>Suara Anak</span>
                    </button>
                    @endif
                </div>

                {{-- Button Back to Top --}}
                <button type="button" @click="scrollToTop()" title="Kembali ke Bagian Paling Atas"
                        class="flex items-center justify-center w-8 h-8 rounded-xl bg-[#FDFCF8] hover:bg-gray-100 text-gray-700 border border-[#EAE5D9] transition-all shrink-0 cursor-pointer active:scale-90 shadow-2xs">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m18 15-6-6-6 6"/></svg>
                </button>
            </div>
        </div>
    </div>
"""

# 3. Extract Profil
profil_match = re.search(r'(<section id="profil"[^>]*>)\s*(<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5 pb-6 border-b border-gray-100">[\s\S]*?</div>)\s*(\{\{-- Detail Riwayat Pendidikan --\}\}\s*<div class="mt-6">[\s\S]*?</div>)\s*</section>', orig)
assert profil_match, "Profil section regex failed"
profil_tag = profil_match.group(1)
profil_header = profil_match.group(2)
profil_details = profil_match.group(3)

# Insert toggle button into profil_header right before closing </div> of `flex flex-wrap items-center gap-2`
profil_btn = """                    <button type="button" @click="toggleSection('profil')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-[#FDFCF8] hover:bg-gray-100 text-gray-700 border border-[#EAE5D9] transition cursor-pointer shadow-2xs active:scale-95">
                        <span x-text="sectionsOpen['profil'] ? 'Sembunyikan Riwayat' : 'Buka Riwayat'"></span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="sectionsOpen['profil'] ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                </div>"""
# Replace the last `</div>` of the badges area
profil_header_new = re.sub(r'(<div class="flex flex-wrap items-center gap-2">[\s\S]*?)(</div>\s*</div>)', rf'\1{profil_btn}\n            </div>', profil_header)

profil_section_new = f"""        {profil_tag}
            {profil_header_new}

            <div x-show="sectionsOpen['profil']" x-collapse>
                {profil_details}
            </div>
        </section>"""

# 4. Extract and enhance Bagian 1 s/d 5
sections_data = [
    ("bagian-1", "I", "Bagian I. Hak Sipil dan Kebebasan", "Klaster I Konvensi Hak Anak: Identitas, Kebebasan Berserikat, dan Akses Informasi", "Klaster I"),
    ("bagian-2", "II", "Bagian II. Lingkungan Keluarga dan Pengasuhan Alternatif", "Klaster II Konvensi Hak Anak: Pola Asuh, Pengasuhan Keluarga, &amp; Pencegahan Perkawinan Anak", "Klaster II"),
    ("bagian-3", "III", "Bagian III. Kesehatan Dasar dan Kesejahteraan", "Klaster III Konvensi Hak Anak: Akses Layanan Medis, Kebiasaan Sehat, &amp; Dukungan Keluarga", "Klaster III"),
    ("bagian-4", "IV", "Bagian IV. Pendidikan, Pemanfaatan Waktu Luang &amp; Kegiatan Budaya", "Klaster IV Konvensi Hak Anak: Lingkungan Sekolah, Literasi Digital, Game Online, &amp; Seni Budaya", "Klaster IV"),
    ("bagian-5", "V", "Bagian V. Perlindungan Khusus", "Klaster V Konvensi Hak Anak: Rasa Aman, Cyber Safety, Pencegahan Kekerasan, &amp; Penanganan Korban", "Klaster V"),
]

enhanced_sections = []

for sec_id, rom, title, subtitle, klaster in sections_data:
    pattern = rf'<section id="{sec_id}"[^>]*>\s*<div class="bg-\[#FDFCF8\][^>]*>[\s\S]*?</div>\s*(<div class="p-5 sm:p-7 space-y-7 text-xs">[\s\S]*?</div>)\s*</section>'
    m = re.search(pattern, orig)
    assert m, f"Failed matching {sec_id}"
    body = m.group(1)

    # Harmonize sub-section numbers to SI JARIK green tint
    body = re.sub(r'bg-(?:amber|sky|emerald|indigo|rose)-100(?:/80)?\s+text-(?:amber|sky|emerald|indigo|rose)-900', 'bg-[#1E715B]/10 text-[#1E715B]', body)

    sec_html = f"""        {{-- ==================== {title.upper()} ==================== --}}
        <section id="{sec_id}" class="scroll-mt-28 bg-white border border-[#EAE5D9] rounded-2xl shadow-sm overflow-hidden transition-all">
            <div @click="toggleSection('{sec_id}')" 
                 class="w-full text-left bg-[#FDFCF8] hover:bg-[#F6F4EE] p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition-colors cursor-pointer select-none"
                 :class="sectionsOpen['{sec_id}'] ? 'border-b border-[#EAE5D9]' : ''">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 bg-[#1E715B]/10 text-[#1E715B] font-mono font-bold text-sm rounded-xl flex items-center justify-center border border-[#1E715B]/25 shadow-2xs shrink-0">{rom}</span>
                    <div>
                        <h3 class="font-serif font-bold text-base sm:text-lg text-[#1C1917]">{title}</h3>
                        <p class="text-xs text-gray-500 mt-0.5">{subtitle}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 self-start sm:self-auto shrink-0">
                    <span class="px-2.5 py-1 bg-[#F4F1EA] text-[#4A443D] text-xs font-mono font-bold rounded-lg border border-[#E2DDD2]">{klaster}</span>
                    <div class="flex items-center gap-1 text-xs font-bold text-[#1E715B] bg-[#1E715B]/5 px-2.5 py-1 rounded-lg border border-[#1E715B]/20">
                        <span x-text="sectionsOpen['{sec_id}'] ? 'Tutup' : 'Buka'"></span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="sectionsOpen['{sec_id}'] ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </div>
                </div>
            </div>

            <div x-show="sectionsOpen['{sec_id}']" x-collapse>
                {body}
            </div>
        </section>"""
    enhanced_sections.append(sec_html)

# 5. Extract and enhance Aspirasi section
aspirasi_match = re.search(r'@if\(!empty\(\$wishText\)\)\s*<section id="aspirasi"[\s\S]*?</section>\s*@endif', orig)
if aspirasi_match:
    aspirasi_section = """        {{-- ==================== SUARA / ASPIRASI ANAK KABUPATEN BLITAR ==================== --}}
        @if(!empty($wishText))
        <section id="aspirasi" class="scroll-mt-28 bg-white border border-amber-300 rounded-2xl shadow-sm overflow-hidden transition-all">
            <div @click="toggleSection('aspirasi')" 
                 class="w-full text-left bg-gradient-to-r from-amber-50 to-orange-50/30 hover:from-amber-100/60 hover:to-orange-100/40 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition-colors cursor-pointer select-none"
                 :class="sectionsOpen['aspirasi'] ? 'border-b border-amber-200' : ''">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 bg-amber-200 text-amber-900 font-bold text-base rounded-xl flex items-center justify-center border border-amber-300 shadow-2xs shrink-0">★</span>
                    <div>
                        <h4 class="font-serif font-bold text-base sm:text-lg text-amber-950">Suara &amp; Harapan Anak untuk Kabupaten Blitar</h4>
                        <p class="text-xs text-amber-800/80 mt-0.5">Aspirasi langsung anak untuk Musrenbang Anak &amp; Perencanaan Pembangunan Pemkab Blitar</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 self-start sm:self-auto shrink-0" @click.stop>
                    <button type="button" onclick="navigator.clipboard.writeText('{{ addslashes($wishText) }}'); if (typeof Swal !== 'undefined') { Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Teks aspirasi berhasil disalin', showConfirmButton: false, timer: 2000 }); }" class="px-3 py-1.5 bg-white border border-amber-300 rounded-xl text-xs font-bold text-amber-900 hover:bg-amber-100 transition flex items-center gap-1.5 shadow-2xs cursor-pointer active:scale-95">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                        <span>Salin Aspirasi</span>
                    </button>
                    <button type="button" @click="toggleSection('aspirasi')" class="flex items-center gap-1 text-xs font-bold text-amber-900 bg-amber-100/80 hover:bg-amber-200 px-2.5 py-1.5 rounded-xl border border-amber-300 transition cursor-pointer">
                        <span x-text="sectionsOpen['aspirasi'] ? 'Tutup' : 'Buka'"></span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="sectionsOpen['aspirasi'] ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                </div>
            </div>

            <div x-show="sectionsOpen['aspirasi']" x-collapse class="p-6 sm:p-7 bg-[#FDFCF8]">
                <div class="bg-white p-5 sm:p-6 rounded-xl border border-[#EAE5D9] shadow-2xs">
                    <p class="text-base sm:text-lg font-serif italic text-gray-900 leading-relaxed">
                        &ldquo;{{ $wishText }}&rdquo;
                    </p>
                    <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500 font-mono">
                        <span>Penulis: {{ $respondent->name }} ({{ $age ? $age . ' Th' : '-' }})</span>
                        <span>Kec. {{ $respondent->district->name ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </section>
        @endif"""
else:
    aspirasi_section = ""

# Combine entire document
all_sections_combined = "\n\n".join([profil_section_new] + enhanced_sections + ([aspirasi_section] if aspirasi_section else []))

full_content = f"""{header_part}

{dock_component}

    {{-- WRAPPER KONTEN UNTUK PENCARIAN TEKS & HIGHLIGHTER --}}
    <div id="respondent-content-area" class="space-y-8">
{all_sections_combined}
    </div>
</x-admin-layout>
"""

# Write to respondents/show.blade.php
with open("resources/views/admin/respondents/show.blade.php", "w", encoding="utf-8") as f:
    f.write(full_content)

# Write to aspirations/show.blade.php
with open("resources/views/admin/aspirations/show.blade.php", "w", encoding="utf-8") as f:
    f.write(full_content)

print(f"Unified show blade built successfully! File size: {len(full_content)} chars")
