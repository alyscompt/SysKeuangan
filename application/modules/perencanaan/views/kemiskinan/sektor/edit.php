<div class="row">
  <div class="col-md-10 offset-md-1">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Edit Sektor Program</h3>
      </div>
      <form action="<?php echo site_url('perencanaan/kemiskinan/sektor/edit/'.$sektor->id); ?>" method="post" id="sektorForm">
        <div class="card-body">
          <div class="form-group">
            <label for="nama" class="required-field">Nama Sektor</label>
            <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $sektor->nama; ?>" required>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="<?php echo site_url('perencanaan/kemiskinan/sektor'); ?>" class="btn btn-default">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  $('#sektorForm').on('submit', function(e) {
    e.preventDefault();
    if (typeof submitForm !== 'undefined') {
      submitForm('sektorForm');
    } else {
      this.submit();
    }
  });
});
</script>
