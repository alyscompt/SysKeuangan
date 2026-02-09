<div class="row">
  <div class="col-md-8 offset-md-2">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Laporan 5 Tahunan - Akhir RPJMD</h3>
      </div>
      <form action="<?php echo site_url('pelaporan/generate_lima_tahunan'); ?>" method="post" target="_blank">
        <div class="card-body">
          <div class="form-group">
            <label for="tahun_awal" class="required-field">Tahun Awal Periode (Tahun 1 dari 5 tahun)</label>
            <select class="form-control" id="tahun_awal" name="tahun_awal" required>
              <option value="">Pilih Tahun Awal</option>
              <?php 
              $current_year = date('Y');
              for ($i = $current_year; $i >= $current_year - 10; $i--) {
                echo '<option value="' . $i . '">' . $i . ' - ' . ($i + 4) . '</option>';
              }
              ?>
            </select>
            <small class="form-text text-muted">Periode 5 tahun: Tahun Awal - (Tahun Awal + 4)</small>
          </div>
          <?php if (isset($skpd_list) && !empty($skpd_list) && $this->session->userdata('role') == 'admin'): ?>
          <div class="form-group">
            <label for="skpd_id">SKPD</label>
            <select class="form-control select2" id="skpd_id" name="skpd_id">
              <option value="">Semua SKPD</option>
              <?php foreach($skpd_list as $skpd): ?>
                <option value="<?php echo $skpd->id; ?>"><?php echo $skpd->nama_skpd; ?></option>
              <?php endforeach; ?>
            </select>
            <small class="form-text text-muted">Pilih SKPD atau biarkan kosong untuk semua SKPD</small>
          </div>
          <?php endif; ?>
          <div class="form-group">
            <label for="format">Format</label>
            <select class="form-control" id="format" name="format">
              <option value="pdf" selected>PDF</option>
              <option value="excel">Excel</option>
            </select>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Generate Laporan</button>
          <a href="<?php echo site_url('pelaporan'); ?>" class="btn btn-default">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  // Initialize Select2 for SKPD dropdown if exists
  if ($('#skpd_id').length && typeof $.fn.select2 !== 'undefined') {
    $('#skpd_id').select2({
      theme: 'bootstrap-5',
      allowClear: true,
      placeholder: 'Pilih SKPD atau biarkan kosong untuk semua'
    });
  }
});
</script>
