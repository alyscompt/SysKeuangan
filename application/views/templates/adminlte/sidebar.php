  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?php echo site_url('dashboard'); ?>" class="brand-link">
      <img src="<?php echo base_url('assets/adminlte/dist/img/AdminLTELogo.png'); ?>" alt="E-MONEVA Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">E-MONEVA</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="<?php echo base_url('assets/adminlte/dist/img/user2-160x160.jpg'); ?>" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="<?php echo site_url('auth/profile'); ?>" class="d-block"><?php echo $this->session->userdata('nama'); ?></a>
          <small><?php echo ucfirst($this->session->userdata('role')); ?></small>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          
          <?php $role = $this->session->userdata('role'); ?>
          
          <li class="nav-item">
            <a href="<?php echo site_url('dashboard'); ?>" class="nav-link <?php echo (uri_string() == 'dashboard' || uri_string() == '') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>

          <?php if ($role == 'admin'): ?>
          <li class="nav-item">
            <a href="<?php echo site_url('master/user'); ?>" class="nav-link <?php echo (strpos(uri_string(), 'master') !== false) ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-users"></i>
              <p>Master Data</p>
            </a>
          </li>
          <?php endif; ?>

          <li class="nav-item has-treeview <?php echo (strpos(uri_string(), 'perencanaan') !== false) ? 'menu-open' : ''; ?>">
            <a href="#" class="nav-link <?php echo (strpos(uri_string(), 'perencanaan') !== false) ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-file-alt"></i>
              <p>
                Perencanaan
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo site_url('perencanaan'); ?>" class="nav-link <?php echo (uri_string() == 'perencanaan') ? 'active' : ''; ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Dashboard</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo site_url('perencanaan/rpjmd'); ?>" class="nav-link <?php echo (strpos(uri_string(), 'perencanaan/rpjmd') !== false) ? 'active' : ''; ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>RPJMD</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo site_url('perencanaan/renstra'); ?>" class="nav-link <?php echo (strpos(uri_string(), 'perencanaan/renstra') !== false) ? 'active' : ''; ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Renstra</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo site_url('perencanaan/rkpd'); ?>" class="nav-link <?php echo (strpos(uri_string(), 'perencanaan/rkpd') !== false) ? 'active' : ''; ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>RKPD</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo site_url('perencanaan/renja'); ?>" class="nav-link <?php echo (strpos(uri_string(), 'perencanaan/renja') !== false) ? 'active' : ''; ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Renja</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo site_url('perencanaan/dpa'); ?>" class="nav-link <?php echo (strpos(uri_string(), 'perencanaan/dpa') !== false) ? 'active' : ''; ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>DPA</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo site_url('perencanaan/dak'); ?>" class="nav-link <?php echo (strpos(uri_string(), 'perencanaan/dak') !== false) ? 'active' : ''; ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>DAK</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo site_url('perencanaan/pagu'); ?>" class="nav-link <?php echo (strpos(uri_string(), 'perencanaan/pagu') !== false) ? 'active' : ''; ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Pagu Anggaran</p>
                </a>
              </li>
            </ul>
          </li>

          <?php if ($role == 'admin'): ?>
          <li class="nav-item">
            <a href="<?php echo site_url('integrasi'); ?>" class="nav-link <?php echo (strpos(uri_string(), 'integrasi') !== false) ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-sync"></i>
              <p>Integrasi Data</p>
            </a>
          </li>
          <?php endif; ?>

          <?php if ($role == 'skpd' || $role == 'admin'): ?>
          <li class="nav-item">
            <a href="<?php echo site_url('monitoring'); ?>" class="nav-link <?php echo (strpos(uri_string(), 'monitoring') !== false) ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-chart-line"></i>
              <p>Monitoring</p>
            </a>
          </li>
          <?php endif; ?>

          <?php if ($role == 'bappeda' || $role == 'admin'): ?>
          <li class="nav-item">
            <a href="<?php echo site_url('verifikasi'); ?>" class="nav-link <?php echo (strpos(uri_string(), 'verifikasi') !== false) ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-check-circle"></i>
              <p>Verifikasi</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="<?php echo site_url('evaluasi'); ?>" class="nav-link <?php echo (strpos(uri_string(), 'evaluasi') !== false) ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-chart-bar"></i>
              <p>Evaluasi</p>
            </a>
          </li>
          <?php endif; ?>

          <li class="nav-item">
            <a href="<?php echo site_url('pelaporan'); ?>" class="nav-link <?php echo (strpos(uri_string(), 'pelaporan') !== false) ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-file-pdf"></i>
              <p>Pelaporan</p>
            </a>
          </li>

          <?php if ($role == 'bappeda' || $role == 'admin'): ?>
          <li class="nav-item">
            <a href="<?php echo site_url('rekomendasi'); ?>" class="nav-link <?php echo (strpos(uri_string(), 'rekomendasi') !== false) ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-lightbulb"></i>
              <p>Rekomendasi</p>
            </a>
          </li>
          <?php endif; ?>

          <?php if ($role == 'admin'): ?>
          <li class="nav-header">SETTING</li>
          <li class="nav-item">
            <a href="<?php echo site_url('tte'); ?>" class="nav-link <?php echo (strpos(uri_string(), 'tte') !== false) ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-signature"></i>
              <p>Tanda Tangan Elektronik</p>
            </a>
          </li>
          <?php endif; ?>

        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>


