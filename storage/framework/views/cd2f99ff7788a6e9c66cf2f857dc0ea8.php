

<?php $__env->startSection('content'); ?>
    <h5>Update Stok Gudang</h5>
    <a href="/gudang" class="btn-back">
        <span class="icon">&larr;</span> Kembali ke Stok Gudang
    </a>
    <form action="<?php echo e(route('gudang.update', $stok->id)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="card-body">
            <div class="form-group">
                <label>Produk</label>
                <input type="text" class="form-control" value="<?php echo e($stok->produk->nama_produk); ?>" readonly>
                <small class="text-muted">Nama produk tidak dapat diubah di menu stok.</small>
            </div>

            <div class="form-group">
                <label for="stok_sekarang">Jumlah Stok Sekarang</label>
                <input type="number" name="stok_sekarang" class="form-control" value="<?php echo e($stok->stok_sekarang); ?>" required>
            </div>

            <div class="form-group">
                <label>Lokasi Gudang</label>
                <select name="lokasi_id" class="form-control" required>
                    <option value="">-- Pilih Lokasi --</option>
                    <?php $__currentLoopData = $lokasis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lokasi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($lokasi->id); ?>" <?php echo e($stok->lokasi_id == $lokasi->id ? 'selected' : ''); ?>>
                            <?php echo e($lokasi->nama_lokasi); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="<?php echo e(route('gudang.index')); ?>" class="btn btn-secondary">Batal</a>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\YOGA\Project_Auth\resources\views/pages/gudang/edit.blade.php ENDPATH**/ ?>