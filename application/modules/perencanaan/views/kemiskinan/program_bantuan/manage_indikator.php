<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">
          <?php 
          $total_indikator = isset($indikator_list) ? count($indikator_list) : 0;
          echo $total_indikator . ' Data Relasi Bantuan dan Indikator';
          ?>
        </h3>
        <div class="card-tools">
          <small class="text-muted">Program: <strong><?php echo $program->nama; ?></strong></small>
        </div>
      </div>
      <form action="<?php echo site_url('perencanaan/kemiskinan/program_bantuan/manage_indikator/'.$program->id); ?>" method="post" id="manageIndikatorForm">
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered table-striped">
              <thead class="thead-light">
                <tr>
                  <th style="width: 50px; text-align: center;">NO</th>
                  <th style="width: 120px;">KODE INDIKATOR</th>
                  <th>INDIKATOR</th>
                  <th>ISIAN INDIKATOR</th>
                </tr>
              </thead>
              <tbody>
                <?php if (isset($indikator_list) && !empty($indikator_list)): ?>
                  <?php $no = 1; foreach($indikator_list as $indikator): ?>
                    <?php 
                    // Get isian for this indikator
                    $isian_list = array();
                    if (isset($isian_by_indikator[$indikator->id]) && !empty($isian_by_indikator[$indikator->id])) {
                      $isian_list = $isian_by_indikator[$indikator->id];
                    }
                    
                    $selected_kode_jawaban_indikator = array();
                    if (isset($selected_kode_jawaban[$indikator->id]) && is_array($selected_kode_jawaban[$indikator->id]) && !empty($selected_kode_jawaban[$indikator->id])) {
                      $selected_kode_jawaban_indikator = $selected_kode_jawaban[$indikator->id];
                    }
                    
                    // Always show indikator (no checkbox for indikator selection)
                    // Hidden input to mark indikator as selected if it has selected isian
                    $is_indikator_selected = !empty($selected_kode_jawaban_indikator);
                    ?>
                    <tr class="indikator-row" data-indikator-id="<?php echo $indikator->id; ?>">
                      <td style="text-align: center; vertical-align: top; padding-top: 15px;">
                        <strong><?php echo $no; ?></strong>
                      </td>
                      <td style="vertical-align: top; padding-top: 15px;">
                        <?php if (isset($indikator->kode_variabel) && !empty($indikator->kode_variabel)): ?>
                          <strong><?php echo htmlspecialchars($indikator->kode_variabel); ?></strong>
                        <?php else: ?>
                          <span class="text-muted">-</span>
                        <?php endif; ?>
                      </td>
                      <td style="vertical-align: top; padding-top: 15px;">
                        <?php echo htmlspecialchars($indikator->nama); ?>
                        <!-- Hidden input untuk indikator yang memiliki isian terpilih -->
                        <?php if ($is_indikator_selected): ?>
                          <input type="hidden" name="indikator_ids[]" value="<?php echo $indikator->id; ?>">
                        <?php endif; ?>
                      </td>
                      <td style="vertical-align: top; padding: 10px;">
                        <?php if (!empty($isian_list)): ?>
                          <div class="isian-list">
                            <?php foreach($isian_list as $isian): ?>
                              <div class="isian-item">
                                <label class="isian-label">
                                  <input type="checkbox" 
                                         name="kode_jawaban_<?php echo $indikator->id; ?>[]" 
                                         value="<?php echo htmlspecialchars($isian->kode_jawaban); ?>"
                                         class="isian-checkbox"
                                         data-indikator-id="<?php echo $indikator->id; ?>"
                                         <?php echo (in_array($isian->kode_jawaban, $selected_kode_jawaban_indikator)) ? 'checked' : ''; ?>>
                                  <span><?php echo htmlspecialchars($isian->nama_jawaban); ?></span>
                                </label>
                              </div>
                            <?php endforeach; ?>
                          </div>
                        <?php else: ?>
                          <p class="text-muted" style="font-size: 12px; margin: 0;">
                            <i class="fas fa-info-circle"></i> 
                            <?php if (isset($indikator->kode_variabel) && !empty($indikator->kode_variabel)): ?>
                              Tidak ada isian tersedia untuk kode variabel "<?php echo htmlspecialchars($indikator->kode_variabel); ?>"
                            <?php else: ?>
                              Indikator ini belum memiliki kode_variabel.
                            <?php endif; ?>
                          </p>
                        <?php endif; ?>
                      </td>
                    </tr>
                    <?php $no++; ?>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="4" class="text-center text-muted">
                      <p style="margin: 20px 0;">Tidak ada indikator tersedia. 
                        <a href="<?php echo site_url('perencanaan/kemiskinan/indikator/create'); ?>">Tambah Indikator</a>
                      </p>
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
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
  // Handle isian checkbox change - auto add/remove hidden indikator input
  $('.isian-checkbox').on('change', function() {
    var indikatorId = $(this).data('indikator-id');
    var row = $(this).closest('tr');
    var hiddenInput = row.find('input[type="hidden"][name="indikator_ids[]"]');
    var checkedIsians = row.find('.isian-checkbox:checked');
    
    if (checkedIsians.length > 0) {
      // Add hidden input if not exists
      if (hiddenInput.length === 0) {
        var td = row.find('td').eq(2); // INDIKATOR column
        td.append('<input type="hidden" name="indikator_ids[]" value="' + indikatorId + '">');
      }
    } else {
      // Remove hidden input if no isian checked
      hiddenInput.remove();
    }
  });
  
  // Initialize hidden inputs on page load
  $('.indikator-row').each(function() {
    var row = $(this);
    var checkedIsians = row.find('.isian-checkbox:checked');
    if (checkedIsians.length > 0) {
      var indikatorId = row.data('indikator-id');
      var hiddenInput = row.find('input[type="hidden"][name="indikator_ids[]"]');
      if (hiddenInput.length === 0) {
        var td = row.find('td').eq(2); // INDIKATOR column
        td.append('<input type="hidden" name="indikator_ids[]" value="' + indikatorId + '">');
      }
    }
  });
  
  $('#manageIndikatorForm').on('submit', function(e) {
    e.preventDefault();
    if (typeof submitForm !== 'undefined') {
      submitForm('manageIndikatorForm');
    } else {
      this.submit();
    }
  });
});
</script>

<style>
.indikator-row:hover {
  background-color: #f8f9fa;
}
.isian-list {
  display: flex;
  flex-direction: column;
  gap: 5px;
}
.isian-item {
  margin: 0;
}
.isian-label {
  display: flex;
  align-items: flex-start;
  font-weight: normal;
  font-size: 13px;
  margin: 0;
  cursor: pointer;
  padding: 5px 8px;
  border-radius: 3px;
  transition: background-color 0.2s;
  line-height: 1.4;
}
.isian-label:hover {
  background-color: #f0f0f0;
}
.isian-label input[type="checkbox"] {
  margin-right: 8px;
  margin-top: 2px;
  cursor: pointer;
  flex-shrink: 0;
}
.isian-label span {
  flex: 1;
  word-wrap: break-word;
}
</style>
