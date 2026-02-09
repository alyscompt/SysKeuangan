<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Pagu Anggaran</h3>
        <div class="card-tools">
          <a href="<?php echo site_url('perencanaan/pagu/create'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Pagu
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
              <th>Periode</th>
              <th>Bulan/Triwulan</th>
              <th>Pagu Anggaran</th>
              <th>Jenis</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach($pagu_list as $pagu): ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo $pagu->tahun; ?></td>
              <td><?php echo $pagu->kode_subkegiatan; ?></td>
              <td><?php echo $pagu->nama_subkegiatan; ?></td>
              <td>
                <span class="badge badge-info"><?php echo ucfirst($pagu->periode); ?></span>
              </td>
              <td>
                <?php
                if ($pagu->periode == 'bulanan' && $pagu->bulan) {
                  echo date('F', mktime(0, 0, 0, $pagu->bulan, 1));
                } elseif ($pagu->periode == 'triwulanan' && $pagu->triwulan) {
                  echo 'Triwulan ' . $pagu->triwulan;
                } else {
                  echo '-';
                }
                ?>
              </td>
              <td>Rp <?php echo number_format($pagu->pagu_anggaran, 0, ',', '.'); ?></td>
              <td>
                <span class="badge badge-<?php echo $pagu->jenis == 'pemkab' ? 'primary' : 'success'; ?>">
                  <?php echo strtoupper($pagu->jenis); ?>
                </span>
              </td>
              <td>
                <a href="<?php echo site_url('perencanaan/pagu/edit/'.$pagu->id); ?>" class="btn btn-sm btn-warning">
                  <i class="fas fa-edit"></i>
                </a>
                <a href="javascript:void(0)" onclick="confirmDelete('<?php echo site_url('perencanaan/pagu/delete/'.$pagu->id); ?>')" class="btn btn-sm btn-danger">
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

