

<?php $__env->startSection('content'); ?>
    <h1>Kategori Produk</h1>
    <a href="/kategori" class="btn-back">
        <span class="icon">&larr;</span> Kembali ke Kategori
    </a>
    <hr>
    <div class="card">
        <dic class="card-header bg-info">Update Kategori</dic>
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
           <form action="<?php echo e(url('kategori/'.$data->id_kategori)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control" value="<?php echo e($data->nama_kategori); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi_kategori" class="form-control"><?php echo e($data->deskripsi); ?></textarea>
                </div>
                <button type="submit" class="btn btn-dark" style="color :aliceblue">Submit</button>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\YOGA\Project_Auth\resources\views/pages/kategori/edit.blade.php ENDPATH**/ ?>