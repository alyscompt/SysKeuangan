<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Renja PD</h3>
        <div class="card-tools">
          <a href="<?php echo site_url('perencanaan/renja/create'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Renja
          </a>
        </div>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-striped datatable">
          <thead>
            <tr>
              <th>No</th>
              <th>Tahun</th>
              <th>SKPD</th>
              <th>Kode</th>
              <th>Sub Kegiatan</th>
              <th>Pagu Anggaran</th>
              <th>Tipe</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach($renja_list as $renja): ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo $renja->tahun; ?></td>
              <td><?php echo $renja->nama_skpd; ?></td>
              <td><?php echo $renja->kode_subkegiatan; ?></td>
              <td><?php echo $renja->nama_subkegiatan; ?></td>
              <td>Rp <?php echo number_format($renja->pagu_anggaran, 0, ',', '.'); ?></td>
              <td>
                <span class="badge badge-<?php echo $renja->tipe == 'induk' ? 'primary' : 'warning'; ?>">
                  <?php echo ucfirst($renja->tipe); ?>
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
                <span class="badge badge-<?php echo $status_class[$renja->status]; ?>">
                  <?php echo ucfirst($renja->status); ?>
                </span>
              </td>
              <td>
                <a href="<?php echo site_url('perencanaan/renja/edit/'.$renja->id); ?>" class="btn btn-sm btn-warning">
                  <i class="fas fa-edit"></i>
                </a>
                <a href="javascript:void(0)" onclick="confirmDelete('<?php echo site_url('perencanaan/renja/delete/'.$renja->id); ?>')" class="btn btn-sm btn-danger">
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

