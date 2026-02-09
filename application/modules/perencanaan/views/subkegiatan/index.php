<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Sub Kegiatan</h3>
        <div class="card-tools">
          <a href="<?php echo site_url('perencanaan/subkegiatan/create'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Sub Kegiatan
          </a>
        </div>
      </div>
      <div class="card-body">
        <div class="row mb-3">
          <div class="col-md-3">
            <label for="filter_skpd_id">Filter SKPD</label>
            <select class="form-control select2" id="filter_skpd_id" name="filter_skpd_id">
              <option value="">Semua SKPD</option>
              <?php if (isset($skpd_list)): ?>
                <?php foreach($skpd_list as $skpd): ?>
                  <option value="<?php echo $skpd->id; ?>"><?php echo $skpd->nama_skpd; ?></option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>
          <div class="col-md-3">
            <label for="filter_program_id">Filter Program</label>
            <select class="form-control select2" id="filter_program_id" name="filter_program_id">
              <option value="">Semua Program</option>
            </select>
          </div>
          <div class="col-md-3">
            <label for="filter_kegiatan_id">Filter Kegiatan</label>
            <select class="form-control select2" id="filter_kegiatan_id" name="filter_kegiatan_id">
              <option value="">Semua Kegiatan</option>
            </select>
          </div>
        </div>
        <table id="subkegiatanTable" class="table table-bordered table-striped datatable">
          <thead>
            <tr>
              <th>No</th>
              <th>Kode Sub Kegiatan</th>
              <th>Nama Sub Kegiatan</th>
              <th>Kegiatan</th>
              <th>Program</th>
              <th>SKPD</th>
              <th>Target</th>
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
// Wait for jQuery and DataTables to be loaded
(function() {
  function initDataTable() {
    // Check if jQuery and DataTables are available
    if (typeof jQuery === 'undefined' || typeof jQuery.fn.DataTable === 'undefined') {
      // Retry after a short delay if libraries are not yet loaded
      setTimeout(initDataTable, 100);
      return;
    }
    
    var $ = jQuery;
    var table = $('#subkegiatanTable');
    if (table.length === 0) {
      return;
    }
    
    // Initialize Select2 if available
    if (typeof $.fn.select2 !== 'undefined') {
      $('#filter_skpd_id, #filter_program_id, #filter_kegiatan_id').select2({
        theme: 'bootstrap-5',
        placeholder: function() {
          var id = $(this).attr('id');
          if (id === 'filter_skpd_id') return 'Semua SKPD';
          if (id === 'filter_program_id') return 'Semua Program';
          return 'Semua Kegiatan';
        },
        allowClear: true
      });
    }
    
    var dataTable = table.DataTable({
      "processing": true,
      "serverSide": true,
      "ajax": {
        "url": "<?php echo site_url('perencanaan/subkegiatan/datatable'); ?>",
        "type": "POST",
        "data": function(d) {
          d.filter_skpd_id = $('#filter_skpd_id').val();
          d.filter_program_id = $('#filter_program_id').val();
          d.filter_kegiatan_id = $('#filter_kegiatan_id').val();
        },
        "error": function(xhr, error, thrown) {
          console.error('DataTables Ajax Error:', error, thrown);
          console.error('Response:', xhr.responseText);
          alert('Terjadi kesalahan saat memuat data. Silakan refresh halaman.');
        }
      },
      "columns": [
        {
          "data": "id",
          "orderable": false,
          "render": function(data, type, row, meta) {
            return meta.row + meta.settings._iDisplayStart + 1;
          }
        },
        {"data": "kode_subkegiatan"},
        {"data": "nama_subkegiatan"},
        {
          "data": null,
          "render": function(data, type, row) {
            return row.kode_kegiatan + ' - ' + row.nama_kegiatan;
          }
        },
        {
          "data": null,
          "render": function(data, type, row) {
            return row.kode_program + ' - ' + row.nama_program;
          }
        },
        {"data": "nama_skpd", "defaultContent": "-"},
        {
          "data": null,
          "render": function(data, type, row) {
            if (row.target_subkegiatan) {
              return parseFloat(row.target_subkegiatan).toLocaleString('id-ID', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' ' + (row.satuan_target || '');
            }
            return '-';
          }
        },
        {
          "data": "id",
          "orderable": false,
          "render": function(data, type, row) {
            return '<a href="<?php echo site_url('perencanaan/subkegiatan/edit'); ?>/' + data + '" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a> ' +
                   '<a href="javascript:void(0)" onclick="confirmDelete(\'<?php echo site_url('perencanaan/subkegiatan/delete'); ?>/' + data + '\')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>';
          }
        }
      ],
      "order": [[1, "asc"]]
    });
    
    // Load programs when SKPD filter changes
    $('#filter_skpd_id').on('change', function() {
      var selectedSkpdId = $(this).val();
      var $programSelect = $('#filter_program_id');
      var $kegiatanSelect = $('#filter_kegiatan_id');
      
      // Clear program and kegiatan selections
      $programSelect.val('').trigger('change');
      $programSelect.empty().append('<option value="">Semua Program</option>');
      $kegiatanSelect.val('').trigger('change');
      $kegiatanSelect.empty().append('<option value="">Semua Kegiatan</option>');
      
      if (selectedSkpdId) {
        // Load programs via AJAX
        $.ajax({
          url: '<?php echo site_url("perencanaan/subkegiatan/get_program_by_skpd"); ?>',
          type: 'POST',
          data: { skpd_id: selectedSkpdId },
          dataType: 'json',
          success: function(response) {
            if (response.status === 'success' && response.data && response.data.length > 0) {
              $.each(response.data, function(index, program) {
                $programSelect.append('<option value="' + program.id + '">' + program.kode_program + ' - ' + program.nama_program + '</option>');
              });
            }
            $programSelect.trigger('change');
          },
          error: function() {
            console.error('Error loading programs');
          }
        });
      } else {
        $programSelect.trigger('change');
      }
      
      // Reload DataTable
      dataTable.ajax.reload();
    });
    
    // Load kegiatan when Program filter changes
    $('#filter_program_id').on('change', function() {
      var selectedProgramId = $(this).val();
      var $kegiatanSelect = $('#filter_kegiatan_id');
      
      // Clear kegiatan selection
      $kegiatanSelect.val('').trigger('change');
      $kegiatanSelect.empty().append('<option value="">Semua Kegiatan</option>');
      
      if (selectedProgramId) {
        // Load kegiatan via AJAX
        $.ajax({
          url: '<?php echo site_url("perencanaan/subkegiatan/get_kegiatan_by_program"); ?>',
          type: 'POST',
          data: { program_id: selectedProgramId },
          dataType: 'json',
          success: function(response) {
            if (response.status === 'success' && response.data && response.data.length > 0) {
              $.each(response.data, function(index, kegiatan) {
                $kegiatanSelect.append('<option value="' + kegiatan.id + '">' + kegiatan.kode_kegiatan + ' - ' + kegiatan.nama_kegiatan + '</option>');
              });
            }
            $kegiatanSelect.trigger('change');
          },
          error: function() {
            console.error('Error loading kegiatan');
          }
        });
      } else {
        $kegiatanSelect.trigger('change');
      }
      
      // Reload DataTable
      dataTable.ajax.reload();
    });
    
    // Reload DataTable when kegiatan filter changes
    $('#filter_kegiatan_id').on('change', function() {
      dataTable.ajax.reload();
    });
  }
  
  // Start initialization when DOM is ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initDataTable);
  } else {
    // DOM is already ready
    initDataTable();
  }
})();

// Confirm delete function
function confirmDelete(url) {
  if (typeof Swal !== 'undefined') {
    // Use SweetAlert2 if available
    Swal.fire({
      title: 'Apakah Anda yakin?',
      text: "Data yang dihapus tidak dapat dikembalikan!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'Ya, Hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = url;
      }
    });
  } else if (typeof confirm !== 'undefined') {
    // Fallback to native confirm
    if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
      window.location.href = url;
    }
  } else {
    // Last resort: direct redirect
    window.location.href = url;
  }
}
</script>
