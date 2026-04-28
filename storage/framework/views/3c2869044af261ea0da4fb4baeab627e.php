
<?php $__env->startSection('content'); ?>
    <a href="/gudang" class="btn-back">
        <span class="icon">&larr;</span> Kembali ke Gudang
    </a>
    <div class="container">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5>Tambah Stok Gudang</h5>
            </div>
            <div class="card-body">
                <form action="<?php echo e(route('gudang.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label for="id_produk" class="form-label">Pilih Produk</label>
                        <select name="id_produk" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Produk --</option>
                            <?php $__currentLoopData = $produk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($item->id_produk); ?>"><?php echo e($item->nama_produk); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="stok_sekarang" class="form-label">Stok Sekarang</label>
                        <input type="number" name="stok_sekarang" id="stok_sekarang" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Lokasi Gudang</label>
                        <select name="lokasi_id" class="form-control" required>
                            <option value="">-- Pilih Lokasi --</option>
                            <?php $__currentLoopData = $lokasis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lokasi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($lokasi->id); ?>"><?php echo e($lokasi->nama_lokasi); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-info">Simpan</button>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\YOGA\Project_Auth\resources\views/pages/gudang/add.blade.php ENDPATH**/ ?>