<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data RKPD</h3>
        <div class="card-tools">
          <a href="<?php echo site_url('perencanaan/rkpd/create'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah RKPD
          </a>
        </div>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-striped datatable">
          <thead>
            <tr>
              <th>No</th>
              <th>Tahun</th>
              <th>Kode</th>
              <th>Sub Kegiatan</th>
              <th>Pagu Anggaran</th>
              <th>Tipe</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach($rkpd_list as $rkpd): ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo $rkpd->tahun; ?></td>
              <td><?php echo $rkpd->kode_subkegiatan; ?></td>
              <td><?php echo $rkpd->nama_subkegiatan; ?></td>
              <td>Rp <?php echo number_format($rkpd->pagu_anggaran, 0, ',', '.'); ?></td>
              <td>
                <span class="badge badge-<?php echo $rkpd->tipe == 'induk' ? 'primary' : 'warning'; ?>">
                  <?php echo ucfirst($rkpd->tipe); ?>
                </span>
              </td>
              <td>
                <?php
                $status_class = array(
                  'draft' => 'secondary',
                  'disetujui' => 'success',
                  'ditolak' => 'danger'
                );
                ?>
                <span class="badge badge-<?php echo $status_class[$rkpd->status]; ?>">
                  <?php echo ucfirst($rkpd->status); ?>
                </span>
              </td>
              <td>
                <a href="<?php echo site_url('perencanaan/rkpd/edit/'.$rkpd->id); ?>" class="btn btn-sm btn-warning">
                  <i class="fas fa-edit"></i>
                </a>
                <a href="javascript:void(0)" onclick="confirmDelete('<?php echo site_url('perencanaan/rkpd/delete/'.$rkpd->id); ?>')" class="btn btn-sm btn-danger">
                  <i class="fas fa-trash"></i>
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

