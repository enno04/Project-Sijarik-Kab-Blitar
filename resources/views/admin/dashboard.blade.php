<x-admin-layout title="Dashboard">

        <div class="mb-8">
        <div class="flex items-center gap-3 mb-4">
            <h2 class="text-lg font-bold font-serif text-[#1C1917]">Aksi Cepat</h2>
            <div class="h-[1px] bg-[#EAE5D9] flex-1"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Action 1 -->
            <a href="{{ route('admin.respondents.index') }}" class="group bg-white border border-[#EAE5D9] rounded-xl p-5 shadow-sm hover:shadow-md hover:border-[#1E715B]/30 hover:-translate-y-0.5 transition-all flex flex-col justify-between">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-10 h-10 rounded-full bg-[#1E715B]/10 flex items-center justify-center text-[#1E715B] group-hover:scale-110 transition-transform">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-gray-300 group-hover:text-[#1E715B] transition-colors"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-[#1C1917]">Data Responden</h3>
                    <p class="text-xs text-gray-500 mt-1">Lihat dan kelola seluruh data responden anak.</p>
                </div>
            </a>
            
            <!-- Action 2 -->
            <a href="{{ route('admin.aspirations.index') }}" class="group bg-white border border-[#EAE5D9] rounded-xl p-5 shadow-sm hover:shadow-md hover:border-[#1E715B]/30 hover:-translate-y-0.5 transition-all flex flex-col justify-between">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 group-hover:scale-110 transition-transform">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                    </div>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-gray-300 group-hover:text-blue-600 transition-colors"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-[#1C1917]">Data Aspirasi</h3>
                    <p class="text-xs text-gray-500 mt-1">Lihat kumpulan usulan dan aspirasi pembangunan.</p>
                </div>
            </a>
        </div>
    </div>


    {{-- 1. Ringkasan Eksekutif --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        {{-- Total Partisipasi --}}
        <div class="bg-white border border-[#EAE5D9] shadow-sm rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-9 h-9 rounded-xl bg-[#F9F8F6] border border-[#EAE5D9] flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#1E715B" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-[#1C1917]">{{ number_format($total, 0, ',', '.') }}</div>
            <div class="text-sm text-gray-500 mt-1">Total Partisipasi Anak</div>
            <div class="text-xs text-gray-400 mt-0.5">Telah mengisi kuesioner</div>
        </div>

        {{-- Status Pendidikan --}}
        <div class="bg-white border border-[#EAE5D9] shadow-sm rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-9 h-9 rounded-xl bg-amber-50 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-[#1C1917]">{{ $bersekolahPct }}%</div>
            <div class="text-sm text-gray-500 mt-1">Status Pendidikan</div>
            <div class="text-xs text-gray-400 mt-0.5">{{ $putusPct }}% Putus · {{ $belumPernahPct }}% Belum Pernah</div>
        </div>

        {{-- Hak Identitas --}}
        <div class="bg-white border border-[#EAE5D9] shadow-sm rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-9 h-9 rounded-xl bg-green-50 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-[#1C1917]">{{ $aktaPct }}%</div>
            <div class="text-sm text-gray-500 mt-1">Hak Identitas</div>
            <div class="text-xs text-gray-400 mt-0.5">Memiliki Akta Kelahiran</div>
        </div>

        {{-- Indeks Keamanan --}}
        <div class="bg-white border border-[#EAE5D9] shadow-sm rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-[#1C1917]">{{ $nyamanPct }}%</div>
            <div class="text-sm text-gray-500 mt-1">Kenyamanan Keluarga</div>
            <div class="text-xs text-gray-400 mt-0.5">Merasa Nyaman di Keluarga</div>
        </div>
    </div>

    {{-- 2. Demografi & Geografi --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-6">
        {{-- Sebaran Kecamatan — Bar Chart --}}
        <div class="xl:col-span-2 bg-white border border-[#EAE5D9] shadow-sm rounded-xl p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold font-serif text-[#1C1917]">Sebaran 6 Kecamatan Teratas</h3>
                <span class="text-[11px] font-mono text-gray-400 bg-gray-50 border border-gray-200 rounded-lg px-2 py-0.5">Top Kecamatan</span>
            </div>
            @if($districts->count() > 0)
            <div class="relative" style="height: 200px;">
                <canvas id="chartDistrict"></canvas>
            </div>
            @else
            <div class="flex flex-col items-center justify-center py-10 text-gray-400">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="mb-3"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="3" y1="15" x2="21" y2="15"/><line x1="9" y1="9" x2="9" y2="21"/></svg>
                <p class="text-sm">Belum ada data kecamatan</p>
            </div>
            @endif
        </div>

        {{-- Gender + Umur --}}
        <div class="flex flex-col gap-4">
            {{-- Rasio Kelamin --}}
            <div class="bg-white border border-[#EAE5D9] shadow-sm rounded-xl p-5 flex-1">
                <h3 class="text-sm font-bold font-serif text-[#1C1917] mb-4">Rasio Jenis Kelamin</h3>
                <div class="flex items-center gap-4">
                    <div class="relative w-20 h-20 flex-shrink-0">
                        <svg viewBox="0 0 36 36" class="w-20 h-20 -rotate-90">
                            <circle cx="18" cy="18" r="15.9" fill="none" stroke="#f3f4f6" stroke-width="4"/>
                            @if($femalePct > 0)
                            <circle cx="18" cy="18" r="15.9" fill="none" stroke="#1E715B" stroke-width="4"
                                stroke-dasharray="{{ $femalePct }} {{ 100 - $femalePct }}"
                                stroke-dashoffset="0"/>
                            @endif
                            @if($malePct > 0)
                            <circle cx="18" cy="18" r="15.9" fill="none" stroke="#e5e7eb" stroke-width="4"
                                stroke-dasharray="{{ $malePct }} {{ 100 - $malePct }}"
                                stroke-dashoffset="-{{ $femalePct }}"/>
                            @endif
                        </svg>
                    </div>
                    <div class="space-y-2 text-sm">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-xl bg-[#1E715B] flex-shrink-0"></span>
                            <span class="text-gray-600">Perempuan</span>
                            <span class="font-bold text-[#1C1917] ml-auto">{{ $femalePct }}%</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-xl bg-gray-200 flex-shrink-0"></span>
                            <span class="text-gray-600">Laki-laki</span>
                            <span class="font-bold text-[#1C1917] ml-auto">{{ $malePct }}%</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kelompok Umur --}}
            <div class="bg-white border border-[#EAE5D9] shadow-sm rounded-xl p-5 flex-1">
                <h3 class="text-sm font-bold font-serif text-[#1C1917] mb-4">Kelompok Umur</h3>
                <div class="space-y-3">
                    <div>
                        <div class="flex justify-between text-xs mb-1"><span class="text-gray-500">13–15 Thn</span><span class="font-bold font-serif text-[#1C1917]">{{ $age13Pct }}%</span></div>
                        <div class="h-1.5 bg-[#D4CFC6] rounded-full"><div class="h-full bg-teal-500 rounded-full" style="width:{{ $age13Pct }}%"></div></div>
                    </div>
                    <div>
                        <div class="flex justify-between text-xs mb-1"><span class="text-gray-500">10–12 Thn</span><span class="font-bold font-serif text-[#1C1917]">{{ $age10Pct }}%</span></div>
                        <div class="h-1.5 bg-[#D4CFC6] rounded-full"><div class="h-full bg-orange-400 rounded-full" style="width:{{ $age10Pct }}%"></div></div>
                    </div>
                    <div>
                        <div class="flex justify-between text-xs mb-1"><span class="text-gray-500">16–18 Thn</span><span class="font-bold font-serif text-[#1C1917]">{{ $age16Pct }}%</span></div>
                        <div class="h-1.5 bg-[#D4CFC6] rounded-full"><div class="h-full bg-purple-400 rounded-full" style="width:{{ $age16Pct }}%"></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2b. Tren Pendaftaran 12 Bulan — Line Chart --}}
    <div class="bg-white border border-[#EAE5D9] shadow-sm rounded-xl p-5 mb-6">
        <div class="flex items-center justify-between mb-1">
            <div>
                <h3 class="text-sm font-bold font-serif text-[#1C1917]">Tren Pendaftaran Responden</h3>
                <p class="text-xs text-gray-400 mt-0.5">Jumlah responden baru per bulan dalam 12 bulan terakhir</p>
            </div>
            <span class="text-[11px] font-mono text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-lg px-2 py-0.5">12 Bulan</span>
        </div>
        <div class="relative mt-3" style="height: 200px;">
            <canvas id="chartTrend"></canvas>
        </div>
    </div>

    {{-- 3. Isu Strategis --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-6">
        {{-- Faktor Putus Sekolah --}}
        <div class="bg-white border border-[#EAE5D9] shadow-sm rounded-xl p-5">
            <h3 class="text-sm font-bold font-serif text-[#1C1917] mb-4">Faktor Putus Sekolah</h3>
            @if($dropoutReasons->count() > 0)
            <div class="space-y-3">
                @foreach($dropoutReasons as $r)
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600 truncate pr-2">{{ Str::limit($r->reason_dropout, 30) }}</span>
                        <span class="font-bold font-serif text-red-500 flex-shrink-0">{{ $r->total }}x</span>
                    </div>
                    <div class="h-1.5 bg-[#D4CFC6] rounded-full"><div class="h-full bg-red-400 rounded-full" style="width:{{ $dropoutReasons->max('total') > 0 ? round(($r->total / $dropoutReasons->max('total')) * 100) : 0 }}%"></div></div>
                </div>
                @endforeach
            </div>
            @else
            <div class="flex flex-col items-center justify-center py-8 text-gray-400">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="mb-2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <p class="text-xs text-center">Belum ada data alasan putus sekolah</p>
            </div>
            @endif
        </div>

        {{-- Distribusi Status Pendidikan — Donut Chart --}}
        <div class="bg-white border border-[#EAE5D9] shadow-sm rounded-xl p-5">
            <h3 class="text-sm font-bold font-serif text-[#1C1917] mb-4">Distribusi Status Pendidikan</h3>
            <div class="flex flex-col items-center gap-3">
                <div class="relative" style="height:140px; width:140px;">
                    <canvas id="chartEdu"></canvas>
                </div>
                <div class="w-full space-y-1.5 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-[#1E715B]"></span>Bersekolah</span>
                        <span class="font-bold text-gray-800">{{ $bersekolah }} <span class="text-gray-400 font-normal">({{ $bersekolahPct }}%)</span></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-rose-400"></span>Putus Sekolah</span>
                        <span class="font-bold text-gray-800">{{ $putus }} <span class="text-gray-400 font-normal">({{ $putusPct }}%)</span></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-amber-400"></span>Belum Pernah</span>
                        <span class="font-bold text-gray-800">{{ $belumPernah }} <span class="text-gray-400 font-normal">({{ $belumPernahPct }}%)</span></span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Ancaman Digital --}}
        <div class="bg-white border border-[#EAE5D9] shadow-sm rounded-xl p-5">
            <h3 class="text-sm font-bold font-serif text-[#1C1917] mb-4">Ancaman Digital</h3>
            <div class="space-y-2">
                <div class="flex items-center justify-between bg-[#F9F8F6] border border-[#EAE5D9] rounded-xl px-4 py-3">
                    <span class="text-sm text-gray-600">Iklan Judi Online</span>
                    <span class="text-sm font-bold text-red-500">0%</span>
                </div>
                <div class="flex items-center justify-between bg-[#F9F8F6] border border-[#EAE5D9] rounded-xl px-4 py-3">
                    <span class="text-sm text-gray-600">Konten Negatif</span>
                    <span class="text-sm font-bold text-red-500">0%</span>
                </div>
                <div class="flex items-center justify-between bg-[#F9F8F6] border border-[#EAE5D9] rounded-xl px-4 py-3">
                    <span class="text-sm text-gray-600">Cyberbullying</span>
                    <span class="text-sm font-bold text-red-500">0%</span>
                </div>
            </div>
        </div>
    </div>

    {{-- 4. Aspirasi Pembangunan --}}
    <div class="bg-white border border-[#EAE5D9] shadow-sm rounded-xl p-5">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-sm font-bold font-serif text-[#1C1917] mb-0.5">Panel Aspirasi Pembangunan</h3>
                <p class="text-xs text-gray-400">Tarikan aspirasi & harapan terbaru anak untuk Musrenbang Anak</p>
            </div>
            <a href="{{ route('admin.aspirations.index') }}" class="text-xs font-semibold text-[#1E715B] hover:underline flex items-center gap-1">
                <span>Lihat Semua</span>
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
            </a>
        </div>

        @if(isset($recentAspirations) && $recentAspirations->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($recentAspirations as $item)
                    @php
                        $resp = $item->respondent;
                        $wishes = $item->special_protection['wishes'] ?? '';
                        $age = $resp?->age ?? (!empty($resp?->dob) ? \Carbon\Carbon::parse($resp->dob)->age : null);
                        $isFemaleResp = in_array($resp?->gender, ['Perempuan', 'P']);
                        $genderLabelResp = $isFemaleResp ? 'Perempuan' : (in_array($resp?->gender, ['Laki-laki', 'L']) ? 'Laki-laki' : ($resp?->gender ?? ''));
                    @endphp
                    <div class="p-4 rounded-xl bg-[#FDFCF8] border border-[#EAE5D9] flex flex-col justify-between hover:border-[#1E715B]/40 transition">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <span class="font-bold text-xs text-gray-800 truncate">{{ $resp?->name ?? 'Responden' }}</span>
                                <span class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $resp?->district?->name ?? 'Kab. Blitar' }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-600 italic line-clamp-3 mb-3">
                                "{{ $wishes }}"
                            </p>
                        </div>
                        <div class="flex items-center justify-between pt-2 border-t border-[#EAE5D9]/60 text-[11px] text-gray-400">
                            <span>{{ is_numeric($age) ? $age . ' thn &bull; ' : '' }}{{ $genderLabelResp }}</span>
                            <a href="{{ route('admin.aspirations.show', $item->id) }}" class="text-[#1E715B] font-bold hover:underline flex items-center gap-0.5">
                                Detail
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="flex flex-col items-center justify-center py-10 text-gray-400">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="mb-3"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                <p class="text-sm">Belum ada usulan fasilitas dari responden</p>
                <p class="text-xs mt-1">Data akan muncul setelah ada yang mengisi kuesioner</p>
            </div>
        @endif
    </div>

    {{-- Chart.js CDN + Inisialisasi --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Warna kustom
        const green   = '#1E715B';
        const greenLt = 'rgba(30,113,91,0.12)';
        const rose    = '#f87171';
        const amber   = '#fbbf24';
        const gray200 = '#e5e7eb';
        const textColor = '#6b7280';

        Chart.defaults.font.family = "'Inter', 'ui-sans-serif', system-ui, sans-serif";
        Chart.defaults.font.size   = 11;

        // ── Chart 1: Tren Pendaftaran (Line) ────────────────────────────
        const trendCtx = document.getElementById('chartTrend');
        if (trendCtx) {
            new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: {!! $chartTrendLabels !!},
                    datasets: [{
                        label: 'Responden Baru',
                        data: {!! $chartTrendData !!},
                        borderColor: green,
                        backgroundColor: greenLt,
                        borderWidth: 2.5,
                        pointBackgroundColor: green,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.4,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: ctx => ' ' + ctx.parsed.y + ' Responden'
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: textColor }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { color: textColor, precision: 0 },
                            grid: { color: '#f3f4f6' }
                        }
                    }
                }
            });
        }

        // ── Chart 2: Distribusi Status Pendidikan (Doughnut) ────────────
        const eduCtx = document.getElementById('chartEdu');
        if (eduCtx) {
            new Chart(eduCtx, {
                type: 'doughnut',
                data: {
                    labels: {!! $chartEduLabels !!},
                    datasets: [{
                        data: {!! $chartEduData !!},
                        backgroundColor: [green, rose, amber],
                        borderColor: '#ffffff',
                        borderWidth: 3,
                        hoverOffset: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: ctx => ' ' + ctx.label + ': ' + ctx.parsed + ' anak'
                            }
                        }
                    }
                }
            });
        }

        // ── Chart 3: Sebaran Kecamatan (Horizontal Bar) ─────────────────
        const distCtx = document.getElementById('chartDistrict');
        if (distCtx) {
            new Chart(distCtx, {
                type: 'bar',
                data: {
                    labels: {!! $chartDistrictLabels !!},
                    datasets: [{
                        label: 'Responden',
                        data: {!! $chartDistrictData !!},
                        backgroundColor: [
                            'rgba(30,113,91,0.85)',
                            'rgba(30,113,91,0.70)',
                            'rgba(30,113,91,0.58)',
                            'rgba(30,113,91,0.46)',
                            'rgba(30,113,91,0.36)',
                            'rgba(30,113,91,0.26)',
                        ],
                        borderRadius: 6,
                        borderSkipped: false,
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: ctx => ' ' + ctx.parsed.x + ' anak'
                            }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: { color: textColor, precision: 0 },
                            grid: { color: '#f3f4f6' }
                        },
                        y: {
                            grid: { display: false },
                            ticks: { color: textColor }
                        }
                    }
                }
            });
        }
    });
    </script>

</x-admin-layout>
