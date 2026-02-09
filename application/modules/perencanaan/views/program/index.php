<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Program</h3>
        <div class="card-tools">
          <a href="<?php echo site_url('perencanaan/program/create'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Program
          </a>
        </div>
      </div>
      <div class="card-body">
        <div class="row mb-3">
          <div class="col-md-4">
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
        </div>
        <table id="programTable" class="table table-bordered table-striped datatable">
          <thead>
            <tr>
              <th>No</th>
              <th>Kode Program</th>
              <th>Nama Program</th>
              <th>SKPD</th>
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
    var table = $('#programTable');
    if (table.length === 0) {
      return;
    }
    
    // Initialize Select2 if available
    if (typeof $.fn.select2 !== 'undefined') {
      $('#filter_skpd_id').select2({
        theme: 'bootstrap-5',
        placeholder: 'Semua SKPD',
        allowClear: true
      });
    }
    
    var dataTable = table.DataTable({
      "processing": true,
      "serverSide": true,
      "ajax": {
        "url": "<?php echo site_url('perencanaan/program/datatable'); ?>",
        "type": "POST",
        "data": function(d) {
          d.filter_skpd_id = $('#filter_skpd_id').val();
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
        {"data": "kode_program"},
        {"data": "nama_program"},
        {"data": "nama_skpd", "defaultContent": "-"},
        {
          "data": "id",
          "orderable": false,
          "render": function(data, type, row) {
            return '<a href="<?php echo site_url('perencanaan/program/edit'); ?>/' + data + '" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a> ' +
                   '<a href="javascript:void(0)" onclick="confirmDelete(\'<?php echo site_url('perencanaan/program/delete'); ?>/' + data + '\')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>';
          }
        }
      ],
      "order": [[1, "asc"]]
    });
    
    // Reload DataTable when filter changes
    $('#filter_skpd_id').on('change', function() {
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
