<div class="row">
  <div class="col-md-8 offset-md-2">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Edit SKPD</h3>
      </div>
      <form action="<?php echo site_url('master/skpd/edit/'.$skpd->id); ?>" method="post" id="skpdForm">
        <div class="card-body">
          <div class="form-group">
            <label for="kode_skpd" class="required-field">Kode SKPD</label>
            <input type="text" class="form-control" id="kode_skpd" name="kode_skpd" value="<?php echo $skpd->kode_skpd; ?>" required>
          </div>
          <div class="form-group">
            <label for="nama_skpd" class="required-field">Nama SKPD</label>
            <input type="text" class="form-control" id="nama_skpd" name="nama_skpd" value="<?php echo $skpd->nama_skpd; ?>" required>
          </div>
          <div class="form-group">
            <label for="singkatan">Singkatan</label>
            <input type="text" class="form-control" id="singkatan" name="singkatan" value="<?php echo $skpd->singkatan; ?>">
          </div>
          <div class="form-group">
            <label for="kepala_skpd">Nama Kepala SKPD</label>
            <input type="text" class="form-control" id="kepala_skpd" name="kepala_skpd" value="<?php echo $skpd->kepala_skpd; ?>">
          </div>
          <div class="form-group">
            <label for="nip_kepala">NIP Kepala SKPD</label>
            <input type="text" class="form-control" id="nip_kepala" name="nip_kepala" value="<?php echo $skpd->nip_kepala; ?>">
          </div>
          <div class="form-group">
            <label for="is_active">Status</label>
            <select class="form-control" id="is_active" name="is_active">
              <option value="1" <?php echo $skpd->is_active == 1 ? 'selected' : ''; ?>>Aktif</option>
              <option value="0" <?php echo $skpd->is_active == 0 ? 'selected' : ''; ?>>Tidak Aktif</option>
            </select>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="<?php echo site_url('master/skpd'); ?>" class="btn btn-default">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
// Wait for jQuery to be loaded
(function() {
  function initForm() {
    if (typeof jQuery === 'undefined') {
      setTimeout(initForm, 100);
      return;
    }
    
    var $ = jQuery;
    var form = $('#skpdForm');
    if (form.length === 0) {
      return;
    }
    
    form.on('submit', function(e) {
      e.preventDefault();
      if (typeof submitForm !== 'undefined') {
        submitForm('skpdForm');
      } else {
        // Fallback: submit form directly if submitForm function is not available
        this.submit();
      }
    });
  }
  
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initForm);
  } else {
    initForm();
  }
})();
</script>

