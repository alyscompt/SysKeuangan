<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data RPJMD</h3>
        <div class="card-tools">
          <a href="<?php echo site_url('perencanaan/rpjmd/create'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah RPJMD
          </a>
        </div>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>No</th>
              <th>Periode</th>
              <th>Tujuan</th>
              <th>Sasaran</th>
              <th>Indikator</th>
              <th>Target</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach($rpjmd_list as $rpjmd): ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo $rpjmd->tahun_awal; ?> - <?php echo $rpjmd->tahun_akhir; ?></td>
              <td><?php echo substr($rpjmd->tujuan, 0, 50); ?>...</td>
              <td><?php echo substr($rpjmd->sasaran, 0, 50); ?>...</td>
              <td><?php echo $rpjmd->indikator_sasaran; ?></td>
              <td><?php echo $rpjmd->target_sasaran . ' ' . $rpjmd->satuan_target; ?></td>
              <td>
                <a href="<?php echo site_url('perencanaan/rpjmd/edit/'.$rpjmd->id); ?>" class="btn btn-sm btn-warning">
                  <i class="fas fa-edit"></i>
                </a>
                <a href="javascript:void(0)" onclick="confirmDelete('<?php echo site_url('perencanaan/rpjmd/delete/'.$rpjmd->id); ?>')" class="btn btn-sm btn-danger">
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

