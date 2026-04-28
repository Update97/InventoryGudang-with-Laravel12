

<?php $__env->startSection('content'); ?>
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h2 class="m-0 text-dark">STATISTIK</h2>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info shadow-sm">
                        <div class="inner">
                            <h3><?php echo e($totalProduk); ?></h3>
                            <p>Daftar Produk</p>
                        </div>
                        <div class="icon"><i class="fas fa-box"></i></div>
                        <a href="/product" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info shadow-sm">
                        <div class="inner">
                            <h3><?php echo e($persentaseStok); ?><sup style="font-size: 20px">%</sup></h3>
                            <p>Stok Gudang</p>
                        </div>
                        <div class="icon"><i class="fas fa-warehouse"></i></div>
                        <a href="/gudang" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning shadow-sm">
                        <div class="inner">
                            <h3><?php echo e($totalKategori); ?></h3>
                            <p>Kategori</p>
                        </div>
                        <div class="icon"><i class="fas fa-tags"></i></div>
                        <a href="/kategori" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning shadow-sm">
                        <div class="inner">
                            <h3><?php echo e($totalSuplayer); ?></h3>
                            <p>Suplayer</p>
                        </div>
                        <div class="icon"><i class="fas fa-truck"></i></div>
                        <a href="/supplier" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <div class="custom-card">
                        <div class="custom-card-header">
                            <h5 class="custom-card-title">
                                <i class="fas fa-truck-loading me-2 text-primary"></i> Suplayer Terbaru
                            </h5>
                        </div>

                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover table-modern mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-4">Nama Suplayer</th>
                                            <th>Kategori</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $suplayer; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td class="ps-4 fw-medium"><?php echo e($item->nama_perusahaan); ?></td>
                                                <td>
                                                    <span
                                                        class="badge rounded-pill px-3 py-2 <?php echo e($item->kategori ? 'bg-info text-white' : 'bg-light text-muted'); ?>">
                                                        <?php echo e($item->kategori->nama_kategori ?? 'Tidak Ada'); ?>

                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <a href="#" class="btn btn-sm btn-outline-primary rounded-circle">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="card-footer bg-white border-0 py-3 text-center">
                            <a href="/supplier" class="text-decoration-none fw-bold text-primary small">
                                Lihat Semua Suplayer <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="custom-card">
                        <div class="custom-card-header">
                            <h5 class="custom-card-title">Status Sistem</h5>
                        </div>

                        <div class="card-body">
                            <div class="status-box d-flex justify-content-between align-items-center">
                                <span class="status-label">Total Stok Barang</span>
                                <span class="badge bg-primary rounded-pill px-3 py-2"><?php echo e($totalStok ?? 0); ?> Unit</span>
                            </div>

                            <div class="status-box d-flex justify-content-between align-items-center">
                                <span class="status-label">Suplayer Aktif</span>
                                <span class="badge bg-success rounded-pill px-3 py-2"><?php echo e($totalSuplayer ?? 0); ?></span>
                            </div>

                            <div class="status-box d-flex justify-content-between align-items-center mb-0">
                                <span class="status-label">Update Terakhir</span>
                                <span class="text-muted small fw-italic"><?php echo e($updateWaktu ?? 'Tidak Ada'); ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid">
                        <a href="/product/create" class="btn btn-primary btn-add-product">
                            <i class="fas fa-plus-circle me-2"></i> TAMBAH PRODUK BARU
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
    <script src="<?php echo e(asset('adminlte/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\YOGA\Project_Auth\resources\views/transaksi.blade.php ENDPATH**/ ?>