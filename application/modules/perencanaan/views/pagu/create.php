<div class="row">
  <div class="col-md-10 offset-md-1">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Tambah Pagu Anggaran</h3>
      </div>
      <form action="<?php echo site_url('perencanaan/pagu/create'); ?>" method="post" id="paguForm">
        <div class="card-body">
          <div class="form-group">
            <label for="tahun" class="required-field">Tahun</label>
            <input type="number" class="form-control" id="tahun" name="tahun" value="<?php echo date('Y'); ?>" required>
          </div>
          <div class="form-group">
            <label for="subkegiatan_id" class="required-field">Sub Kegiatan</label>
            <select class="form-control select2" id="subkegiatan_id" name="subkegiatan_id" required>
              <option value="">Pilih Sub Kegiatan</option>
              <?php foreach($subkegiatan_list as $sub): ?>
                <option value="<?php echo $sub->id; ?>">
                  <?php echo $sub->kode_subkegiatan . ' - ' . $sub->nama_subkegiatan; ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label for="periode" class="required-field">Periode</label>
            <select class="form-control" id="periode" name="periode" required>
              <option value="bulanan">Bulanan</option>
              <option value="triwulanan">Triwulanan</option>
              <option value="tahunan">Tahunan</option>
            </select>
          </div>
          <div class="form-group" id="bulanField" style="display:none;">
            <label for="bulan">Bulan</label>
            <select class="form-control" id="bulan" name="bulan">
              <option value="">Pilih Bulan</option>
              <?php for($i=1; $i<=12; $i++): ?>
                <option value="<?php echo $i; ?>"><?php echo date('F', mktime(0,0,0,$i,1)); ?></option>
              <?php endfor; ?>
            </select>
          </div>
          <div class="form-group" id="triwulanField" style="display:none;">
            <label for="triwulan">Triwulan</label>
            <select class="form-control" id="triwulan" name="triwulan">
              <option value="">Pilih Triwulan</option>
              <option value="1">Triwulan I</option>
              <option value="2">Triwulan II</option>
              <option value="3">Triwulan III</option>
              <option value="4">Triwulan IV</option>
            </select>
          </div>
          <div class="form-group">
            <label for="pagu_anggaran" class="required-field">Pagu Anggaran (Rp)</label>
            <input type="number" step="0.01" class="form-control" id="pagu_anggaran" name="pagu_anggaran" required>
          </div>
          <div class="form-group">
            <label for="jenis" class="required-field">Jenis</label>
            <select class="form-control" id="jenis" name="jenis" required>
              <option value="pemkab">Pemkab</option>
              <option value="skpd">SKPD</option>
            </select>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="<?php echo site_url('perencanaan/pagu'); ?>" class="btn btn-default">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  $('#periode').on('change', function() {
    if ($(this).val() == 'bulanan') {
      $('#bulanField').show();
      $('#triwulanField').hide();
      $('#bulan').prop('required', true);
      $('#triwulan').prop('required', false);
    } else if ($(this).val() == 'triwulanan') {
      $('#bulanField').hide();
      $('#triwulanField').show();
      $('#bulan').prop('required', false);
      $('#triwulan').prop('required', true);
    } else {
      $('#bulanField').hide();
      $('#triwulanField').hide();
      $('#bulan').prop('required', false);
      $('#triwulan').prop('required', false);
    }
  });

  $('#paguForm').on('submit', function(e) {
    e.preventDefault();
    submitForm('paguForm');
  });
});
</script>

