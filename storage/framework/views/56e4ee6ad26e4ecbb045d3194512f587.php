  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light border-bottom border-dark">
      <!-- Left navbar links -->
      <ul class="navbar-nav">
          <!-- Untuk button menu tampak hilang -->
          <li class="nav-item">
              <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
          </li>
          <li class="nav-item d-none d-sm-inline-block">
              <a href="/dashboard" class="nav-link">Home</a>
          </li>
          <li class="nav-item d-none d-sm-inline-block">
              <a href="/transaksi" class="nav-link">Transaction</a>
          </li>
      </ul>

      <!-- Right navbar links -->
      <ul class="navbar-nav ml-auto">
          <li class="nav-item dropdown">
              <a class="nav-link" data-toggle="dropdown" href="#" aria-expanded="false">
                  <div class="user-panel d-flex">
                    <div class="info d-none d-md-inline-block">
                          <span class="d-block text-dark"><?php echo e(Auth::user()->name); ?></span>
                      </div>
                      <div class="image">
                          <?php if(Auth::user()->photo): ?>
                              <img src="<?php echo e(asset('storage/' . Auth::user()->photo)); ?>" class="img-circle elevation-1"
                                  alt="User Image">
                          <?php else: ?>
                              <img src="<?php echo e(asset('adminlte/dist/img/user2-160x160.jpg')); ?>"
                                  class="img-circle elevation-1" alt="User Image">
                          <?php endif; ?>
                      </div>
                      
                  </div>
              </a>
              <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                  <span class="dropdown-item dropdown-header">Manage Account</span>
                  <div class="dropdown-divider"></div>

                  <a href="<?php echo e(route('profile.detail')); ?>" class="dropdown-item">
                      <i class="fas fa-user mr-2"></i> Profile
                  </a>
                  <a href="<?php echo e(route('profile.update-password', ['id' => Auth::id()])); ?>" class="dropdown-item">
                      <i class="fa fa-asterisk mr-2"></i> Setting
                  </a>

                  <div class="dropdown-divider"></div>

                  <a href="/logout" class="dropdown-item dropdown-footer text-danger"
                      onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                      <i class="fas fa-sign-out-alt mr-2"></i> Logout
                  </a>

                  <form id="logout-form" action="/logout" method="POST" class="d-none">
                      <?php echo csrf_field(); ?>
                  </form>
              </div>
          </li>
      </ul>
  </nav>
  <!-- /.navbar -->
<?php /**PATH C:\laragon\www\YOGA\Project_Auth\resources\views/layout/navbar.blade.php ENDPATH**/ ?>