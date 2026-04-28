

<?php $__env->startSection('content'); ?>

<div class="container py-4">
    <a href="/product" class="btn btn-outline-secondary btn-sm mb-3 rounded-pill">
        <i class="fas fa-arrow-left me-2"></i> Kembali ke Produk
    </a>

    <div class="card card-product">
        <div class="card-header bg-info text-white py-3">
            <i class="fas fa-info-circle me-2"></i> Detail Produk
        </div>
        <div class="card-body p-4">
            <div class="row">
                <div class="col-md-5 text-center mb-4 mb-md-0">
                    <img src="<?php echo e(asset('storage/gambar/' . $produk->gambar)); ?>"     
                         class="img-fluid product-img shadow-sm" 
                         alt="<?php echo e($produk->nama_produk); ?>">
                </div>

                <div class="col-md-7">
                    <h2 class="fw-bold mb-1 text-dark"><?php echo e($produk->nama_produk); ?></h2>
                    <p class="price-tag mb-4">Rp<?php echo e(number_format($produk->harga, 0, ',', '.')); ?></p>

                    <hr class="my-3 opacity-10">

                    <div class="row">
                        <div class="col-6">
                            <p class="label-spec"><i class="fas fa-tag me-1"></i> Kategori</p>
                            <span class="badge bg-light text-dark border p-2"><?php echo e($produk->kategori_id); ?></span>
                        </div>
                        <div class="col-6">
                            <p class="label-spec"><i class="fas fa-boxes me-1"></i> Stok</p>
                            <p class="value-spec <?php echo e($produk->stok < 10 ? 'text-danger' : ''); ?>">
                                40
                                 <small class="text-muted">Unit</small>
                            </p>
                        </div>
                    </div>

                    <div class="mt-3">
                        <p class="label-spec"><i class="fas fa-align-left me-1"></i> Deskripsi Produk</p>
                        <p class="text-muted lh-lg" style="text-align: justify;">
                            <?php echo e($produk->deskripsi_produk); ?>

                        </p>
                    </div>
                    
                    <div class="mt-4 pt-3 border-top">
                        <a href="/product/<?php echo e($produk->id_produk); ?>/edit" class="btn btn-warning text-white rounded-pill px-4">
                            <i class="fas fa-edit me-1"></i> Edit
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\YOGA\Project_Auth\resources\views/pages/produk/detail.blade.php ENDPATH**/ ?>