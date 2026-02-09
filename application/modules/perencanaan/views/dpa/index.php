<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data DPA PD</h3>
        <div class="card-tools">
          <a href="<?php echo site_url('perencanaan/dpa/create'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah DPA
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
            <?php $no = 1; foreach($dpa_list as $dpa): ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo $dpa->tahun; ?></td>
              <td><?php echo $dpa->nama_skpd; ?></td>
              <td><?php echo $dpa->kode_subkegiatan; ?></td>
              <td><?php echo $dpa->nama_subkegiatan; ?></td>
              <td>Rp <?php echo number_format($dpa->pagu_anggaran, 0, ',', '.'); ?></td>
              <td>
                <span class="badge badge-<?php echo $dpa->tipe == 'induk' ? 'primary' : 'warning'; ?>">
                  <?php echo ucfirst($dpa->tipe); ?>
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
                <span class="badge badge-<?php echo $status_class[$dpa->status]; ?>">
                  <?php echo ucfirst($dpa->status); ?>
                </span>
              </td>
              <td>
                <a href="<?php echo site_url('perencanaan/dpa/edit/'.$dpa->id); ?>" class="btn btn-sm btn-warning">
                  <i class="fas fa-edit"></i>
                </a>
                <a href="javascript:void(0)" onclick="confirmDelete('<?php echo site_url('perencanaan/dpa/delete/'.$dpa->id); ?>')" class="btn btn-sm btn-danger">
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

