<?php $__env->startSection('content'); ?>
<div class="max-w-2xl mx-auto space-y-4">

    
    <div class="flex items-center gap-3">
        <a href="<?php echo e(route('orders.index')); ?>"
            class="w-9 h-9 rounded-lg bg-white shadow-sm flex items-center justify-center text-gray-400 hover:text-gray-600 transition-colors">
            <i class="fa-solid fa-arrow-left text-sm"></i>
        </a>
        <div>
            <h1 class="text-xl font-bold text-gray-800">Detail Pesanan</h1>
            <p class="text-gray-400 text-sm font-mono">#TFB<?php echo e(str_pad($order->id, 8, '0', STR_PAD_LEFT)); ?></p>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl px-4 py-3 text-sm flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i> <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-800 mb-5 text-sm">Status Pesanan</h3>
        <?php
            $steps = ['pending' => 'Menunggu', 'paid' => 'Diproses', 'ready' => 'Siap Diambil', 'completed' => 'Selesai'];
            $stepKeys = array_keys($steps);
            $currentIndex = array_search($order->status, $stepKeys);
        ?>
        <div class="flex items-center">
            <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $idx = array_search($key, $stepKeys); ?>
                <div class="flex-1 flex flex-col items-center">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold
                        <?php echo e($idx <= $currentIndex ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-400'); ?>">
                        <?php if($idx < $currentIndex): ?>
                            <i class="fa-solid fa-check text-xs"></i>
                        <?php else: ?>
                            <?php echo e($idx + 1); ?>

                        <?php endif; ?>
                    </div>
                    <span class="text-xs mt-1.5 text-center <?php echo e($idx <= $currentIndex ? 'text-orange-500 font-semibold' : 'text-gray-400'); ?>">
                        <?php echo e($label); ?>

                    </span>
                </div>
                <?php if(!$loop->last): ?>
                    <div class="flex-1 h-0.5 mb-5 <?php echo e($idx < $currentIndex ? 'bg-orange-400' : 'bg-gray-200'); ?>"></div>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-800 mb-4 text-sm">Informasi Pesanan</h3>
        <div class="space-y-3 text-sm">
            <div class="flex justify-between items-center py-2 border-b border-gray-50">
                <span class="text-gray-500">Pelanggan</span>
                <span class="font-semibold text-gray-800"><?php echo e($order->user->name ?? '-'); ?></span>
            </div>
            <div class="flex justify-between items-center py-2 border-b border-gray-50">
                <span class="text-gray-500">Makanan</span>
                <span class="font-semibold text-gray-800"><?php echo e($order->food->nama ?? '-'); ?></span>
            </div>
            <div class="flex justify-between items-center py-2 border-b border-gray-50">
                <span class="text-gray-500">Jumlah</span>
                <span class="font-semibold text-gray-800"><?php echo e($order->qty); ?>x</span>
            </div>
            <div class="flex justify-between items-center py-2 border-b border-gray-50">
                <span class="text-gray-500">Total Pembayaran</span>
                <span class="font-bold text-orange-500 text-base">Rp<?php echo e(number_format($order->total, 0, ',', '.')); ?></span>
            </div>
            <div class="flex justify-between items-center py-2 border-b border-gray-50">
                <span class="text-gray-500">Tanggal</span>
                <span class="text-gray-700"><?php echo e($order->created_at->format('d M Y, H:i')); ?></span>
            </div>
            <div class="py-2">
                <p class="text-gray-500 mb-2">Kode Pickup</p>
                <div class="bg-slate-900 rounded-xl p-4 text-center">
                    <p class="font-mono font-black text-3xl text-orange-500 tracking-widest"><?php echo e($order->pickup_code); ?></p>
                    <p class="text-slate-400 text-xs mt-1">Tunjukkan kode ini kepada pelanggan saat pengambilan</p>
                </div>
            </div>
        </div>
    </div>

    
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-800 mb-4 text-sm">Update Status</h3>
        <form action="<?php echo e(route('orders.updateStatus', $order->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>
            <div class="space-y-3">
                <?php if($order->status === 'paid'): ?>
                    <input type="hidden" name="status" value="ready">
                    <p class="text-sm text-gray-600">Pembayaran telah diverifikasi. Ubah status menjadi siap diambil setelah makanan selesai disiapkan.</p>
                    <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 rounded-xl transition-colors text-sm">
                        <i class="fa-solid fa-check mr-1"></i> Tandai Siap Diambil
                    </button>
                <?php elseif($order->status === 'ready'): ?>
                    <input type="hidden" name="status" value="completed">
                    <p class="text-sm text-gray-600">Konfirmasi pesanan setelah customer mengambil makanan dan QR/kode pickup sudah diverifikasi.</p>
                    <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 rounded-xl transition-colors text-sm">
                        <i class="fa-solid fa-check-double mr-1"></i> Tandai Selesai
                    </button>
                <?php else: ?>
                    <p class="text-sm text-gray-600">Status pesanan hanya dapat diubah setelah pembayaran terverifikasi oleh Midtrans.</p>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.restaurant', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\steff\Downloads\time-food-midtrans-sandbox\time-food-main\resources\views/orders/show.blade.php ENDPATH**/ ?>