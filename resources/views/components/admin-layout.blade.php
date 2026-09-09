<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, shrink-to-fit=no">
    <title>{{ $title ?? 'SI JARIK Admin' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
    <x-favicon />
    <!-- Alpine.js Plugins -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Space Grotesk', sans-serif; }
        .font-serif { font-family: 'DM Serif Display', serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        [x-cloak] { display: none !important; }
        .bg-pattern {
            background-image: radial-gradient(#1C1917 1px, transparent 1px);
            background-size: 24px 24px;
            opacity: 0.05;
        }
        @media screen and (max-width: 768px) {
            input, select, textarea {
                font-size: 16px !important;
            }
        }
        button, a, label, input, select, textarea {
            touch-action: manipulation;
        }
        /* Mobile Scroll & Touch Optimization */
        html, body {
            height: 100%;
            height: 100dvh;
        }
        canvas {
            touch-action: pan-y !important;
        }
        .overflow-x-auto {
            -webkit-overflow-scrolling: touch;
            overscroll-behavior-x: contain;
            touch-action: pan-y;
        }
        main {
            -webkit-overflow-scrolling: touch;
            overscroll-behavior-y: contain;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-[#FDFCF8] text-[#1C1917] min-h-screen min-h-[100dvh] overflow-hidden" x-data="{ sidebarOpen: false }">

<div class="flex h-screen h-[100dvh] max-h-[100dvh] w-full relative z-10 overflow-hidden">
    <!-- Polkadot Pattern Background for the main container -->
    <div class="absolute inset-0 bg-pattern z-0 pointer-events-none"></div>

    <!-- Sidebar Desktop & Mobile -->
    <aside class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-[#EAE5D9] flex flex-col transition-transform duration-300 lg:static lg:translate-x-0 -translate-x-full"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
        
        <!-- Top: Logo -->
        <div class="flex h-16 md:h-20 items-center justify-between px-6 border-b border-[#EAE5D9] bg-[#FDFCF8]">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <img src="{{ asset('logos/bappeda.png') }}" class="w-8 h-8 drop-shadow-sm">
                <div class="flex flex-col items-start justify-center">
                    <span class="text-xl font-bold font-serif leading-none">SI JARIK</span>
                    <span class="text-[11px] font-mono tracking-widest text-[#1E715B] font-bold mt-1">ADMIN PANEL</span>
                </div>
            </a>
            <button class="lg:hidden p-1 border border-[#EAE5D9] rounded-xl bg-white hover:bg-gray-100" @click="sidebarOpen = false">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-6 bg-white relative z-10">
            <div>
                <a href="{{ route('admin.dashboard') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-bold transition-all border-2 {{ request()->routeIs('admin.dashboard') ? 'bg-[#1E715B] text-white border-[#EAE5D9] shadow-sm' : 'border-transparent text-[#1C1917] hover:bg-[#FDFCF8] hover:border-[#EAE5D9] hover:shadow-sm' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    DASHBOARD
                </a>
            </div>

            <div>
                <div class="px-2 mb-3">
                    <span class="text-[10px] font-bold text-[#1C1917] uppercase tracking-widest bg-[#F9F8F6] px-2 py-1 border border-[#EAE5D9] rounded-xl shadow-sm">DATA KUESIONER</span>
                </div>
                <div class="space-y-2">
                    <a href="{{ route('admin.respondents.index') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-bold transition-all border-2 {{ request()->routeIs('admin.respondents.*') ? 'bg-[#1E715B] text-white border-[#EAE5D9] shadow-sm' : 'border-transparent text-[#1C1917] hover:bg-[#FDFCF8] hover:border-[#EAE5D9] hover:shadow-sm' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        Data Responden
                    </a>
                    <a href="{{ route('admin.aspirations.index') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-bold transition-all border-2 {{ request()->routeIs('admin.aspirations.*') ? 'bg-[#1E715B] text-white border-[#EAE5D9] shadow-sm' : 'border-transparent text-[#1C1917] hover:bg-[#FDFCF8] hover:border-[#EAE5D9] hover:shadow-sm' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                        Data Aspirasi
                    </a>
                </div>
            </div>

            @hasrole('Super Admin')
            <div>
                <div class="px-2 mb-3">
                    <span class="text-[10px] font-bold text-[#1C1917] uppercase tracking-widest bg-[#F9F8F6] px-2 py-1 border border-[#EAE5D9] rounded-xl shadow-sm">DATA WILAYAH</span>
                </div>
                <div class="space-y-2">
                      <a href="{{ route('admin.wilayah.index') }}"
                        class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-bold transition-all border-2 {{ request()->routeIs('admin.wilayah.*') || request()->routeIs('admin.districts.*') || request()->routeIs('admin.villages.*') ? 'bg-[#1E715B] text-white border-[#EAE5D9] shadow-sm' : 'border-transparent text-[#1C1917] hover:bg-[#FDFCF8] hover:border-[#EAE5D9] hover:shadow-sm' }}">
                          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                          Data Wilayah
                      </a>
                  </div>
            </div>

            <div>
                <div class="px-2 mb-3">
                    <span class="text-[10px] font-bold text-[#1C1917] uppercase tracking-widest bg-[#F9F8F6] px-2 py-1 border border-[#EAE5D9] rounded-xl shadow-sm">SISTEM</span>
                </div>
                <div class="space-y-2">
                    <a href="{{ route('admin.users.index') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-bold transition-all border-2 {{ request()->routeIs('admin.users.*') ? 'bg-[#1E715B] text-white border-[#EAE5D9] shadow-sm' : 'border-transparent text-[#1C1917] hover:bg-[#FDFCF8] hover:border-[#EAE5D9] hover:shadow-sm' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="8" r="4"/><path d="M4 20v-1a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4v1"/></svg>
                        Pengguna
                    </a>
                    <a href="{{ route('admin.settings.index') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-bold transition-all border-2 {{ request()->routeIs('admin.settings.*') ? 'bg-[#1E715B] text-white border-[#EAE5D9] shadow-sm' : 'border-transparent text-[#1C1917] hover:bg-[#FDFCF8] hover:border-[#EAE5D9] hover:shadow-sm' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                        Pengaturan Web
                    </a>
                </div>
            </div>
            @endhasrole

                </nav>

        <!-- Bottom: Help & Public Link -->
        <div class="border-t border-[#EAE5D9] p-4 bg-white relative z-10 flex flex-col gap-3">
            <a href="{{ url('/') }}" target="_blank"
               class="flex items-center justify-center gap-2 w-full px-4 py-2.5 bg-[#1E715B] text-white text-sm font-bold rounded-xl shadow-sm border border-transparent hover:-translate-y-0.5 hover:shadow-md transition-all">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                Lihat Halaman Publik
            </a>
            <div class="text-center px-2">
                <p class="text-[10px] text-gray-400 font-medium leading-relaxed">
                    Butuh bantuan teknis? <br>
                    <a href="mailto:admin@sijarik.blitar.go.id" class="text-[#1E715B] font-bold hover:underline">Hubungi Pengurus Sistem</a>
                </p>
            </div>
        </div>
    </aside>

    <!-- Overlay mobile -->
    <div class="fixed inset-0 z-40 bg-black/60 lg:hidden" x-show="sidebarOpen" @click="sidebarOpen = false" x-transition></div>

    <!-- Main Content -->
    <div class="flex flex-1 flex-col overflow-hidden relative z-10 min-w-0 h-full">
        <!-- Topbar -->
        <header class="flex h-16 md:h-20 items-center justify-between border-b border-[#EAE5D9] bg-[#FDFCF8] px-4 sm:px-6 lg:px-10 shrink-0">
            <div class="flex items-center gap-4">
                <button class="lg:hidden p-2 border border-[#EAE5D9] rounded-xl bg-white shadow-sm" @click="sidebarOpen = true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
                <h1 class="text-xl md:text-2xl font-bold font-serif text-[#1C1917] truncate">{{ $title ?? 'Dashboard' }}</h1>
            </div>
            <div class="flex items-center gap-4">
                
                <div class="relative" x-data="{ userMenuOpen: false }">
                    <button @click="userMenuOpen = !userMenuOpen" @click.away="userMenuOpen = false" class="flex items-center gap-3 px-2 py-1.5 rounded-full hover:bg-gray-100 transition-colors focus:outline-none">
                        <div class="text-right hidden sm:block">
                            <div class="text-sm font-bold text-gray-900 leading-none">{{ auth()->user()?->roles?->first()?->name ?? auth()->user()?->name ?? 'Administrator' }}</div>
                        </div>
                        <div class="w-9 h-9 rounded-full shadow-sm border border-[#EAE5D9] bg-white flex items-center justify-center text-[#1E715B]">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        </div>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-gray-400 transition-transform" :class="userMenuOpen ? 'rotate-180' : ''"><path d="m6 9 6 6 6-6"/></svg>
                    </button>

                    <!-- Dropdown -->
                    <div x-show="userMenuOpen" x-transition.opacity.duration.200ms x-cloak class="absolute right-0 mt-3 w-48 bg-white border border-[#EAE5D9] rounded-xl shadow-md py-1 z-50">
                        <div class="px-4 py-3 border-b border-gray-100 mb-1 bg-gray-50/50">
                            <div class="text-xs text-gray-500 mb-0.5">Masuk sebagai:</div>
                            <div class="text-sm font-bold text-[#1E715B] truncate">{{ auth()->user()->name ?? 'Admin' }}</div>
                        </div>
                                                  <a href="{{ route('admin.password') }}" class="w-full text-left px-4 py-2.5 text-sm text-gray-700 font-bold hover:bg-gray-100 flex items-center gap-3 transition-colors border-b border-gray-100">
                              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                              Ganti Password
                          </a>
                          <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2.5 text-sm text-red-600 font-bold hover:bg-red-50 flex items-center gap-3 transition-colors">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-10 pb-36 sm:pb-32 lg:pb-12 relative overscroll-contain" style="-webkit-overflow-scrolling: touch;">
            <div class="max-w-7xl mx-auto w-full">
                {{ $slot }}
                <!-- Safe Bottom Spacer for Mobile Browser Navigation Bars -->
                <div class="h-16 lg:hidden" aria-hidden="true"></div>
            </div>
        </main>
    </div>
</div>

        
        <!-- Global Notifications -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{!! session('success') !!}',
                    confirmButtonColor: '#1E715B',
                    timer: 3000,
                    timerProgressBar: true
                });
                @endif

                @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: '{!! session('error') !!}',
                    confirmButtonColor: '#1C1917'
                });
                @endif
                
                @if(isset($errors) && $errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Data Tidak Valid',
                    html: '<div class="text-sm text-red-600 text-left"><ul>@foreach($errors->all() as $error)<li>&bull; {{ $error }}</li>@endforeach</ul></div>',
                    confirmButtonColor: '#1C1917'
                });
                @endif
            });
        </script>
        
        <!-- Global Delete Confirmation (SweetAlert2) -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                document.addEventListener('submit', function(e) {
                    const form = e.target.closest('form.delete-form, form[data-confirm]');
                    if (form && !form.dataset.confirmed) {
                        e.preventDefault();
                        const message = form.getAttribute('data-confirm') || 'Apakah Anda yakin ingin menghapus data ini?';
                        const title = form.getAttribute('data-title') || 'Konfirmasi Hapus Data';
                        Swal.fire({
                            title: title,
                            html: `<div class="text-sm text-gray-600 mt-2 leading-relaxed">${message}</div>`,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#DC2626',
                            cancelButtonColor: '#4B5563',
                            confirmButtonText: 'Ya, Hapus Data!',
                            cancelButtonText: 'Batal',
                            reverseButtons: true,
                            focusCancel: true,
                            customClass: {
                                popup: 'rounded-2xl shadow-xl border border-gray-100',
                                confirmButton: 'rounded-xl px-4 py-2 text-sm font-bold shadow-sm',
                                cancelButton: 'rounded-xl px-4 py-2 text-sm font-bold shadow-sm'
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                form.dataset.confirmed = 'true';
                                Swal.fire({
                                    title: 'Menghapus data...',
                                    text: 'Mohon tunggu sebentar.',
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    }
                                });
                                form.submit();
                            }
                        });
                    }
                });
            });
        </script>
</body>
</html>
