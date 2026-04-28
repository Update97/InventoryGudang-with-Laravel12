
<?php $__env->startSection('content'); ?>
    <h2>Control Data User</h2>
    <a href="/user" class="btn-back">
        <span class="icon">&larr;</span> Kembali ke user
    </a>
    <div class="card">
        <div class="card-header bg-info text-white">Control Data User</div>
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

            <form action="<?php echo e(route('user.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="row">
                    
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Nama user</label>
                        <input type="text" name="name" class="form-control" placeholder="Nama Lengkap"
                            value="<?php echo e(old('name')); ?>">
                    </div>

                    
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="text" name="email" class="form-control" placeholder="contoh@gmail.com"
                        value="<?php echo e(old('email')); ?>">
                    </div>

                    
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Foto User (Opsional)</label>
                        <input type="file" name="photo" class="form-control">
                    </div>


                    
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat" class="form-control" value="<?php echo e(old('alamat')); ?>">
                    </div>

                    
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">No Telpon</label>
                        <input type="number" name="no_telpon" class="form-control" placeholder="hanya nomor"
                        value="<?php echo e(old('no_telpon')); ?>">
                    </div>

                    
                    <div class="form-group">
                        <label>Role User</label>
                        <select name="role" class="form-control">
                            <option value="">-- Pilih Role --</option>
                            <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($role); ?>"><?php echo e(ucfirst($role)); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimum 8 karakter"
                        value="<?php echo e(old('password')); ?>">
                    </div>

                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-dark">Simpan User</button>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\YOGA\Project_Auth\resources\views/pages/user/add.blade.php ENDPATH**/ ?>