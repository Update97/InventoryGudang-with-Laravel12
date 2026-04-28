
<?php $__env->startSection('content'); ?>
    <div class="container">
        <h2>Manajemen IP Whitelist</h2>
        <?php if(@session('success')): ?>
            <div class="alert alert-info mb-2"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <div class="card mb-4">
            <div class="card-body">
                <form action="<?php echo e(route('manage_ip.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="row">
                        <div class="col-md-5">
                            <input type="text" name="ip_address" class="form-control" placeholder="Contoh: 127.0.0.1"
                                required>
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="label" class="form-control" placeholder="Label (Misal: Kantor)">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary">Tambah IP</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>IP Address</th>
                    <th>Label</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $ips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($ip->ip_address); ?></td>
                        <td><?php echo e($ip->label); ?></td>
                        <td><span class="badge bg-success">Aktif</span></td>
                        <td>
                            <form action="<?php echo e(route('manage_ip.destroy', $ip->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="modal"
                                    data-target="#hapus<?php echo e($ip->id); ?>">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    <?php $__currentLoopData = $ips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <!-- Modal untuk hapus data  -->
        <div class="modal fade" id="hapus<?php echo e($ip->id); ?>" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <form action="<?php echo e(route('manage_ip.destroy', $ip->id)); ?>" method="POST" class="modal-content">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Konfirmasi !!!</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Apakah anda yakin ingin menghapus IP <?php echo e($ip->ip_address); ?>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-info" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Lanjutkan</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\YOGA\Project_Auth\resources\views/admin/allowed_ips.blade.php ENDPATH**/ ?>