<div class="row">
  <div class="col-md-10 offset-md-1">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Import Excel dari SIPD</h3>
      </div>
      <form action="<?php echo site_url('integrasi/import_excel'); ?>" method="post" enctype="multipart/form-data" id="importExcelForm">
        <div class="card-body">
          <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> 
            <strong>Petunjuk:</strong> 
            <ul class="mb-0 mt-2">
              <li>File yang diupload harus berformat .xlsx atau .xls</li>
              <li>Ukuran maksimal file adalah 5 MB</li>
              <li>Pastikan format file sesuai dengan template yang telah ditentukan</li>
            </ul>
          </div>
          
          <div class="form-group">
            <label for="file_excel" class="required-field">Pilih File Excel</label>
            <input type="file" class="form-control" id="file_excel" name="file_excel" accept=".xlsx,.xls" required>
            <small class="form-text text-muted">Format yang didukung: .xlsx, .xls (Max: 5MB)</small>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-upload"></i> Upload & Import
          </button>
          <a href="<?php echo site_url('integrasi'); ?>" class="btn btn-default">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
// Using vanilla JavaScript to avoid jQuery dependency (script runs before jQuery is loaded)
(function() {
  var form = document.getElementById('importExcelForm');
  var fileInput = document.getElementById('file_excel');
  
  if (form && fileInput) {
    form.addEventListener('submit', function(e) {
      if (fileInput.files.length === 0) {
        e.preventDefault();
        alert('Silakan pilih file yang akan diupload');
        return false;
      }
      
      var fileSize = fileInput.files[0].size / 1024 / 1024; // Size in MB
      if (fileSize > 5) {
        e.preventDefault();
        alert('Ukuran file melebihi batas maksimal 5 MB');
        return false;
      }
    });
  }
})();
</script>

