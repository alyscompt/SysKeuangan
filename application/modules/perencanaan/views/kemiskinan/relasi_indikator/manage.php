<div class="row">
  <div class="col-md-10 offset-md-1">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Manage Relasi Indikator - <?php echo $program->nama; ?></h3>
      </div>
      <form action="<?php echo site_url('perencanaan/kemiskinan/relasi_indikator/manage/'.$program->id); ?>" method="post" id="manageRelasiForm">
        <div class="card-body">
          <div class="form-group">
            <label>Pilih Indikator yang terkait dengan program ini:</label>
            <div class="checkbox-list" style="max-height: 400px; overflow-y: auto; border: 1px solid #ddd; padding: 15px; border-radius: 4px;">
              <?php if (isset($indikator_list) && !empty($indikator_list)): ?>
                <?php foreach($indikator_list as $indikator): ?>
                  <div class="checkbox">
                    <label>
                      <input type="checkbox" name="indikator_ids[]" value="<?php echo $indikator->id; ?>" 
                             <?php echo (isset($selected_indikator_ids) && in_array($indikator->id, $selected_indikator_ids)) ? 'checked' : ''; ?>>
                      <?php echo $indikator->nama; ?>
                    </label>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <p class="text-muted">Tidak ada indikator tersedia. <a href="<?php echo site_url('perencanaan/kemiskinan/indikator/create'); ?>">Tambah Indikator</a></p>
              <?php endif; ?>
            </div>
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
  $('#manageRelasiForm').on('submit', function(e) {
    e.preventDefault();
    if (typeof submitForm !== 'undefined') {
      submitForm('manageRelasiForm');
    } else {
      this.submit();
    }
  });
});
</script>
