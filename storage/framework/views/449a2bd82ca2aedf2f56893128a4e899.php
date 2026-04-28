
<?php $__env->startSection('content'); ?>
<h2>Kelola Data Produk</h2>
<a href="/product" class="btn-back">
        <span class="icon">&larr;</span> Kembali ke Produk
</a>
<div class="card">
    <div class="card-header bg-dark text-white">Tambah Data Produk</div>
    <div class="card-body">
        
        
        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="/product" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="row">
                
                <div class="col-sm-6 mb-3">
                    <label class="form-label">Kode Produk</label>
                    <input type="text" name="kode_produk" class="form-control" placeholder="Contoh: A001" value="<?php echo e(old('kode_produk')); ?>" readonly>
                </div>

                
                <div class="col-sm-6 mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" value="<?php echo e(old('nama_produk')); ?>">
                </div>

                
                <div class="col-sm-6 mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-control">
                        <option value="">-- Pilih Kategori --</option>
                        <?php $__currentLoopData = $data_kategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($kat->id_kategori); ?>"><?php echo e($kat->nama_kategori); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                
                <div class="col-sm-6 mb-3">
                    <label class="form-label">Harga Produk</label>
                    <input type="number" name="harga" class="form-control" value="<?php echo e(old('harga')); ?>">
                </div>

                
                <div class="col-sm-6 mb-3">
                    <label class="form-label">Foto Produk</label>
                    <input type="file" name="gambar" class="form-control">
                </div>

                
                <div class="col-12 mb-3">
                    <label class="form-label">Detail Produk</label>
                    <textarea class="form-control" name="deskripsi_produk" style="height: 100px"><?php echo e(old('deskripsi_produk')); ?></textarea>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-dark">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\YOGA\Project_Auth\resources\views/pages/produk/add.blade.php ENDPATH**/ ?>