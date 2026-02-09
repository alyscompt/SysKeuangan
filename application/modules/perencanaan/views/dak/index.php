<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data DAK</h3>
        <div class="card-tools">
          <a href="<?php echo site_url('perencanaan/dak/create'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah DAK
          </a>
        </div>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-striped datatable">
          <thead>
            <tr>
              <th>No</th>
              <th>Tahun</th>
              <th>Kode DAK</th>
              <th>Nama DAK</th>
              <th>Jenis</th>
              <th>SKPD</th>
              <th>Pagu Anggaran</th>
              <th>Lokasi</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach($dak_list as $dak): ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo $dak->tahun; ?></td>
              <td><?php echo $dak->kode_dak; ?></td>
              <td><?php echo $dak->nama_dak; ?></td>
              <td>
                <span class="badge badge-<?php echo $dak->jenis == 'fisik' ? 'primary' : 'info'; ?>">
                  <?php echo ucfirst($dak->jenis); ?>
                </span>
              </td>
              <td><?php echo $dak->nama_skpd; ?></td>
              <td>Rp <?php echo number_format($dak->pagu_anggaran, 0, ',', '.'); ?></td>
              <td><?php echo $dak->lokasi; ?></td>
              <td>
                <a href="<?php echo site_url('perencanaan/dak/edit/'.$dak->id); ?>" class="btn btn-sm btn-warning">
                  <i class="fas fa-edit"></i>
                </a>
                <a href="javascript:void(0)" onclick="confirmDelete('<?php echo site_url('perencanaan/dak/delete/'.$dak->id); ?>')" class="btn btn-sm btn-danger">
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

