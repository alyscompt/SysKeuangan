<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Renstra SKPD</h3>
        <div class="card-tools">
          <a href="<?php echo site_url('perencanaan/renstra/create'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Renstra
          </a>
        </div>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-striped datatable">
          <thead>
            <tr>
              <th>No</th>
              <th>SKPD</th>
              <th>Periode</th>
              <th>Tujuan</th>
              <th>Sasaran</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach($renstra_list as $renstra): ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo $renstra->nama_skpd; ?></td>
              <td><?php echo $renstra->tahun_awal; ?> - <?php echo $renstra->tahun_akhir; ?></td>
              <td><?php echo substr($renstra->tujuan, 0, 50); ?>...</td>
              <td><?php echo substr($renstra->sasaran, 0, 50); ?>...</td>
              <td>
                <a href="<?php echo site_url('perencanaan/renstra/edit/'.$renstra->id); ?>" class="btn btn-sm btn-warning">
                  <i class="fas fa-edit"></i>
                </a>
                <a href="javascript:void(0)" onclick="confirmDelete('<?php echo site_url('perencanaan/renstra/delete/'.$renstra->id); ?>')" class="btn btn-sm btn-danger">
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

