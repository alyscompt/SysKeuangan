<div class="row">
  <div class="col-md-10 offset-md-1">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Edit Kegiatan</h3>
      </div>
      <form action="<?php echo site_url('perencanaan/kegiatan/edit/'.$kegiatan->id); ?>" method="post" id="kegiatanForm">
        <div class="card-body">
          <div class="form-group">
            <label for="skpd_id" class="required-field">SKPD</label>
            <select class="form-control select2" id="skpd_id" name="skpd_id" required>
              <option value="">Pilih SKPD</option>
              <?php if (isset($skpd_list)): ?>
                <?php foreach($skpd_list as $skpd): ?>
                  <option value="<?php echo $skpd->id; ?>" <?php echo (isset($current_skpd_id) && $current_skpd_id == $skpd->id) ? 'selected' : ''; ?>>
                    <?php echo $skpd->nama_skpd; ?>
                  </option>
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
            <label for="kode_kegiatan" class="required-field">Kode Kegiatan</label>
            <input type="text" class="form-control" id="kode_kegiatan" name="kode_kegiatan" value="<?php echo $kegiatan->kode_kegiatan; ?>" required>
          </div>
          <div class="form-group">
            <label for="nama_kegiatan" class="required-field">Nama Kegiatan</label>
            <textarea class="form-control" id="nama_kegiatan" name="nama_kegiatan" rows="3" required><?php echo $kegiatan->nama_kegiatan; ?></textarea>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="<?php echo site_url('perencanaan/kegiatan'); ?>" class="btn btn-default">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
(function() {
  function initKegiatanEditForm() {
    // Check if jQuery is available
    if (typeof jQuery === 'undefined') {
      // If jQuery not available, try again after a short delay
      setTimeout(initKegiatanEditForm, 100);
      return;
    }
    
    var $ = jQuery;
    var currentProgramId = <?php echo $kegiatan->program_id; ?>;
    var currentSkpdId = <?php echo isset($current_skpd_id) ? $current_skpd_id : 'null'; ?>;
    
    $(document).ready(function() {
      // Initialize Select2 if available
      if (typeof $.fn.select2 !== 'undefined') {
        $('#skpd_id, #program_id').select2({
          theme: 'bootstrap-5'
        });
      }

      // Load programs for the current SKPD on page load
      if (currentSkpdId) {
        loadPrograms(currentSkpdId, currentProgramId);
      }

      // Filter programs when SKPD changes
      $('#skpd_id').on('change', function() {
        var selectedSkpdId = $(this).val();
        var $programSelect = $('#program_id');
        
        // Clear current selection
        $programSelect.val('').trigger('change');
        
        if (!selectedSkpdId) {
          // If no SKPD selected, clear program options
          $programSelect.empty().append('<option value="">Pilih Program (pilih SKPD terlebih dahulu)</option>');
          $programSelect.trigger('change');
        } else {
          // Load programs via AJAX for the selected SKPD
          loadPrograms(selectedSkpdId, null);
        }
      });

      function loadPrograms(skpdId, selectedProgramId) {
        var $programSelect = $('#program_id');
        $programSelect.prop('disabled', true);
        
        $.ajax({
          url: '<?php echo site_url("perencanaan/kegiatan/get_program_by_skpd"); ?>',
          type: 'POST',
          data: { skpd_id: skpdId },
          dataType: 'json',
          success: function(response) {
            $programSelect.empty().append('<option value="">Pilih Program</option>');
            if (response.status === 'success' && response.data && response.data.length > 0) {
              $.each(response.data, function(index, program) {
                var selected = (selectedProgramId && program.id == selectedProgramId) ? 'selected' : '';
                $programSelect.append('<option value="' + program.id + '" ' + selected + '>' + program.kode_program + ' - ' + program.nama_program + '</option>');
              });
            } else {
              $programSelect.append('<option value="">Tidak ada program untuk SKPD ini</option>');
            }
            $programSelect.prop('disabled', false);
            // Trigger change to update Select2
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

      // Form will submit normally - controller handles both AJAX and normal submission
    });
  }
  
  // Start initialization
  initKegiatanEditForm();
})();
</script>
