

<?php $__env->startSection('content'); ?>

    <a href="/supplier" class="btn-back">
        <span class="icon">&larr;</span> Kembali ke Supplier
    </a>
    <?php if(@session('success')): ?>
        <div class="alert alert-info mb-2"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <div class="card">
        <div class="card-header bg-info"><i class="fas fa-info-circle me-2"></i>
            Update Data Supplier
        </div>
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
            <form action="<?php echo e(url('supplier/' . $suplay->id_supplier)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="row g-3">
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Nama Supplier</label>
                        <input type="text" name="nama" class="form-control" value="<?php echo e($suplay->nama); ?>">
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo e($suplay->email); ?>">
                    </div>
                    <div class="col-sm-6 mb-3-12">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat" class="form-control" value="<?php echo e($suplay->alamat); ?>">
                    </div>
                    <div class="col-sm-6 mb-3-12">
                        <label class="form-label">Nama Perusahaan</label>
                        <input type="text" name="nama_perusahaan" class="form-control" value="<?php echo e($suplay->nama_perusahaan); ?>">
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Nomor Telpon</label>
                        <input type="number" name="no_telpon" class="form-control" value="<?php echo e($suplay->no_telpon); ?>">
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Foto Supplier</label>
                        <input type="file" name="photo" class="form-control">
                        <?php if($suplay->photo): ?>
                        <div class="mt-2">
                            <small class="text-muted">Foto saat ini:</small><br>
                            <img src="<?php echo e(asset('storage/photo/' . $suplay->photo)); ?>" width="150"
                                class="img-thumbnail mt-1">
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Profile Supplier</label>
                    <textarea name="profile" class="form-control"><?php echo e($suplay->profile); ?></textarea>
                </div>
                <button type="submit" class="btn btn-info">Update Supplier</button>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\YOGA\Project_Auth\resources\views/pages/suplayer/editSuplayer.blade.php ENDPATH**/ ?>