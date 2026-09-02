<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Dashboard']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Dashboard']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>


        <div class="mb-8">
        <div class="flex items-center gap-3 mb-4">
            <h2 class="text-lg font-bold font-serif text-[#1C1917]">Aksi Cepat</h2>
            <div class="h-[1px] bg-[#EAE5D9] flex-1"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Action 1 -->
            <a href="<?php echo e(route('admin.respondents.index')); ?>" class="group bg-white border border-[#EAE5D9] rounded-xl p-5 shadow-sm hover:shadow-md hover:border-[#1E715B]/30 hover:-translate-y-0.5 transition-all flex flex-col justify-between">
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
            <a href="<?php echo e(route('admin.aspirations.index')); ?>" class="group bg-white border border-[#EAE5D9] rounded-xl p-5 shadow-sm hover:shadow-md hover:border-[#1E715B]/30 hover:-translate-y-0.5 transition-all flex flex-col justify-between">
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


    
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        
        <div class="bg-white border border-[#EAE5D9] shadow-sm rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-9 h-9 rounded-xl bg-[#F9F8F6] border border-[#EAE5D9] flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#1E715B" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-[#1C1917]"><?php echo e(number_format($total, 0, ',', '.')); ?></div>
            <div class="text-sm text-gray-500 mt-1">Total Partisipasi Anak</div>
            <div class="text-xs text-gray-400 mt-0.5">Telah mengisi kuesioner</div>
        </div>

        
        <div class="bg-white border border-[#EAE5D9] shadow-sm rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-9 h-9 rounded-xl bg-amber-50 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-[#1C1917]"><?php echo e($bersekolahPct); ?>%</div>
            <div class="text-sm text-gray-500 mt-1">Status Pendidikan</div>
            <div class="text-xs text-gray-400 mt-0.5"><?php echo e($putusPct); ?>% Putus · <?php echo e($belumPernahPct); ?>% Belum Pernah</div>
        </div>

        
        <div class="bg-white border border-[#EAE5D9] shadow-sm rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-9 h-9 rounded-xl bg-green-50 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-[#1C1917]">0%</div>
            <div class="text-sm text-gray-500 mt-1">Hak Identitas</div>
            <div class="text-xs text-gray-400 mt-0.5">Memiliki Akta / KIA</div>
        </div>

        
        <div class="bg-white border border-[#EAE5D9] shadow-sm rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-[#1C1917]">0%</div>
            <div class="text-sm text-gray-500 mt-1">Indeks Keamanan</div>
            <div class="text-xs text-gray-400 mt-0.5">Merasa Nyaman di Keluarga</div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-6">
        
        <div class="xl:col-span-2 bg-white border border-[#EAE5D9] shadow-sm rounded-xl p-5">
            <h3 class="text-sm font-bold font-serif text-[#1C1917] mb-4">Sebaran 6 Kecamatan Teratas</h3>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($districts->count() > 0): ?>
            <div class="space-y-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $districts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Kec. <?php echo e($d->name); ?></span>
                        <span class="font-bold font-serif text-[#1C1917]"><?php echo e($d->total); ?> anak</span>
                    </div>
                    <div class="h-2 bg-[#D4CFC6] rounded-full overflow-hidden">
                        <div class="h-full bg-[#1E715B] rounded-full" style="width: <?php echo e(round(($d->total / $maxDistrict) * 100)); ?>%"></div>
                    </div>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
            <?php else: ?>
            <div class="flex flex-col items-center justify-center py-10 text-gray-400">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="mb-3"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="3" y1="15" x2="21" y2="15"/><line x1="9" y1="9" x2="9" y2="21"/></svg>
                <p class="text-sm">Belum ada data kecamatan</p>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <div class="flex flex-col gap-4">
            
            <div class="bg-white border border-[#EAE5D9] shadow-sm rounded-xl p-5 flex-1">
                <h3 class="text-sm font-bold font-serif text-[#1C1917] mb-4">Rasio Jenis Kelamin</h3>
                <div class="flex items-center gap-4">
                    <div class="relative w-20 h-20 flex-shrink-0">
                        <svg viewBox="0 0 36 36" class="w-20 h-20 -rotate-90">
                            <circle cx="18" cy="18" r="15.9" fill="none" stroke="#f3f4f6" stroke-width="4"/>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($femalePct > 0): ?>
                            <circle cx="18" cy="18" r="15.9" fill="none" stroke="#1E715B" stroke-width="4"
                                stroke-dasharray="<?php echo e($femalePct); ?> <?php echo e(100 - $femalePct); ?>"
                                stroke-dashoffset="0"/>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($malePct > 0): ?>
                            <circle cx="18" cy="18" r="15.9" fill="none" stroke="#e5e7eb" stroke-width="4"
                                stroke-dasharray="<?php echo e($malePct); ?> <?php echo e(100 - $malePct); ?>"
                                stroke-dashoffset="-<?php echo e($femalePct); ?>"/>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </svg>
                    </div>
                    <div class="space-y-2 text-sm">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-xl bg-[#1E715B] flex-shrink-0"></span>
                            <span class="text-gray-600">Perempuan</span>
                            <span class="font-bold text-[#1C1917] ml-auto"><?php echo e($femalePct); ?>%</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-xl bg-gray-200 flex-shrink-0"></span>
                            <span class="text-gray-600">Laki-laki</span>
                            <span class="font-bold text-[#1C1917] ml-auto"><?php echo e($malePct); ?>%</span>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="bg-white border border-[#EAE5D9] shadow-sm rounded-xl p-5 flex-1">
                <h3 class="text-sm font-bold font-serif text-[#1C1917] mb-4">Kelompok Umur</h3>
                <div class="space-y-3">
                    <div>
                        <div class="flex justify-between text-xs mb-1"><span class="text-gray-500">13–15 Thn</span><span class="font-bold font-serif text-[#1C1917]"><?php echo e($age13Pct); ?>%</span></div>
                        <div class="h-1.5 bg-[#D4CFC6] rounded-full"><div class="h-full bg-teal-500 rounded-full" style="width:<?php echo e($age13Pct); ?>%"></div></div>
                    </div>
                    <div>
                        <div class="flex justify-between text-xs mb-1"><span class="text-gray-500">10–12 Thn</span><span class="font-bold font-serif text-[#1C1917]"><?php echo e($age10Pct); ?>%</span></div>
                        <div class="h-1.5 bg-[#D4CFC6] rounded-full"><div class="h-full bg-orange-400 rounded-full" style="width:<?php echo e($age10Pct); ?>%"></div></div>
                    </div>
                    <div>
                        <div class="flex justify-between text-xs mb-1"><span class="text-gray-500">16–18 Thn</span><span class="font-bold font-serif text-[#1C1917]"><?php echo e($age16Pct); ?>%</span></div>
                        <div class="h-1.5 bg-[#D4CFC6] rounded-full"><div class="h-full bg-purple-400 rounded-full" style="width:<?php echo e($age16Pct); ?>%"></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-6">
        
        <div class="bg-white border border-[#EAE5D9] shadow-sm rounded-xl p-5">
            <h3 class="text-sm font-bold font-serif text-[#1C1917] mb-4">Faktor Putus Sekolah</h3>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dropoutReasons->count() > 0): ?>
            <div class="space-y-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $dropoutReasons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600 truncate pr-2"><?php echo e(Str::limit($r->reason_dropout, 30)); ?></span>
                        <span class="font-bold font-serif text-red-500 flex-shrink-0"><?php echo e($r->total); ?>x</span>
                    </div>
                    <div class="h-1.5 bg-[#D4CFC6] rounded-full"><div class="h-full bg-red-400 rounded-full" style="width:<?php echo e($dropoutReasons->max('total') > 0 ? round(($r->total / $dropoutReasons->max('total')) * 100) : 0); ?>%"></div></div>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
            <?php else: ?>
            <div class="flex flex-col items-center justify-center py-8 text-gray-400">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="mb-2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <p class="text-xs text-center">Belum ada data alasan putus sekolah</p>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <div class="bg-white border border-[#EAE5D9] shadow-sm rounded-xl p-5">
            <h3 class="text-sm font-bold font-serif text-[#1C1917] mb-4">Pemetaan Kekerasan Anak</h3>
            <div class="space-y-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full border-4 border-teal-200 flex items-center justify-center text-sm font-bold text-[#1C1917] flex-shrink-0">0%</div>
                    <div>
                        <div class="text-sm font-bold font-serif text-[#1C1917]">Kekerasan Psikis</div>
                        <div class="text-xs text-gray-400">Bullying, diejek, dijauhi</div>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full border-4 border-amber-200 flex items-center justify-center text-sm font-bold text-[#1C1917] flex-shrink-0">0%</div>
                    <div>
                        <div class="text-sm font-bold font-serif text-[#1C1917]">Kekerasan Fisik</div>
                        <div class="text-xs text-gray-400">Dipukul, ditendang, dicubit</div>
                    </div>
                </div>
            </div>
        </div>

        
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

    
    <div class="bg-white border border-[#EAE5D9] shadow-sm rounded-xl p-5">
        <h3 class="text-sm font-bold font-serif text-[#1C1917] mb-1">Panel Aspirasi Pembangunan</h3>
        <p class="text-xs text-gray-400 mb-4">Tarikan data kuesioner untuk Musrenbang Anak</p>
        <div class="flex flex-col items-center justify-center py-10 text-gray-400">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="mb-3"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            <p class="text-sm">Belum ada usulan fasilitas dari responden</p>
            <p class="text-xs mt-1">Data akan muncul setelah ada yang mengisi kuesioner</p>
        </div>
    </div>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $attributes = $__attributesOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $component = $__componentOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__componentOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php /**PATH D:\KodingProject\Project-Sijarik-Kab-Blitar\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>