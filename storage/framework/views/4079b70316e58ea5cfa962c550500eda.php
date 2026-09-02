<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo e($title ?? 'SI JARIK Kuesioner'); ?></title>
        <link rel="icon" type="image/png" href="<?php echo e(asset('logos/kota-blitar.png')); ?>">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900|merriweather:400,400i,700,700i,900&display=swap" rel="stylesheet" />
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
                <style>
            html {
                scroll-behavior: smooth;
            }
            body {
                background-color: #FDFCF8;
                background-image: 
                    linear-gradient(to right, rgba(0,0,0,0.03) 1px, transparent 1px), 
                    linear-gradient(to bottom, rgba(0,0,0,0.03) 1px, transparent 1px);
                background-size: 32px 32px;
                background-position: center top;
                font-family: 'Inter', sans-serif;
                color: #1C1917;
                margin: 0 !important;
                padding: 0 !important;
            }
            h1, h2, h3, h4, h5, h6, .font-serif {
                font-family: 'Merriweather', serif;
            }
            .form-radio:checked { background-color: #1E715B; border-color: #1E715B; }
            .form-checkbox:checked { background-color: #1E715B; border-color: #1E715B; }

            /* Smooth Step Transitions */
            [x-cloak] { display: none !important; }
            
            .input-smooth {
                transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.15s ease;
            }
            .input-smooth:focus {
                transform: scale(1.005);
            }
        </style>
        <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    </head>
    <body class="antialiased min-h-screen flex flex-col selection:bg-[#1E715B] selection:text-white m-0 p-0">
        <?php echo e($slot); ?>

        <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script>
            document.addEventListener('livewire:initialized', () => {
                Livewire.on('show-error', (event) => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Data Belum Lengkap',
                        text: event[0].message,
                        confirmButtonColor: '#1E715B'
                    });
                });

                // Smooth scroll to top when moving to next/prev step
                Livewire.hook('commit', ({ succeed }) => {
                    succeed(() => {
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    });
                });
            });
        </script>
    </body>
</html>
<?php /**PATH D:\KodingProject\Project-Sijarik-Kab-Blitar\resources\views/components/layouts/app.blade.php ENDPATH**/ ?>