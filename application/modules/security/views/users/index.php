<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data User</h3>
        <div class="card-tools">
          <a href="<?php echo site_url('security/auth/create_user'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah User
          </a>
        </div>
      </div>
      <div class="card-body">
        <!-- Filter Section -->
        <div class="row mb-3">
          <div class="col-md-4">
            <label for="filter_skpd">Filter SKPD</label>
            <select class="form-control select2" id="filter_skpd" name="filter_skpd">
              <option value="">Semua SKPD</option>
              <?php if (isset($skpd_list) && !empty($skpd_list)): ?>
                <?php foreach($skpd_list as $skpd): ?>
                  <option value="<?php echo $skpd->id; ?>"><?php echo $skpd->nama_skpd; ?></option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>
          <div class="col-md-4">
            <label for="filter_role">Filter Role/Group</label>
            <select class="form-control select2" id="filter_role" name="filter_role">
              <option value="">Semua Role</option>
              <?php if (isset($groups) && !empty($groups)): ?>
                <?php foreach($groups as $group): ?>
                  <option value="<?php echo $group['id']; ?>"><?php echo $group['name']; ?></option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>
          <div class="col-md-4">
            <label>&nbsp;</label>
            <div>
              <button type="button" class="btn btn-secondary btn-sm" id="btnResetFilter">
                <i class="fas fa-redo"></i> Reset Filter
              </button>
            </div>
          </div>
        </div>
        
        <table id="usersTable" class="table table-bordered table-striped datatable">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama</th>
              <th>Email</th>
              <th>Username</th>
              <th>SKPD</th>
              <th>Groups</th>
              <th>Status</th>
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
  var table;
  
  function initDataTable() {
    if (typeof jQuery === 'undefined' || typeof jQuery.fn.DataTable === 'undefined') {
      setTimeout(initDataTable, 100);
      return;
    }
    
    var $ = jQuery;
    var tableElement = $('#usersTable');
    if (tableElement.length === 0) {
      return;
    }
    
    // Initialize Select2 for filters
    if (typeof $.fn.select2 !== 'undefined') {
      $('#filter_skpd').select2({
        theme: 'bootstrap-5',
        allowClear: true,
        placeholder: 'Pilih SKPD atau biarkan kosong untuk semua'
      });
      
      $('#filter_role').select2({
        theme: 'bootstrap-5',
        allowClear: true,
        placeholder: 'Pilih Role atau biarkan kosong untuk semua'
      });
    }
    
    table = tableElement.DataTable({
      "processing": true,
      "serverSide": true,
      "ajax": {
        "url": "<?php echo site_url('security/auth/users_datatable'); ?>",
        "type": "POST",
        "data": function(d) {
          // Add filter parameters
          d.filter_skpd_id = $('#filter_skpd').val();
          d.filter_role = $('#filter_role').val();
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
        {
          "data": null,
          "render": function(data, type, row) {
            return (row.first_name || '') + ' ' + (row.last_name || '');
          }
        },
        {"data": "email"},
        {"data": "username", "defaultContent": "-"},
        {"data": "skpd", "defaultContent": "-"},
        {"data": "groups", "defaultContent": "-"},
        {
          "data": "active",
          "render": function(data, type, row) {
            return data == 1 ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-danger">Tidak Aktif</span>';
          }
        },
        {
          "data": "id",
          "orderable": false,
          "render": function(data, type, row) {
            return '<a href="<?php echo site_url('security/auth/edit_user'); ?>/' + data + '" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a> ' +
                   '<a href="<?php echo site_url('security/auth/toggle_user'); ?>/' + data + '" class="btn btn-sm btn-info" title="Toggle Status"><i class="fas fa-toggle-on"></i></a> ' +
                   '<a href="javascript:void(0)" onclick="confirmDelete(\'<?php echo site_url('security/auth/delete_user'); ?>/' + data + '\')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>';
          }
        }
      ],
      "order": [[1, "asc"]]
    });
    
    // Filter change event
    $('#filter_skpd, #filter_role').on('change', function() {
      if (table) {
        table.ajax.reload();
      }
    });
    
    // Reset filter button
    $('#btnResetFilter').on('click', function() {
      $('#filter_skpd').val('').trigger('change');
      $('#filter_role').val('').trigger('change');
      if (table) {
        table.ajax.reload();
      }
    });
  }
  
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initDataTable);
  } else {
    initDataTable();
  }
})();

function confirmDelete(url) {
  if (typeof Swal !== 'undefined') {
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
    if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
      window.location.href = url;
    }
  } else {
    window.location.href = url;
  }
}
</script>
