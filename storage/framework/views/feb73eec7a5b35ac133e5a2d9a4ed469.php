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

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Back Button -->
        <a href="<?php echo e(route('menu.index')); ?>" class="inline-flex items-center text-sm font-bold text-gray-800 hover:text-orange-500 mb-6 transition-colors">
            <i class="fa-solid fa-chevron-left mr-2"></i> Checkout
        </a>

        <div class="bg-white rounded-[2rem] p-6 shadow-sm border border-gray-100 mb-6">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Pesanan Anda</h2>
            
            <div class="flex items-center justify-between border-b border-gray-100 pb-6 mb-6">
                <div class="flex items-center gap-4">
                    <div class="w-20 h-20 rounded-xl overflow-hidden bg-gray-100 flex-shrink-0">
                        <?php if($order->food->foto): ?>
                            <img src="<?php echo e($order->food->foto_url); ?>" class="w-full h-full object-cover">
                        <?php endif; ?>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800"><?php echo e($order->food->nama); ?></h3>
                        <p class="text-sm text-gray-500 mb-1"><i class="fa-solid fa-store text-orange-400 mr-1"></i> Restoran Anda</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800 mb-1">Rp<?php echo e(number_format($order->food->harga, 0, ',', '.')); ?></p>
                    <p class="text-sm text-gray-500">x<?php echo e($order->qty); ?></p>
                </div>
            </div>

            <div class="flex justify-between items-center mb-2">
                <span class="text-gray-600 font-medium">Subtotal</span>
                <span class="text-gray-800 font-bold">Rp<?php echo e(number_format($order->total, 0, ',', '.')); ?></span>
            </div>
            <div class="flex justify-between items-center pb-6 border-b border-gray-100">
                <span class="text-gray-600 font-medium">Biaya Layanan</span>
                <span class="text-green-500 font-bold">Gratis</span>
            </div>

            <div class="flex justify-between items-center pt-6">
                <span class="text-lg font-bold text-gray-800">Total Pesanan</span>
                <span class="text-2xl font-black text-orange-500">Rp<?php echo e(number_format($order->total, 0, ',', '.')); ?></span>
            </div>
        </div>

        <form action="<?php echo e(route('orders.pay', $order->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="bg-white rounded-[2rem] p-6 shadow-sm border border-gray-100 mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-3">Pembayaran Midtrans</h2>
                <p class="text-sm text-gray-600 mb-4">Setelah menekan tombol di bawah, kamu akan diarahkan ke halaman pembayaran aman Midtrans. Pilih QRIS, e-wallet, atau transfer bank yang tersedia.</p>
                <div class="rounded-xl bg-blue-50 border border-blue-100 p-4 text-sm text-blue-800">
                    Pembayaran menggunakan Midtrans Sandbox untuk pengujian. Pesanan baru dianggap lunas setelah server menerima notifikasi pembayaran yang valid dari Midtrans.
                </div>
            </div>

            <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-4 rounded-xl shadow-lg shadow-orange-500/30 transition-colors mb-4">
                Lanjutkan ke Pembayaran Midtrans
            </button>
            <p class="text-center text-xs text-gray-500">Jangan tutup halaman pembayaran sebelum proses selesai.</p>
        </form>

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
<?php /**PATH C:\Users\steff\Downloads\time-food-midtrans-sandbox\time-food-main\resources\views/orders/checkout.blade.php ENDPATH**/ ?>