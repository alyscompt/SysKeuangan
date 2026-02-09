<div class="row">
  <div class="col-md-10 offset-md-1">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Edit Program</h3>
      </div>
      <form action="<?php echo site_url('perencanaan/program/edit/'.$program->id); ?>" method="post" id="programForm">
        <div class="card-body">
          <?php if (isset($skpd_list)): ?>
          <div class="form-group">
            <label for="skpd_id" class="required-field">SKPD</label>
            <select class="form-control select2" id="skpd_id" name="skpd_id" required>
              <option value="">Pilih SKPD</option>
              <?php foreach($skpd_list as $skpd): ?>
                <option value="<?php echo $skpd->id; ?>" <?php echo $program->skpd_id == $skpd->id ? 'selected' : ''; ?>><?php echo $skpd->nama_skpd; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <?php endif; ?>
          <div class="form-group">
            <label for="kode_program" class="required-field">Kode Program</label>
            <input type="text" class="form-control" id="kode_program" name="kode_program" value="<?php echo $program->kode_program; ?>" required>
          </div>
          <div class="form-group">
            <label for="nama_program" class="required-field">Nama Program</label>
            <textarea class="form-control" id="nama_program" name="nama_program" rows="3" required><?php echo $program->nama_program; ?></textarea>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="<?php echo site_url('perencanaan/program'); ?>" class="btn btn-default">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  $('#programForm').on('submit', function(e) {
    e.preventDefault();
    submitForm('programForm');
  });
});
</script>
