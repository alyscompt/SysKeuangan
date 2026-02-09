<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Jenis Program</h3>
        <div class="card-tools">
          <a href="<?php echo site_url('perencanaan/kemiskinan/jenis/create'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Jenis Program
          </a>
        </div>
      </div>
      <div class="card-body">
        <table id="jenisTable" class="table table-bordered table-striped datatable">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Jenis</th>
              <th>Indikator</th>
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
  function initDataTable() {
    if (typeof jQuery === 'undefined' || typeof jQuery.fn.DataTable === 'undefined') {
      setTimeout(initDataTable, 100);
      return;
    }
    
    var $ = jQuery;
    var table = $('#jenisTable');
    if (table.length === 0) {
      return;
    }
    
    table.DataTable({
      "processing": true,
      "serverSide": true,
      "ajax": {
        "url": "<?php echo site_url('perencanaan/kemiskinan/jenis/datatable'); ?>",
        "type": "POST",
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
        {"data": "nama"},
        {"data": "nama_indikator", "defaultContent": "-"},
        {
          "data": "id",
          "orderable": false,
          "render": function(data, type, row) {
            return '<a href="<?php echo site_url('perencanaan/kemiskinan/jenis/edit'); ?>/' + data + '" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a> ' +
                   '<a href="javascript:void(0)" onclick="confirmDelete(\'<?php echo site_url('perencanaan/kemiskinan/jenis/delete'); ?>/' + data + '\')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>';
          }
        }
      ],
      "order": [[1, "asc"]]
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
