<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin - SI JARIK</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/admin.css', 'resources/js/admin.js']); ?>
    <link rel="icon" type="image/png" href="<?php echo e(asset('logos/bappeda.png')); ?>">
    <style>
        body { font-family: 'Space Grotesk', sans-serif; }
        .font-serif { font-family: 'DM Serif Display', serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        .bg-pattern {
            background-image: radial-gradient(#1C1917 1px, transparent 1px);
            background-size: 24px 24px;
            opacity: 0.05;
        }
    </style>
</head>
<body class="min-h-screen bg-[#F2ECE4] flex flex-col items-center justify-start relative overflow-x-hidden text-[#1C1917] pt-12 md:pt-16 pb-12">

    <!-- Polkadot Pattern Background -->
    <div class="absolute inset-0 bg-pattern z-0"></div>

    <!-- Decorative elements -->
    <div class="absolute top-1/4 left-[10%] w-16 h-16 border-4 border-[#1E715B] rounded-full opacity-30 animate-pulse"></div>
    <div class="absolute bottom-1/4 left-[15%] w-12 h-12 bg-[#9B5C5C] rounded-sm opacity-20 rotate-45"></div>
    <div class="absolute top-1/3 right-[15%] text-6xl font-black text-[#1C1917] opacity-10 rotate-12">+</div>
    <div class="absolute bottom-20 right-[10%] w-24 h-24 border-2 border-[#1C1917] rounded-full opacity-15"></div>
    <div class="absolute top-[10%] right-[30%] w-8 h-8 bg-[#1E715B] rounded-sm opacity-20 rotate-12"></div>
    <div class="absolute bottom-[10%] left-[40%] text-5xl font-serif italic text-[#1C1917] opacity-5 -rotate-6">SI JARIK</div>
    <div class="absolute top-[20%] left-[30%] w-0 h-0 border-l-[20px] border-l-transparent border-t-[30px] border-t-[#D4CFC6] border-r-[20px] border-r-transparent opacity-40 rotate-[30deg]"></div>

    <div class="w-full max-w-sm px-6 relative z-10">
        
        <!-- Logo & Title -->
        <div class="text-center mb-6">
            <img src="<?php echo e(asset('logos/bappeda.png')); ?>" alt="Bappeda" class="h-20 mx-auto mb-3 drop-shadow-sm">
            <h1 class="text-3xl font-bold font-serif leading-tight">SI JARIK</h1>
        </div>

        <!-- Card -->
        <div class="bg-white border-2 border-[#1C1917] shadow-[6px_6px_0px_0px_#1C1917] rounded-sm p-8 relative">
            <!-- Cute decorative pin -->
            <div class="absolute -top-3 -right-3 w-6 h-6 bg-[#9B5C5C] border-2 border-[#1C1917] rounded-full shadow-[2px_2px_0px_0px_#1C1917]"></div>

            <form method="POST" action="<?php echo e(route('admin.login.post')); ?>">
                <?php echo csrf_field(); ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                <div class="bg-[#FCF5F5] border-2 border-[#9B5C5C] text-[#9B5C5C] text-xs font-bold rounded-sm px-4 py-3 mb-6 shadow-[3px_3px_0px_0px_#9B5C5C]">
                    <?php echo e($errors->first()); ?>

                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="space-y-6">
                    <div>
                        <label for="username" class="block text-xs font-bold tracking-widest uppercase mb-2">Username</label>
                        <input
                            id="username"
                            name="username"
                            type="text"
                            autocomplete="email"
                            required
                            value="<?php echo e(old('username')); ?>"
                            class="w-full rounded-sm border-2 border-[#1C1917] bg-[#F9F8F6] px-4 py-3 text-sm text-[#1C1917] focus:bg-white focus:outline-none focus:ring-0 focus:shadow-[4px_4px_0px_0px_#1C1917] transition-all"
                            placeholder="Masukkan username"
                        >
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-bold tracking-widest uppercase mb-2">Kata Sandi</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="current-password"
                            required
                            class="w-full rounded-sm border-2 border-[#1C1917] bg-[#F9F8F6] px-4 py-3 text-sm text-[#1C1917] focus:bg-white focus:outline-none focus:ring-0 focus:shadow-[4px_4px_0px_0px_#1C1917] transition-all"
                            placeholder="••••••••"
                        >
                    </div>

                    <div class="flex items-center gap-3">
                        <input id="remember" name="remember" type="checkbox" class="w-4 h-4 rounded-sm border-2 border-[#1C1917] text-[#1E715B] focus:ring-0 focus:ring-offset-0">
                        <label for="remember" class="text-sm font-bold text-[#1C1917]">Ingat saya</label>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="mt-8 space-y-3">
                    <button
                        type="submit"
                        class="w-full rounded-sm border-2 border-[#1C1917] bg-[#1E715B] py-3 text-sm font-bold text-white shadow-[4px_4px_0px_0px_#1C1917] hover:shadow-[2px_2px_0px_0px_#1C1917] hover:translate-x-[2px] hover:translate-y-[2px] active:translate-x-[4px] active:translate-y-[4px] active:shadow-none transition-all duration-200"
                    >
                        MASUK &rarr;
                    </button>
                    
                    <a href="/" class="flex justify-center items-center gap-2 w-full rounded-sm border-2 border-[#1C1917] bg-[#F9F8F6] py-3 text-sm font-bold text-[#1C1917] shadow-[4px_4px_0px_0px_#1C1917] hover:bg-[#F2ECE4] hover:shadow-[2px_2px_0px_0px_#1C1917] hover:translate-x-[2px] hover:translate-y-[2px] active:translate-x-[4px] active:translate-y-[4px] active:shadow-none transition-all duration-200">
                        &larr; KEMBALI KE BERANDA
                    </a>
                </div>
            </form>
        </div>

        <p class="text-center text-[10px] font-mono text-gray-500 mt-8 tracking-wider relative z-10">
            SISTEM INFORMASI JARING ASPIRASI ANAK<br>BAPPEDA KABUPATEN BLITAR
        </p>
    </div>

</body>
</html>
<?php /**PATH D:\KodingProject\Project-Sijarik-Kab-Blitar\resources\views/admin/auth/login.blade.php ENDPATH**/ ?>