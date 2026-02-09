<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Monitoring Realisasi</h3>
        <div class="card-tools">
          <a href="<?php echo site_url('monitoring/realisasi_fisik'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Input Realisasi Fisik
          </a>
          <a href="<?php echo site_url('monitoring/realisasi_keuangan'); ?>" class="btn btn-success btn-sm">
            <i class="fas fa-plus"></i> Input Realisasi Keuangan
          </a>
        </div>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-striped datatable">
          <thead>
            <tr>
              <th>No</th>
              <th>Sub Kegiatan</th>
              <th>SKPD</th>
              <th>Periode</th>
              <th>Realisasi Fisik (%)</th>
              <th>Capaian Fisik (%)</th>
              <th>Tanggal Laporan</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach($realisasi_list as $realisasi): ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo $realisasi->nama_subkegiatan; ?></td>
              <td><?php echo $realisasi->nama_skpd; ?></td>
              <td><?php echo ucfirst($realisasi->periode); ?></td>
              <td><?php echo number_format($realisasi->realisasi_fisik, 2); ?>%</td>
              <td><?php echo number_format($realisasi->capaian_fisik, 2); ?>%</td>
              <td><?php echo date('d/m/Y', strtotime($realisasi->tanggal_laporan)); ?></td>
              <td>
                <?php
                $status_class = array(
                  'draft' => 'secondary',
                  'diajukan' => 'info',
                  'diverifikasi' => 'warning',
                  'dikembalikan' => 'danger',
                  'disetujui' => 'success'
                );
                $status_label = array(
                  'draft' => 'Draft',
                  'diajukan' => 'Diajukan',
                  'diverifikasi' => 'Diverifikasi',
                  'dikembalikan' => 'Dikembalikan',
                  'disetujui' => 'Disetujui'
                );
                ?>
                <span class="badge badge-<?php echo $status_class[$realisasi->status]; ?>">
                  <?php echo $status_label[$realisasi->status]; ?>
                </span>
              </td>
              <td>
                <a href="<?php echo site_url('monitoring/detail/'.$realisasi->id); ?>" class="btn btn-sm btn-info">
                  <i class="fas fa-eye"></i>
                </a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

