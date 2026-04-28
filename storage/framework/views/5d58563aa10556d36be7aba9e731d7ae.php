

<?php $__env->startSection('content'); ?>
    <h1>Update Produk</h1>
    <a href="/product" class="btn-back">
        <span class="icon">&larr;</span> Kembali ke Produk
    </a>
    <hr>
    <div class="card">
        <div class="card-header bg-info text-white">Update Produk</div>
        <div class="card-body">
            <?php if($errors->any()): ?>
                <div style="color: red;">
                    <ul>
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?php echo e(url('product/' . $data->id_produk)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" value="<?php echo e($data->nama_produk); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control" value="<?php echo e($data->harga); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-control">
                        <option value="">-- Pilih Kategori --</option>
                        <?php $__currentLoopData = $data_kategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($kat->id_kategori); ?>"
                                <?php echo e($data->kategori_id == $kat->id_kategori ? 'selected' : ''); ?>>
                                <?php echo e($kat->nama_kategori); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Produk Baru (Opsional)</label>
                    <input type="file" name="gambar" class="form-control">

                    <?php if($data->gambar): ?>
                        <div class="mt-2">
                            <small class="text-muted">Gambar saat ini:</small><br>
                            <img src="<?php echo e(asset('storage/gambar/' . $data->gambar)); ?>" width="150"
                                class="img-thumbnail mt-1">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi_produk" class="form-control"><?php echo e($data->deskripsi_produk); ?></textarea>
                </div>

                <div class="col-sm-12 mt-3">
                    
                    <button type="submit" class="btn btn-dark">Update Data</button>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\YOGA\Project_Auth\resources\views/pages/produk/edit.blade.php ENDPATH**/ ?>