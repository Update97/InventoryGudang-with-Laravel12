

<?php $__env->startSection('content'); ?>
    <div class="card card-welcome shadow">
        <div class="card-body p-4">
            <h2 class="font-weight-bold">Selamat Datang Kembali, <?php echo e(Auth::user()->name ?? 'Yoga'); ?>! 👋</h2>

            <p class="mb-2">
                <i class="far fa-calendar-alt mr-1"></i>
                <span id="clock">Memuat waktu realtime</span>
            </p>

            <hr>

            <p class="lead mb-0 text-italic">"Semangat kerjanya, tetap fokus!"</p>

            <i class="fas fa-rocket welcome-icon"></i>
        </div>
    </div>
    

    <script>
        function updateClock() {
            const now = new Date();
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            // Format Indonesia
            document.getElementById('clock').innerHTML = now.toLocaleDateString('id-ID', options);
        }

        // Jalankan setiap 1 detik
        setInterval(updateClock, 1000);
        updateClock(); // Jalankan langsung saat halaman buka
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\YOGA\Project_Auth\resources\views/dashboard.blade.php ENDPATH**/ ?>