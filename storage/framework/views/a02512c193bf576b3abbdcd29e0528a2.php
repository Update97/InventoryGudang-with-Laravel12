
<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
        <h3 class="mb-0">Pantau Aktivitas</h3>
        <form action="<?php echo e(route('audit.index')); ?>" method="GET" class="form-inline m-0">
            <div class="input-group">
                <select name="rentang_waktu" class="form-control" onchange="this.form.submit()">
                    <option value="7" <?php echo e(request('rentang_waktu') == '7' ? 'selected' : ''); ?>>7 Hari Terakhir</option>
                    <option value="30"
                        <?php echo e(request('rentang_waktu') == '30' || !request('rentang_waktu') ? 'selected' : ''); ?>>30 Hari
                        Terakhir</option>
                    <option value="semua" <?php echo e(request('rentang_waktu') == 'semua' ? 'selected' : ''); ?>>Semua Waktu</option>
                </select>
            </div>
        </form>
    </div>
    
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Admin</th>
                    <th>Aktivitas</th>
                    <th>Keterangan</th>
                    <th>Data Baru</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="small"><?php echo e($log->created_at->format('d/m/y H:i')); ?></td>
                        <td><strong><?php echo e($log->user->name); ?></strong></td>
                        <td>
                            
                            
                            
                            <?php if(str_contains(strtolower($log->activity), 'update') || str_contains(strtolower($log->activity), 'edit')): ?>
                                <span class="badge badge-warning">UPDATE</span>
                            <?php elseif(str_contains(strtolower($log->activity), 'hapus') || str_contains(strtolower($log->activity), 'delete')): ?>
                                <span class="badge badge-danger">HAPUS</span>
                            <?php elseif(str_contains(strtolower($log->activity), 'simpan') || str_contains(strtolower($log->activity), 'tambah')): ?>
                                <span class="badge badge-success">SIMPAN</span>
                            <?php else: ?>
                                <span class="badge badge-secondary">LOG</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            
                            <?php if($log->details): ?>
                                Produk: <strong><?php echo e($log->details->produk); ?></strong><br>
                                <small class="text-muted">Lokasi: <?php echo e($log->details->lokasi); ?></small>
                            <?php else: ?>
                                <?php echo e($log->description); ?>

                            <?php endif; ?>
                        </td>
                        <td>
                            
                            <?php if($log->details): ?>
                                <span class="h5 text-primary"><?php echo e($log->details->stok); ?></span> <small>Unit</small>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\YOGA\Project_Auth\resources\views/pages/audit/index.blade.php ENDPATH**/ ?>