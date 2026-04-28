

<?php $__env->startSection('content'); ?>
    <?php if(@session('success')): ?>
        <div class="alert alert-info mb-2"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <div class="container">
        <h3>Controll Kategori</h3>
        <a href="/kategori/create" class="btn btn-dark mb-2">† Tambah Data</a>
        <div class="card">
            <div class="table-responsive">
                <div class="card-header bg-info">Daftar Kategori</div>
                <div class="card-body">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="text-center" style="width: 5%">No</th>
                                <th scope="col">Nama Kategori</th>
                                <th scope="col">Deskripsi Kategori</th>
                                <th scope="col" class="text-center" style="width: 20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $kategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <th scope="row" class="text-center text-muted" style="width: 5%">
                                        <?php echo e($loop->iteration); ?></th>
                                    <td><?php echo e($item->nama_kategori); ?></td>
                                    <td><?php echo e($item->deskripsi); ?></td>
                                    <td>

                                        <a href="/kategori/<?php echo e($item->id_kategori); ?>/edit"
                                            class="btn btn-sm btn-outline-warning">Update</a>
                                        <?php if(auth()->user()->role == 'admin'): ?>
                                            <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="modal"
                                                data-target="#hapus<?php echo e($item->id_kategori); ?>">Hapus</button>
                                        <?php endif; ?>
                                        <a href="/kategori/<?php echo e($item->id_kategori); ?>" class="btn btn-sm btn-outline-info"
                                            title="Detail">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4">Data yang anda cari tidak ada</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                </tbody>
                </table>
            </div>
        </div>
    </div>
        <?php $__currentLoopData = $kategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <!-- Modal untuk hapus data  -->
            <div class="modal fade" id="hapus<?php echo e($item->id_kategori); ?>" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <form action="/kategori/<?php echo e($item->id_kategori); ?>" method="POST" class="modal-content">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Konfirmasi !!!</h5>
                            <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            Apakah anda yakin ingin menghapus kategori <?php echo e($item->nama_kategori); ?>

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

<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\YOGA\Project_Auth\resources\views/pages/kategori/show.blade.php ENDPATH**/ ?>