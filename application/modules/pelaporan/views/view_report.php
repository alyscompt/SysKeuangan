<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">
          Laporan <?php echo ucfirst($jenis); ?>
          <?php if (isset($tahun)): ?>
            - Tahun <?php echo $tahun; ?>
          <?php endif; ?>
          <?php if (isset($bulan) && isset($data['bulan_nama'])): ?>
            - <?php echo $data['bulan_nama']; ?>
          <?php endif; ?>
          <?php if (isset($triwulan) && isset($data['triwulan_nama'])): ?>
            - <?php echo $data['triwulan_nama']; ?>
          <?php endif; ?>
          <?php if (isset($data['periode'])): ?>
            - Periode <?php echo $data['periode']; ?>
          <?php endif; ?>
        </h3>
        <div class="card-tools">
          <button type="button" class="btn btn-primary btn-sm" onclick="window.print();">
            <i class="fas fa-print"></i> Cetak
          </button>
        </div>
      </div>
      <div class="card-body">
        <?php if (!empty($data['subkegiatan'])): ?>
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>No</th>
                <th>SKPD</th>
                <th>Program</th>
                <th>Kegiatan</th>
                <th>Sub Kegiatan</th>
                <th>Target</th>
                <th>Satuan</th>
                <th>Anggaran</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; ?>
              <?php foreach ($data['subkegiatan'] as $item): ?>
                <tr>
                  <td><?php echo $no++; ?></td>
                  <td><?php echo isset($item->nama_skpd) ? $item->nama_skpd : '-'; ?></td>
                  <td><?php echo isset($item->nama_program) ? $item->nama_program : '-'; ?></td>
                  <td><?php echo isset($item->nama_kegiatan) ? $item->nama_kegiatan : '-'; ?></td>
                  <td><?php echo isset($item->nama_subkegiatan) ? $item->nama_subkegiatan : '-'; ?></td>
                  <td><?php echo isset($item->target) ? number_format($item->target, 0, ',', '.') : '-'; ?></td>
                  <td><?php echo isset($item->satuan_target) ? $item->satuan_target : '-'; ?></td>
                  <td><?php echo isset($item->anggaran) ? 'Rp ' . number_format($item->anggaran, 0, ',', '.') : '-'; ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php else: ?>
          <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Tidak ada data untuk ditampilkan.
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<style>
@media print {
  .card-header .card-tools,
  .breadcrumb,
  .main-sidebar,
  .main-header,
  .content-header,
  .btn {
    display: none !important;
  }
  .card {
    border: none;
    box-shadow: none;
  }
}
</style>
