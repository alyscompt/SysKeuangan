<div class="row">
  <!-- Statistics Cards -->
  <?php if ($this->session->userdata('role') == 'admin'): ?>
   
  <div class="col-lg-3 col-6">
    <div class="card stretch stretch-full small-box bg-info">
      <div class="card-body inner">
        <h1><?php echo isset($total_skpd) ? $total_skpd : 0; ?></h1>
       
      </div>
      <div class="d-flex gap-4 align-items-center">
                        <div class="avatar-text avatar-lg bg-gray-200">
                           <i class="fas fa-building"></i>
                        </div>
                        <div>
                            <div class="fs-4 fw-bold text-dark">SKPD</div>
                            <h3 class="fs-13 fw-semibold text-truncate-1-line"><a href="<?php echo site_url('master/skpd'); ?>" class="small-box-footer">
        More info <i class="fas fa-arrow-circle-right"></i>
      </a></h3>
                        </div>
                    </div>          
    </div>
  </div>
  <?php endif; ?>

  <div class="col-lg-3 col-6">
    <div class="card stretch stretch-full small-box bg-success">
     <div class="card-body inner">
        <h1><?php echo isset($total_program) ? $total_program : 0; ?></h1>
       
      </div>
      <div class="d-flex gap-4 align-items-center">
                        <div class="avatar-text avatar-lg bg-gray-200">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <div>
                            <div class="fs-4 fw-bold text-dark">Program</div>
                            <?php if ($this->session->userdata('role') == 'admin'): ?>
                            <h3 class="fs-13 fw-semibold text-truncate-1-line"><a href="<?php echo site_url('perencanaan/program'); ?>" class="small-box-footer">
        More info <i class="fas fa-arrow-circle-right"></i>
      </a></h3>
                            <?php endif; ?>
                        </div>
                    </div>          
    </div>

    
  </div>

  <div class="col-lg-3 col-6">
    <div class="card stretch stretch-full small-box bg-warning">
      <div class="card-body inner">
        <h1><?php echo isset($total_kegiatan) ? $total_kegiatan : 0; ?></h1>
       
      </div>
      <div class="d-flex gap-4 align-items-center">
                        <div class="avatar-text avatar-lg bg-gray-200">
                            <i class="fas fa-list"></i>
                        </div>
                        <div>
                            <div class="fs-4 fw-bold text-dark">Kegiatan</div>
                            <?php if ($this->session->userdata('role') == 'admin'): ?>
                            <h3 class="fs-13 fw-semibold text-truncate-1-line"><a href="<?php echo site_url('perencanaan/kegiatan'); ?>" class="small-box-footer">
        More info <i class="fas fa-arrow-circle-right"></i>
      </a></h3>
                            <?php endif; ?>
                        </div>
                    </div>          
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <div class="card stretch stretch-full small-box bg-danger">
     <div class="card-body inner">
        <h1><?php echo isset($total_subkegiatan) ? $total_subkegiatan : 0; ?></h1>
     
      </div>
       <div class="d-flex gap-4 align-items-center">
                        <div class="avatar-text avatar-lg bg-gray-200">
                           <i class="fas fa-clipboard-list"></i>
                        </div>
                        <div>
                            <div class="fs-4 fw-bold text-dark">Sub Kegiatan</div>
                            <?php if ($this->session->userdata('role') == 'admin'): ?>
                            <h3 class="fs-13 fw-semibold text-truncate-1-line"><a href="<?php echo site_url('perencanaan/subkegiatan'); ?>" class="small-box-footer">
        More info <i class="fas fa-arrow-circle-right"></i>
      </a></h3>
                            <?php endif; ?>
                        </div>
                    </div>          
    </div>
</div>

<div class="row">
  <!-- Chart -->
  <div class="col-md-8">
    <div class="card">
      <div class="card-header border-transparent">
        <h3 class="card-title">Grafik Realisasi Fisik Bulanan <?php echo date('Y'); ?></h3>
      </div>
      <div class="card-body">
        <canvas id="realisasiChart" style="height: 250px;"></canvas>
      </div>
    </div>
  </div>

  <!-- Recent Activities -->
  <div class="col-md-4">
    <div class="card">
      <div class="card-header border-transparent">
        <h3 class="card-title">Aktifitas Terkini</h3>
      </div>
      <div class="card-body p-0">
        <ul class="products-list product-list-in-card pl-2 pr-2">
          <?php if (!empty($recent_activities)): ?>
            <?php foreach ($recent_activities as $activity): ?>
            <li class="item">
              <div class="product-info">
                <a href="javascript:void(0)" class="product-title">
                  <?php echo $activity->nama_subkegiatan; ?>
                  <?php if (isset($activity->nama_skpd)): ?>
                    <span class="badge badge-info float-right"><?php echo $activity->nama_skpd; ?></span>
                  <?php endif; ?>
                </a>
                <span class="product-description">
                  Realisasi: <?php echo number_format($activity->realisasi_fisik, 2); ?>% - 
                  <?php echo isset($activity->tanggal_laporan) ? date('d/m/Y', strtotime($activity->tanggal_laporan)) : '-'; ?>
                </span>
              </div>
            </li>
            <?php endforeach; ?>
          <?php else: ?>
            <li class="item">
              <div class="product-info">
                <span class="product-description">Tidak ada aktifitas</span>
              </div>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </div>
</div>

<script>
// Wait for Chart.js to be loaded and DOM to be ready
(function() {
  function initChart() {
    // Check if Chart.js is available
    if (typeof Chart === 'undefined') {
      // Retry after a short delay if Chart.js is not yet loaded
      setTimeout(initChart, 100);
      return;
    }
    
    var canvas = document.getElementById('realisasiChart');
    if (!canvas) {
      return;
    }
    
    var ctx = canvas.getContext('2d');
    var realisasiChart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: <?php echo json_encode(isset($chart_data['labels']) ? $chart_data['labels'] : array()); ?>,
        datasets: [{
          label: 'Realisasi Fisik (%)',
          data: <?php echo json_encode(isset($chart_data['values']) ? $chart_data['values'] : array()); ?>,
          backgroundColor: 'rgba(54, 162, 235, 0.2)',
          borderColor: 'rgba(54, 162, 235, 1)',
          borderWidth: 2,
          fill: true
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: {
            beginAtZero: true,
            max: 100
          }
        }
      }
    });
  }
  
  // Start initialization when DOM is ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initChart);
  } else {
    // DOM is already ready
    initChart();
  }
})();
</script>

