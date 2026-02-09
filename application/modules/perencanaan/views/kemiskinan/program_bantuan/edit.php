<div class="row">
  <div class="col-md-10 offset-md-1">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Edit Program Bantuan</h3>
      </div>
      <form action="<?php echo site_url('perencanaan/kemiskinan/program_bantuan/edit/'.$program->id); ?>" method="post" id="programBantuanForm">
        <div class="card-body">
          <?php if (isset($skpd_list)): ?>
          <div class="form-group">
            <label for="unit" class="required-field">Unit/SKPD</label>
            <select class="form-control select2" id="unit" name="unit" required>
              <option value="">Pilih Unit/SKPD</option>
              <?php foreach($skpd_list as $skpd): ?>
                <option value="<?php echo $skpd->nama_skpd; ?>" <?php echo $program->unit == $skpd->nama_skpd ? 'selected' : ''; ?>><?php echo $skpd->nama_skpd; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <?php endif; ?>
          <div class="form-group">
            <label for="nama" class="required-field">Nama Program</label>
            <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $program->nama; ?>" required>
          </div>
          <div class="form-group">
            <label for="sektor_id">Sektor</label>
            <select class="form-control select2" id="sektor_id" name="sektor_id">
              <option value="">Pilih Sektor</option>
              <?php if (isset($sektor_list)): ?>
                <?php foreach($sektor_list as $sektor): ?>
                  <option value="<?php echo $sektor->id; ?>" <?php echo $program->sektor_id == $sektor->id ? 'selected' : ''; ?>><?php echo $sektor->nama; ?></option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>
          <div class="form-group">
            <label for="jenis_id">Jenis Program</label>
            <select class="form-control select2" id="jenis_id" name="jenis_id">
              <option value="">Pilih Jenis Program</option>
              <?php if (isset($jenis_list)): ?>
                <?php foreach($jenis_list as $jenis): ?>
                  <option value="<?php echo $jenis->id; ?>" <?php echo $program->jenis_id == $jenis->id ? 'selected' : ''; ?>><?php echo $jenis->nama; ?></option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>
          <div class="form-group">
            <label for="kode_dpa_program">Kode DPA Program</label>
            <input type="text" class="form-control" id="kode_dpa_program" name="kode_dpa_program" value="<?php echo $program->kode_dpa_program; ?>">
          </div>
          <div class="form-group">
            <label for="nama_dpa_program">Nama DPA Program</label>
            <textarea class="form-control" id="nama_dpa_program" name="nama_dpa_program" rows="3"><?php echo $program->nama_dpa_program; ?></textarea>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="<?php echo site_url('perencanaan/kemiskinan/program_bantuan'); ?>" class="btn btn-default">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  if (typeof $.fn.select2 !== 'undefined') {
    $('#sektor_id, #jenis_id, #unit').select2({
      theme: 'bootstrap-5',
      placeholder: 'Pilih...',
      allowClear: true
    });
  }
  
  $('#programBantuanForm').on('submit', function(e) {
    e.preventDefault();
    submitForm('programBantuanForm');
  });
});
</script>
