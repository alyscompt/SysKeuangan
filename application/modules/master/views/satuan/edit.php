<div class="row">
  <div class="col-md-8 offset-md-2">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Edit Satuan</h3>
      </div>
      <form action="<?php echo site_url('master/satuan/edit/'.$satuan->id); ?>" method="post" id="satuanForm">
        <div class="card-body">
          <div class="form-group">
            <label for="kode_satuan">Kode Satuan</label>
            <input type="text" class="form-control" id="kode_satuan" name="kode_satuan" value="<?php echo isset($satuan->kode_satuan) ? $satuan->kode_satuan : ''; ?>" placeholder="Masukkan kode satuan (opsional)">
          </div>
          <div class="form-group">
            <label for="nama_satuan" class="required-field">Nama Satuan</label>
            <input type="text" class="form-control" id="nama_satuan" name="nama_satuan" value="<?php echo $satuan->nama_satuan; ?>" placeholder="Masukkan nama satuan" required>
          </div>
          <div class="form-group">
            <label for="is_active">Status</label>
            <select class="form-control" id="is_active" name="is_active">
              <option value="1" <?php echo $satuan->is_active == 1 ? 'selected' : ''; ?>>Aktif</option>
              <option value="0" <?php echo $satuan->is_active == 0 ? 'selected' : ''; ?>>Tidak Aktif</option>
            </select>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="<?php echo site_url('master/satuan'); ?>" class="btn btn-default">Batal</a>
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
    var form = $('#satuanForm');
    if (form.length === 0) {
      return;
    }
    
    form.on('submit', function(e) {
      e.preventDefault();
      if (typeof submitForm !== 'undefined') {
        submitForm('satuanForm');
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
