<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Rekomendasi & Tindak Lanjut</h3>
        <div class="card-tools">
          <a href="<?php echo site_url('rekomendasi/create'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Rekomendasi
          </a>
        </div>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-striped datatable">
          <thead>
            <tr>
              <th>No</th>
              <th>Judul</th>
              <th>SKPD</th>
              <th>Jenis</th>
              <th>Status</th>
              <th>Tanggal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach($rekomendasi_list as $rek): ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo $rek->judul_rekomendasi; ?></td>
              <td><?php echo $rek->nama_skpd; ?></td>
              <td><?php echo ucfirst($rek->jenis); ?></td>
              <td>
                <?php
                $status_class = array(
                  'draft' => 'secondary',
                  'diajukan' => 'info',
                  'disetujui' => 'success',
                  'ditolak' => 'danger'
                );
                ?>
                <span class="badge badge-<?php echo $status_class[$rek->status]; ?>">
                  <?php echo ucfirst($rek->status); ?>
                </span>
              </td>
              <td><?php echo date('d/m/Y', strtotime($rek->created_at)); ?></td>
              <td>
                <a href="<?php echo site_url('rekomendasi/detail/'.$rek->id); ?>" class="btn btn-sm btn-info">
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

