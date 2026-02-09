<div class="row">
  <div class="col-md-10 offset-md-1">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Edit Jenis Program</h3>
      </div>
      <form action="<?php echo site_url('perencanaan/kemiskinan/jenis/edit/'.$jenis->id); ?>" method="post" id="jenisForm">
        <div class="card-body">
          <div class="form-group">
            <label for="nama" class="required-field">Nama Jenis</label>
            <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $jenis->nama; ?>" required>
          </div>
          <div class="form-group">
            <label for="indikator_id">Indikator</label>
            <select class="form-control select2" id="indikator_id" name="indikator_id">
              <option value="">Pilih Indikator (Opsional)</option>
              <?php if (isset($indikator_list)): ?>
                <?php foreach($indikator_list as $indikator): ?>
                  <option value="<?php echo $indikator->id; ?>" <?php echo $jenis->indikator_id == $indikator->id ? 'selected' : ''; ?>><?php echo $indikator->nama; ?></option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="<?php echo site_url('perencanaan/kemiskinan/jenis'); ?>" class="btn btn-default">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  if (typeof $.fn.select2 !== 'undefined') {
    $('#indikator_id').select2({
      theme: 'bootstrap-5',
      placeholder: 'Pilih Indikator (Opsional)',
      allowClear: true
    });
  }
  
  $('#jenisForm').on('submit', function(e) {
    e.preventDefault();
    if (typeof submitForm !== 'undefined') {
      submitForm('jenisForm');
    } else {
      this.submit();
    }
  });
});
</script>
