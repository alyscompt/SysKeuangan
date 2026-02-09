<div class="row">
  <div class="col-md-10 offset-md-1">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Tambah Sub Kegiatan</h3>
      </div>
      <form action="<?php echo site_url('perencanaan/subkegiatan/create'); ?>" method="post" id="subkegiatanForm">
        <div class="card-body">
          <div class="form-group">
            <label for="skpd_id" class="required-field">SKPD</label>
            <select class="form-control select2" id="skpd_id" name="skpd_id" required>
              <option value="">Pilih SKPD</option>
              <?php if (isset($skpd_list)): ?>
                <?php foreach($skpd_list as $skpd): ?>
                  <option value="<?php echo $skpd->id; ?>"><?php echo $skpd->nama_skpd; ?></option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>
          <div class="form-group">
            <label for="program_id" class="required-field">Program</label>
            <select class="form-control select2" id="program_id" name="program_id" required>
              <option value="">Pilih Program (pilih SKPD terlebih dahulu)</option>
            </select>
          </div>
          <div class="form-group">
            <label for="kegiatan_id" class="required-field">Kegiatan</label>
            <select class="form-control select2" id="kegiatan_id" name="kegiatan_id" required>
              <option value="">Pilih Kegiatan (pilih Program terlebih dahulu)</option>
            </select>
          </div>
          <div class="form-group">
            <label for="kode_subkegiatan" class="required-field">Kode Sub Kegiatan</label>
            <input type="text" class="form-control" id="kode_subkegiatan" name="kode_subkegiatan" required>
          </div>
          <div class="form-group">
            <label for="nama_subkegiatan" class="required-field">Nama Sub Kegiatan</label>
            <textarea class="form-control" id="nama_subkegiatan" name="nama_subkegiatan" rows="3" required></textarea>
          </div>
          <div class="form-group">
            <label for="target_subkegiatan">Target Sub Kegiatan</label>
            <input type="number" step="0.01" class="form-control" id="target_subkegiatan" name="target_subkegiatan">
          </div>
          <div class="form-group">
            <label for="satuan_target">Satuan Target</label>
            <select class="form-control select2" id="satuan_target" name="satuan_target">
              <option value="">Pilih Satuan</option>
              <?php if (isset($satuan_list)): ?>
                <?php foreach($satuan_list as $satuan): ?>
                  <option value="<?php echo $satuan->nama_satuan; ?>"><?php echo $satuan->nama_satuan; ?></option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="<?php echo site_url('perencanaan/subkegiatan'); ?>" class="btn btn-default">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
(function() {
  function initSubkegiatanForm() {
    // Check if jQuery is available
    if (typeof jQuery === 'undefined') {
      // If jQuery not available, try again after a short delay
      setTimeout(initSubkegiatanForm, 100);
      return;
    }
    
    var $ = jQuery;
    
    $(document).ready(function() {
      // Initialize Select2 if available
      if (typeof $.fn.select2 !== 'undefined') {
        $('#skpd_id, #program_id, #kegiatan_id, #satuan_target').select2({
          theme: 'bootstrap-5',
          allowClear: true
        });
      }

      // Filter programs when SKPD changes
      $('#skpd_id').on('change', function() {
        var selectedSkpdId = $(this).val();
        var $programSelect = $('#program_id');
        var $kegiatanSelect = $('#kegiatan_id');
        
        // Clear program and kegiatan selections
        $programSelect.val('').trigger('change');
        $kegiatanSelect.val('').trigger('change');
        
        if (!selectedSkpdId) {
          // If no SKPD selected, clear program and kegiatan options
          $programSelect.empty().append('<option value="">Pilih Program (pilih SKPD terlebih dahulu)</option>');
          $kegiatanSelect.empty().append('<option value="">Pilih Kegiatan (pilih Program terlebih dahulu)</option>');
          $programSelect.trigger('change');
          $kegiatanSelect.trigger('change');
        } else {
          // Load programs via AJAX for the selected SKPD
          loadPrograms(selectedSkpdId);
        }
      });

      // Filter kegiatan when Program changes
      $('#program_id').on('change', function() {
        var selectedProgramId = $(this).val();
        var $kegiatanSelect = $('#kegiatan_id');
        
        // Clear kegiatan selection
        $kegiatanSelect.val('').trigger('change');
        
        if (!selectedProgramId) {
          // If no Program selected, clear kegiatan options
          $kegiatanSelect.empty().append('<option value="">Pilih Kegiatan (pilih Program terlebih dahulu)</option>');
          $kegiatanSelect.trigger('change');
        } else {
          // Load kegiatan via AJAX for the selected Program
          loadKegiatans(selectedProgramId);
        }
      });

      function loadPrograms(skpdId) {
        var $programSelect = $('#program_id');
        $programSelect.prop('disabled', true);
        
        $.ajax({
          url: '<?php echo site_url("perencanaan/subkegiatan/get_program_by_skpd"); ?>',
          type: 'POST',
          data: { skpd_id: skpdId },
          dataType: 'json',
          success: function(response) {
            $programSelect.empty().append('<option value="">Pilih Program</option>');
            if (response.status === 'success' && response.data && response.data.length > 0) {
              $.each(response.data, function(index, program) {
                $programSelect.append('<option value="' + program.id + '">' + program.kode_program + ' - ' + program.nama_program + '</option>');
              });
            } else {
              $programSelect.append('<option value="">Tidak ada program untuk SKPD ini</option>');
            }
            $programSelect.prop('disabled', false);
            $programSelect.trigger('change');
          },
          error: function() {
            $programSelect.empty().append('<option value="">Terjadi kesalahan saat memuat data</option>');
            $programSelect.prop('disabled', false);
            $programSelect.trigger('change');
            alert('Terjadi kesalahan saat memuat data program');
          }
        });
      }

      function loadKegiatans(programId) {
        var $kegiatanSelect = $('#kegiatan_id');
        $kegiatanSelect.prop('disabled', true);
        
        $.ajax({
          url: '<?php echo site_url("perencanaan/subkegiatan/get_kegiatan_by_program"); ?>',
          type: 'POST',
          data: { program_id: programId },
          dataType: 'json',
          success: function(response) {
            $kegiatanSelect.empty().append('<option value="">Pilih Kegiatan</option>');
            if (response.status === 'success' && response.data && response.data.length > 0) {
              $.each(response.data, function(index, kegiatan) {
                $kegiatanSelect.append('<option value="' + kegiatan.id + '">' + kegiatan.kode_kegiatan + ' - ' + kegiatan.nama_kegiatan + '</option>');
              });
            } else {
              $kegiatanSelect.append('<option value="">Tidak ada kegiatan untuk program ini</option>');
            }
            $kegiatanSelect.prop('disabled', false);
            $kegiatanSelect.trigger('change');
          },
          error: function() {
            $kegiatanSelect.empty().append('<option value="">Terjadi kesalahan saat memuat data</option>');
            $kegiatanSelect.prop('disabled', false);
            $kegiatanSelect.trigger('change');
            alert('Terjadi kesalahan saat memuat data kegiatan');
          }
        });
      }

      // Form will submit normally - controller handles both AJAX and normal submission
    });
  }
  
  // Start initialization
  initSubkegiatanForm();
})();
</script>
