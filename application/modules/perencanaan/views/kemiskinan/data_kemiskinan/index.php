<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Kemiskinan</h3>
        <div class="card-tools">
          <button type="button" class="btn btn-success btn-sm" id="btnExport">
            <i class="fas fa-file-excel"></i> Export
          </button>
        </div>
      </div>
      <div class="card-body">
        <!-- Filter Section -->
        <div class="row mb-3">
          <div class="col-md-4">
            <label for="filter_program_bantuan_id">Program Bantuan</label>
            <select class="form-control select2" id="filter_program_bantuan_id" name="filter_program_bantuan_id">
              <option value="">Semua Program</option>
              <?php if (isset($program_list)): ?>
                <?php foreach($program_list as $program): ?>
                  <option value="<?php echo $program->id; ?>"><?php echo $program->nama; ?></option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>
          <div class="col-md-4">
            <label for="filter_indikator_isian_ids">Indikator Isian</label>
            <select class="form-control select2" id="filter_indikator_isian_ids" name="filter_indikator_isian_ids[]" multiple>
              <option value="">Pilih Program terlebih dahulu</option>
            </select>
          </div>
          <div class="col-md-4">
            <label for="filter_indikator_logic">Logika Filter</label>
            <select class="form-control select2" id="filter_indikator_logic" name="filter_indikator_logic">
              <option value="and">AND (Semua harus terpenuhi)</option>
              <option value="or">OR (Salah satu terpenuhi)</option>
            </select>
          </div>
        </div>
        <div class="row mb-3">
          <div class="col-md-12">
            <button type="button" class="btn btn-primary" id="btnApplyFilter">
              <i class="fas fa-filter"></i> Terapkan Filter
            </button>
            <button type="button" class="btn btn-secondary" id="btnResetFilter">
              <i class="fas fa-redo"></i> Reset
            </button>
          </div>
        </div>
        
        <table id="dataKemiskinanTable" class="table table-bordered table-striped datatable">
          <thead>
            <tr>
              <th>No</th>
              <th>NIK</th>
              <th>NO KK</th>
              <th>Nama Lengkap</th>
              <th>Alamat</th>
              <th>Kecamatan</th>
              <th>Desa</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
