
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
            background-color: #07f7ff;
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
            color: #555;
        }
    </style>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-user"></i> Informasi Profil</h5>
            </div>
            <div class="card-body">
                <div class="profile-info">
                    <img src="<?php echo e(asset('storage/' . $user->photo)); ?>" alt="Profile" class="profile-img">
                    <div class="details">
                        <p><strong>Nama :</strong> <?php echo e($user->name); ?></p>
                        <p><strong>Email :</strong> <?php echo e($user->email); ?></p>
                        <p><strong>No. Telepon :</strong> <?php echo e($user->no_telpon); ?></p>
                        <p><strong>Alamat :</strong> <?php echo e($user->alamat); ?></p>
                        <p><strong>Role :</strong> <?php echo e($user->role); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\YOGA\Project_Auth\resources\views/profile/Detailprofile.blade.php ENDPATH**/ ?>