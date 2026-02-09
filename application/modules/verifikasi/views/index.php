<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Verifikasi</h3>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-striped datatable">
          <thead>
            <tr>
              <th>No</th>
              <th>Sub Kegiatan</th>
              <th>SKPD</th>
              <th>Periode</th>
              <th>Status Verifikasi</th>
              <th>Tanggal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach($verifikasi_list as $verifikasi): ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo $verifikasi->nama_subkegiatan; ?></td>
              <td><?php echo $verifikasi->nama_skpd; ?></td>
              <td><?php echo ucfirst($verifikasi->periode); ?></td>
              <td>
                <?php
                $status_class = array(
                  'belum' => 'secondary',
                  'sedang' => 'warning',
                  'lengkap' => 'success',
                  'tidak_lengkap' => 'danger',
                  'dikembalikan' => 'danger'
                );
                $status_label = array(
                  'belum' => 'Belum',
                  'sedang' => 'Sedang',
                  'lengkap' => 'Lengkap',
                  'tidak_lengkap' => 'Tidak Lengkap',
                  'dikembalikan' => 'Dikembalikan'
                );
                ?>
                <span class="badge badge-<?php echo $status_class[$verifikasi->status_verifikasi]; ?>">
                  <?php echo $status_label[$verifikasi->status_verifikasi]; ?>
                </span>
              </td>
              <td><?php echo date('d/m/Y', strtotime($verifikasi->created_at)); ?></td>
              <td>
                <a href="<?php echo site_url('verifikasi/verify/'.$verifikasi->id); ?>" class="btn btn-sm btn-primary">
                  <i class="fas fa-check"></i> Verifikasi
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

