<div class="row">
  <div class="col-md-10 offset-md-1">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Tambah Indikator Isian</h3>
      </div>
      <form action="<?php echo site_url('perencanaan/kemiskinan/indikator_isian/create'); ?>" method="post" id="indikatorIsianForm">
        <div class="card-body">
          <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> <strong>Informasi:</strong> Satu indikator dapat memiliki lebih dari satu isian. Anda dapat menambahkan isian baru untuk indikator yang sama.
          </div>
          <div class="form-group">
            <label for="indikator_id" class="required-field">Indikator</label>
            <select class="form-control select2" id="indikator_id" name="indikator_id" required>
              <option value="">Pilih Indikator</option>
              <?php if (isset($indikator_list)): ?>
                <?php foreach($indikator_list as $indikator): ?>
                  <option value="<?php echo $indikator->id; ?>"><?php echo $indikator->nama; ?></option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
            <small class="form-text text-muted">Pilih indikator yang akan ditambahkan isiannya</small>
          </div>
          <div class="form-group" id="existing-isian-container" style="display: none;">
            <label>Isian yang Sudah Ada untuk Indikator Ini:</label>
            <div class="alert alert-light" id="existing-isian-list" style="max-height: 150px; overflow-y: auto; margin-bottom: 0;">
              <p class="text-muted mb-0">Pilih indikator terlebih dahulu</p>
            </div>
          </div>
          <div class="form-group">
            <label for="nama" class="required-field">Nama Isian</label>
            <input type="text" class="form-control" id="nama" name="nama" required>
            <small class="form-text text-muted">Masukkan nama isian baru untuk indikator yang dipilih</small>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="<?php echo site_url('perencanaan/kemiskinan/indikator_isian'); ?>" class="btn btn-default">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  var existingIsian = <?php echo json_encode(isset($existing_isian) ? $existing_isian : array()); ?>;
  
  if (typeof $.fn.select2 !== 'undefined') {
    $('#indikator_id').select2({
      theme: 'bootstrap-5',
      placeholder: 'Pilih Indikator',
      allowClear: true
    });
  }
  
  // Show existing isian when indikator is selected
  $('#indikator_id').on('change', function() {
    var indikatorId = $(this).val();
    var container = $('#existing-isian-container');
    var list = $('#existing-isian-list');
    
    if (indikatorId && existingIsian[indikatorId] && existingIsian[indikatorId].length > 0) {
      var html = '<ul class="mb-0" style="padding-left: 20px;">';
      existingIsian[indikatorId].forEach(function(isian) {
        html += '<li>' + escapeHtml(isian.nama) + '</li>';
      });
      html += '</ul>';
      list.html(html);
      container.slideDown();
    } else {
      if (indikatorId) {
        list.html('<p class="text-muted mb-0">Belum ada isian untuk indikator ini</p>');
        container.slideDown();
      } else {
        container.slideUp();
        list.html('<p class="text-muted mb-0">Pilih indikator terlebih dahulu</p>');
      }
    }
  });
  
  // Trigger change on page load if indikator is already selected
  if ($('#indikator_id').val()) {
    $('#indikator_id').trigger('change');
  }
  
  function escapeHtml(text) {
    var map = {
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, function(m) { return map[m]; });
  }
  
  $('#indikatorIsianForm').on('submit', function(e) {
    e.preventDefault();
    if (typeof submitForm !== 'undefined') {
      submitForm('indikatorIsianForm');
    } else {
      this.submit();
    }
  });
});
</script>
