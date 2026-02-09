<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Evaluasi Kinerja</h3>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-striped datatable">
          <thead>
            <tr>
              <th>No</th>
              <th>SKPD</th>
              <th>Sub Kegiatan</th>
              <th>Capaian Fisik (%)</th>
              <th>Capaian Keuangan (%)</th>
              <th>Status</th>
              <th>Tanggal</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach($evaluasi_list as $eval): ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo $eval->nama_skpd; ?></td>
              <td><?php echo $eval->nama_subkegiatan; ?></td>
              <td><?php echo number_format($eval->capaian_fisik, 2); ?>%</td>
              <td><?php echo number_format($eval->capaian_keuangan, 2); ?>%</td>
              <td>
                <?php
                $status_class = array(
                  'hijau' => 'success',
                  'kuning' => 'warning',
                  'orange' => 'warning',
                  'merah' => 'danger',
                  'biru' => 'info'
                );
                $status_label = array(
                  'hijau' => 'Hijau',
                  'kuning' => 'Kuning',
                  'orange' => 'Orange',
                  'merah' => 'Merah',
                  'biru' => 'Biru'
                );
                ?>
                <span class="badge badge-<?php echo $status_class[$eval->status_kinerja]; ?>">
                  <?php echo $status_label[$eval->status_kinerja]; ?>
                </span>
              </td>
              <td><?php echo date('d/m/Y', strtotime($eval->created_at)); ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

