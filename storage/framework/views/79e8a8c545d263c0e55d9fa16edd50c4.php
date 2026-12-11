<?php if(auth()->user()->role === 'restaurant'): ?>
    

    <?php $__env->startSection('content'); ?>
    <div class="space-y-6">

        
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
            <p class="text-gray-500 text-sm mt-1">Selamat datang kembali, <?php echo e(auth()->user()->name); ?>!</p>
        </div>

        
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl shadow-sm p-5">
                <p class="text-xs text-gray-500 mb-1">Total Pendapatan</p>
                <p class="text-xl font-bold text-gray-800">Rp<?php echo e(number_format($totalRevenue, 0, ',', '.')); ?></p>
                <p class="text-xs text-green-500 mt-1 flex items-center gap-1">
                    <i class="fa-solid fa-arrow-trend-up"></i> Dari pesanan selesai
                </p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-5">
                <p class="text-xs text-gray-500 mb-1">Total Pesanan</p>
                <p class="text-xl font-bold text-gray-800"><?php echo e($totalOrders); ?></p>
                <p class="text-xs text-green-500 mt-1 flex items-center gap-1">
                    <i class="fa-solid fa-arrow-trend-up"></i> Semua waktu
                </p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-5">
                <p class="text-xs text-gray-500 mb-1">Menu Aktif</p>
                <p class="text-xl font-bold text-gray-800"><?php echo e($totalFoods); ?></p>
                <p class="text-xs text-orange-500 mt-1 flex items-center gap-1">
                    <i class="fa-solid fa-utensils"></i> Sedang aktif
                </p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-5">
                <p class="text-xs text-gray-500 mb-1">Makanan Terselamatkan</p>
                <p class="text-xl font-bold text-gray-800"><?php echo e($totalOrders * 1); ?> porsi</p>
                <p class="text-xs text-green-500 mt-1 flex items-center gap-1">
                    <i class="fa-solid fa-leaf"></i> Food waste reduced
                </p>
            </div>
        </div>

        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

            
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-800">Grafik Penjualan</h3>
                    <span class="text-xs text-gray-400">7 Hari Terakhir</span>
                </div>
                <canvas id="salesChart" height="120"></canvas>
            </div>

            
            <div class="bg-white rounded-xl shadow-sm p-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-800">Penjualan Terbaru</h3>
                    <a href="<?php echo e(route('orders.index')); ?>" class="text-orange-500 text-xs hover:underline">Lihat semua</a>
                </div>
                <div class="space-y-3">
                    <?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-800 truncate"><?php echo e($order->food->nama ?? '-'); ?></p>
                            <p class="text-xs text-gray-400"><?php echo e($order->user->name ?? '-'); ?> · <?php echo e($order->created_at->format('d M')); ?></p>
                        </div>
                        <div class="ml-3 text-right">
                            <p class="text-sm font-semibold text-gray-800">Rp<?php echo e(number_format($order->total, 0, ',', '.')); ?></p>
                            <?php
                                $badge = match($order->status) {
                                    'completed' => 'bg-green-100 text-green-700',
                                    'cancelled' => 'bg-red-100 text-red-700',
                                    'ready'     => 'bg-purple-100 text-purple-700',
                                    'paid'      => 'bg-blue-100 text-blue-700',
                                    default     => 'bg-yellow-100 text-yellow-700',
                                };
                                $label = match($order->status) {
                                    'completed' => 'Selesai',
                                    'cancelled' => 'Batal',
                                    'ready'     => 'Siap',
                                    'paid'      => 'Dibayar',
                                    default     => 'Pending',
                                };
                            ?>
                            <span class="text-xs px-2 py-0.5 rounded-full font-medium <?php echo e($badge); ?>"><?php echo e($label); ?></span>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-6 text-gray-400 text-sm">
                        <i class="fa-solid fa-inbox text-2xl mb-2 block"></i>
                        Belum ada pesanan
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($chartLabels); ?>,
                datasets: [{
                    label: 'Pendapatan',
                    data: <?php echo json_encode($chartData); ?>,
                    borderColor: '#F97316',
                    backgroundColor: 'rgba(249, 115, 22, 0.08)',
                    borderWidth: 2.5,
                    pointBackgroundColor: '#F97316',
                    pointRadius: 4,
                    tension: 0.4,
                    fill: true,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => 'Rp' + ctx.raw.toLocaleString('id-ID')
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.04)' },
                        ticks: {
                            callback: (v) => 'Rp' + (v/1000) + 'k',
                            font: { size: 10 }
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 10 } }
                    }
                }
            }
        });
    });
    </script>
    <?php $__env->stopSection(); ?>

<?php else: ?>
    
    <?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
         <?php $__env->slot('header', null, []); ?> 
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <?php echo e(__('Dashboard')); ?>

            </h2>
         <?php $__env->endSlot(); ?>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">Makanan Tersedia</h3>

                    <div class="mt-4">
                        <?php $__empty_1 = true; $__currentLoopData = $foods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $food): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="border-b py-2">
                                <?php echo e($food->nama); ?> — Rp<?php echo e(number_format($food->harga)); ?>

                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p>Belum ada makanan tersedia saat ini.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php endif; ?>
<?php echo $__env->make('layouts.restaurant', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\steff\Downloads\time-food-midtrans-sandbox\time-food-main\resources\views/dashboard.blade.php ENDPATH**/ ?>