

<?php $__env->startSection('content'); ?>
    <div class="container">
        <h3>Controll Stok Gudang</h3>
        <a href="/gudang/create" type="button" class="btn btn-dark mb-3">† Tambah Data</a>
        <?php if(@session('success')): ?>
            <div class="alert alert-info mb-2"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                Daftar Produk
                <div class="d-flex gap-2" style="margin-left: 50%">
                    <?php if(Request()->keyword != ''): ?>
                        <a href="/gudang" class="btn btn-outline-success">Reset</a>
                    <?php endif; ?>
                    <form class="input-group" style="width: 350px">
                        <input type="text" class="form-control" name="keyword" placeholder="Cari data stok gudang"
                            aria-label="Recipient's username" aria-describedby="button-addon2">
                        <button class="btn btn-outline-success" type="submit" id="button-addon2">Cari</button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode Produk</th>
                            <th>Nama Produk</th>
                            <th>Stok Sekarang</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $stok; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                
                                <td><?php echo e($item->produk->kode_produk); ?></td>
                                <td><?php echo e($item->produk->nama_produk); ?></td>

                                
                                <td><?php echo e($item->stok_sekarang); ?></td>
                                <td><?php echo e($item->lokasi->nama_lokasi ?? '-'); ?></td>
                                <td>
                                    <?php if($item->stok_sekarang <= $item->stok_minimum): ?>
                                        <span class="badge bg-danger">Stok Rendah (Min: <?php echo e($item->stok_minimum); ?>)</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Aman</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="/gudang/<?php echo e($item->id); ?>" class="btn btn-sm btn-outline-info">Edit</a>
                                    <form action="/gudang/<?php echo e($item->id); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="modal"
                                            data-target="#hapus<?php echo e($item->id); ?>">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>

                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center">Data stok belum tersedia. Silakan sinkronkan produk.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php $__currentLoopData = $stok; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <!-- Modal untuk hapus data  -->
        <div class="modal fade" id="hapus<?php echo e($item->id); ?>" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <form action="/gudang/<?php echo e($item->id); ?>" method="POST" class="modal-content">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Konfirmasi !!!</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Apakah anda yakin ingin menghapus item ini <?php echo e($item->nama); ?>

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

<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\YOGA\Project_Auth\resources\views/pages/gudang/show.blade.php ENDPATH**/ ?>