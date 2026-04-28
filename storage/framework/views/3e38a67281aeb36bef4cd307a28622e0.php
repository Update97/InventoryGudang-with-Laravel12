
<?php $__env->startSection('content'); ?>
    <style>
        .card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .card-header {
            background-color: #17a2b8;
            /* Warna teal seperti di gambar */
            color: white;
            padding: 15px 20px;
        }

        .card-body {
            padding: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .btn-primary {
            background-color: #ffc107;
            /* Warna kuning tombol Edit kamu */
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-primary:hover {
            background-color: #00e0c2;
        }

        /* Kontainer utama (sesuai class di HTML kamu) */
        .profile-info {
            display: flex;
            align-items: flex-start;
            /* Teks akan mulai dari atas foto */
            gap: 40px;
            /* Jarak antara foto dan detail teks */
            padding: 20px;
        }

        /* Mengatur ukuran dan bentuk foto profil */
        .profile-img {
            width: 180px;
            /* Ukuran bisa disesuaikan */
            height: 180px;
            border-radius: 50%;
            /* Membuat foto jadi bulat */
            object-fit: cover;
            /* Agar foto tidak penyok/stretch */
            border: 4px solid #f0f0f0;
            /* Opsional: memberi frame putih tipis */
        }

        /* Mengatur area teks di sebelah kanan */
        .details {
            display: flex;
            flex-direction: column;
            gap: 10px;
            /* Jarak antar baris <p> */
        }

        .details p {
            margin: 0;
            /* Menghapus margin bawaan browser agar rapi */
            font-size: 16px;
            color: #333;
            line-height: 1.5;
        }

        .details strong {
            display: inline-block;
            width: 120px;
            /* Membuat label (Nama, Email, dll) punya lebar sama */
            color: #555;
        }
    </style>
    <?php if(@session('success')): ?>
        <div class="alert alert-info"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <div class="container">
        <div class="card mt-20">
            <div class="card-header">
                <h3>Keamanan - Ubah Kata Sandi</h3>
            </div>
            <div class="card-body">
                    <form action="<?php echo e(route('profile.update-password', $user->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?> 
                        <div class="form-group">
                            <label>Kata Sandi Lama</label>
                            <input type="password" name="current_password" class="form-control" required>
                            <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small style="color: red;"><?php echo e($message); ?></small>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="form-group">
                            <label>Kata Sandi Baru</label>
                            <input type="password" name="new_password" class="form-control" required>
                            <?php $__errorArgs = ['new_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small style="color: red;"><?php echo e($message); ?></small>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="form-group">
                            <label>Konfirmasi Kata Sandi Baru</label>
                            <input type="password" name="new_password_confirmation" class="form-control" required>
                        </div>

                        
                        <button type="submit" class="btn-primary">Update Password</button>
                    </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\YOGA\Project_Auth\resources\views/profile/Updatepassword.blade.php ENDPATH**/ ?>