(function() {
  var dataTable;
  
  function initDataTable() {
    if (typeof jQuery === 'undefined' || typeof jQuery.fn.DataTable === 'undefined') {
      setTimeout(initDataTable, 100);
      return;
    }
    
    var $ = jQuery;
    var table = $('#dataKemiskinanTable');
    if (table.length === 0) {
      return;
    }
    
    // Initialize Select2
    if (typeof $.fn.select2 !== 'undefined') {
      $('#filter_program_bantuan_id').select2({
        theme: 'bootstrap-5',
        placeholder: 'Semua Program',
        allowClear: true
      });
      
      $('#filter_indikator_isian_ids').select2({
        theme: 'bootstrap-5',
        placeholder: 'Pilih Indikator Isian',
        allowClear: true
      });
      
      $('#filter_indikator_logic').select2({
        theme: 'bootstrap-5',
        minimumResultsForSearch: Infinity
      });
    }
    
    // Load indikator isian when program is selected (without auto-apply filter)
    $('#filter_program_bantuan_id').on('change', function() {
      var programId = $(this).val();
      var $indikatorSelect = $('#filter_indikator_isian_ids');
      
      if (programId) {
        $.ajax({
          url: '<?php echo site_url("perencanaan/kemiskinan/data_kemiskinan/get_indikator_isian_by_program"); ?>',
          type: 'POST',
          data: { program_id: programId },
          dataType: 'json',
          success: function(response) {
            $indikatorSelect.empty();
            if (response.status === 'success' && response.data.length > 0) {
              // Load all isian options for the program (but don't auto-select or apply filter)
              $.each(response.data, function(index, item) {
                // Use nama_jawaban and id_jawaban from API response
                var displayText = item.kode_variabel + ' - ' + item.nama_jawaban;
                var option = new Option(displayText, item.id_jawaban, false, false);
                $indikatorSelect.append(option);
              });
              // Update Select2 after adding options
              if ($indikatorSelect.hasClass('select2-hidden-accessible')) {
                $indikatorSelect.trigger('change.select2');
              }
              console.log('Loaded ' + response.data.length + ' indikator isian for program ' + programId);
              // Note: User must select indikator isian and click "Terapkan Filter" button to apply filter
            } else {
              $indikatorSelect.append(new Option('Tidak ada indikator isian', '', false, false));
              if ($indikatorSelect.hasClass('select2-hidden-accessible')) {
                $indikatorSelect.trigger('change.select2');
              }
              // Note: Filter will only be applied when "Terapkan Filter" button is clicked
            }
          },
          error: function() {
            alert('Gagal memuat indikator isian');
          }
        });
      } else {
        $indikatorSelect.empty();
        $indikatorSelect.append(new Option('Pilih Program terlebih dahulu', '', false, false));
        // Note: Filter will only be applied when "Terapkan Filter" button is clicked
      }
    });
    
    dataTable = table.DataTable({
      "processing": true,
      "serverSide": true,
      "ajax": {
        "url": "<?php echo site_url('perencanaan/kemiskinan/data_kemiskinan/datatable'); ?>",
        "type": "POST",
        "dataSrc": function(json) {
          // Display debug information if available
          if (json.debug) {
            console.log('=== DEBUG INFO FROM GO API ===');
            console.log('Program ID:', json.debug.program_id || '(not set)');
            console.log('Indikator Logic:', json.debug.indikator_logic || '(not set)');
            console.log('Filter Applied:', json.debug.filter_applied);
            console.log('Use Potensi Sasaran:', json.debug.use_potensi_sasaran);
            console.log('Filters Applied:', json.debug.filters_applied || 0);
            console.log('Fields Not Found:', json.debug.fields_not_found || 0);
            console.log('Filter Data Found:', json.debug.filter_data_found);
            console.log('Filter Data Count:', json.debug.filter_data_count || 0);
            console.log('Database Used:', json.debug.database_used || '(not set)');
            console.log('Connection Status:', json.debug.connection_status || '(not set)');
            
            if (json.debug.filter_data_error) {
              console.error('Filter Data Error:', json.debug.filter_data_error);
            }
            
            if (json.debug.database_used && json.debug.database_used.indexOf('fallback') !== -1) {
              console.warn('⚠️ Using fallback database connection! This might cause filter data not to be found.');
              console.warn('⚠️ Expected: ugdk, Actual:', json.debug.database_used);
            }
            
            if (json.debug.filter_data) {
              console.log('Filter Data:', json.debug.filter_data);
            } else if (json.debug.program_id) {
              console.warn('⚠️ No filter data available for program_id:', json.debug.program_id);
              console.warn('⚠️ This means getIndikatorFilterDataByProgram did not find any data!');
            }
            
            if (json.debug.query) {
              console.log('=== DATA QUERY ===');
              console.log(json.debug.query);
              console.log('Query Args:', json.debug.args || []);
            }
            
            if (json.debug.count_query) {
              console.log('=== COUNT QUERY ===');
              console.log(json.debug.count_query);
            }
            
            console.log('Total Rows:', json.recordsFiltered || json.total_rows || 0);
            console.log('Records Total:', json.recordsTotal || 0);
            console.log('Records Filtered:', json.recordsFiltered || 0);
            console.log('================================');
            
            // Show warning if filter was requested but not applied
            var totalRows = json.recordsFiltered || json.total_rows || 0;
            if (json.debug.program_id && !json.debug.filter_applied && totalRows > 500000) {
              console.warn('⚠️ WARNING: Filter was requested but NOT applied! Total rows is very high:', totalRows);
              if (json.debug.filter_data && Object.keys(json.debug.filter_data).length === 0) {
                console.warn('⚠️ No filter data found for program_id:', json.debug.program_id);
              }
              if (json.debug.fields_not_found > 0) {
                console.warn('⚠️ Fields not found:', json.debug.fields_not_found);
              }
            }
          }
          
          return json.data;
        },
        "data": function(d) {
          var programId = $('#filter_program_bantuan_id').val();
          if (programId && programId !== '') {
            d.filter_program_bantuan_id = programId;
          }
          
          var indikatorIds = $('#filter_indikator_isian_ids').val();
          if (indikatorIds && indikatorIds.length > 0) {
            d.filter_indikator_isian_ids = Array.isArray(indikatorIds) ? indikatorIds : [indikatorIds];
          }
          
          var logic = $('#filter_indikator_logic').val();
          if (logic && logic !== '') {
            d.filter_indikator_logic = logic;
          } else {
            d.filter_indikator_logic = 'and';
          }
          
          // Debug logging
          console.log('DataTable filter values:', {
            program_bantuan_id: d.filter_program_bantuan_id || '(not set)',
            indikator_isian_ids: d.filter_indikator_isian_ids || '(not set)',
            indikator_logic: d.filter_indikator_logic
          });
        },
        "error": function(xhr, error, thrown) {
          console.error('DataTables Ajax Error:', error, thrown);
          console.error('Response:', xhr.responseText);
          alert('Terjadi kesalahan saat memuat data. Silakan refresh halaman.');
        }
      },
      "columns": [
        {
          "data": "id_sasaran",
          "orderable": false,
          "render": function(data, type, row, meta) {
            return meta.row + meta.settings._iDisplayStart + 1;
          }
        },
        {"data": "NIK", "defaultContent": "-"},
        {"data": "NO_KK", "defaultContent": "-"},
        {"data": "NAMA_LGKP", "defaultContent": "-"},
        {"data": "ALAMAT", "defaultContent": "-"},
        {"data": "nama_kecamatan", "defaultContent": "-"},
        {"data": "nama_desa", "defaultContent": "-"},
        {
          "data": "id_sasaran",
          "orderable": false,
          "render": function(data, type, row) {
            return '<a href="<?php echo site_url('perencanaan/kemiskinan/data_kemiskinan/detail'); ?>/' + data + '" class="btn btn-sm btn-info" title="Detail"><i class="fas fa-eye"></i></a>';
          }
        }
      ],
      "order": [[0, "desc"]]
    });
    
    // Apply filter button
    $('#btnApplyFilter').on('click', function() {
      // Ensure filter values are properly set before reload
      var programId = $('#filter_program_bantuan_id').val();
      if (programId) {
        console.log('Applying filter for program:', programId);
        dataTable.ajax.reload(null, false); // false = don't reset paging
      } else {
        console.log('No program selected, showing all data');
        dataTable.ajax.reload(null, false);
      }
    });
    
    // Reset filter button
    $('#btnResetFilter').on('click', function() {
      $('#filter_program_bantuan_id').val(null).trigger('change');
      $('#filter_indikator_isian_ids').val(null).trigger('change');
      $('#filter_indikator_logic').val('and').trigger('change');
      dataTable.ajax.reload();
    });
    
    // Export button
    $('#btnExport').on('click', function() {
      var form = $('<form>', {
        'method': 'POST',
        'action': '<?php echo site_url("perencanaan/kemiskinan/data_kemiskinan/export"); ?>'
      });
      
      form.append($('<input>', {
        'type': 'hidden',
        'name': 'filter_program_bantuan_id',
        'value': $('#filter_program_bantuan_id').val() || ''
      }));
      
      form.append($('<input>', {
        'type': 'hidden',
        'name': 'filter_indikator_isian_ids',
        'value': $('#filter_indikator_isian_ids').val() ? $('#filter_indikator_isian_ids').val().join(',') : ''
      }));
      
      form.append($('<input>', {
        'type': 'hidden',
        'name': 'filter_indikator_logic',
        'value': $('#filter_indikator_logic').val() || 'and'
      }));
      
      $('body').append(form);
      form.submit();
      form.remove();
    });
  }
  
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initDataTable);
  } else {
    initDataTable();
  }
})();
</script>
