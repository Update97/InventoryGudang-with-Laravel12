
<?php $__env->startSection('content'); ?>
    <h2>Control Data Supplier</h2>
    <a href="/supplier" class="btn-back">
        <span class="icon">&larr;</span> Kembali ke Supplier
    </a>
    <div class="card">
        <div class="card-header bg-info text-white">Tambah Data Supplier</div>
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

            <form action="/supplier" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="row">
                    
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Nama Supplier</label>
                        <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap"
                            value="<?php echo e(old('nama')); ?>">
                    </div>

                    
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="text" name="email" class="form-control" value="<?php echo e(old('email')); ?>">
                    </div>

                    
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Tipe Kategori</label>
                        <select name="id_kategori" class="form-control">
                            <option value="">-- Pilih Kategori --</option>
                            <?php $__currentLoopData = $kategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($item->id_kategori); ?>"><?php echo e($item->nama_kategori); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat" class="form-control" value="<?php echo e(old('alamat')); ?>">
                    </div>

                    
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">No Telpon</label>
                        <input type="number" name="no_telpon" class="form-control" value="<?php echo e(old('no_telpon')); ?>">
                    </div>
                    
                     
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Nama Perusahaan</label>
                        <input type="text" name="nama_perusahaan" class="form-control" value="<?php echo e(old('nama_perusahaan')); ?>">
                    </div>

                    
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Foto Supplier</label>
                        <input type="file" name="photo" class="form-control">
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Profile Supplier</label>
                        <textarea class="form-control" name="profile" style="height: 100px"><?php echo e(old('deskripsi_produk')); ?></textarea>
                    </div>

                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-dark">Simpan Supplier</button>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\YOGA\Project_Auth\resources\views/pages/suplayer/addSuplayer.blade.php ENDPATH**/ ?>