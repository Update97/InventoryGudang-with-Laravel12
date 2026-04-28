.

<?php $__env->startSection('content'); ?>
    <h2>Controll Data Supplier</h2>

    <a href="/supplier/create" class="btn btn-dark mb-2">† Tambah Data</a>
    <?php if(@session('success')): ?>
        <div class="alert alert-info mb-2"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <div class="card">
        <div class="table-responsive">
            <div class="card-header bg-info">Data Supplier</div>
            <div class="card-body">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>no</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>No Telpon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $suplayer; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $suplay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td scope="row" class="text-center text-muted" style="width: 5%"><?php echo e($loop->iteration); ?>

                                </td>
                                <td><?php echo e($suplay->nama); ?></td>
                                <td><?php echo e($suplay->email); ?></td>
                                <td><?php echo e($suplay->alamat); ?></td>
                                <td><?php echo e($suplay->no_telpon); ?></td>
                                <td>
                                    <a href="/supplier/<?php echo e($suplay->id_supplier); ?>" class="btn btn-sm btn-outline-info"
                                        title="Detail">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    <a href="/supplier/<?php echo e($suplay->id_supplier); ?>/edit"
                                        class="btn btn-sm btn-outline-warning">Update</a>
                                    <?php if(auth()->user()->role == 'admin'): ?>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                        data-bs-target="#hapus<?php echo e($suplay->id_supplier); ?>">Hapus</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p>Data tidak ada</p>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
    <?php $__currentLoopData = $suplayer; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $suplay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <!-- Modal untuk hapus data  -->
        <div class="modal fade" id="hapus<?php echo e($suplay->id_supplier); ?>" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <form action="/supplier/<?php echo e($suplay->id_supplier); ?>" method="POST" class="modal-content">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Konfirmasi !!!</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Apakah anda yakin ingin menghapus Supplier <?php echo e($suplay->nama); ?>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-info" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Lanjutkan</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\YOGA\Project_Auth\resources\views/pages/suplayer/showSuplayer.blade.php ENDPATH**/ ?>