<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Indikator Isian</h3>
        <div class="card-tools">
          <a href="<?php echo site_url('perencanaan/kemiskinan/indikator_isian/create'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Indikator Isian
          </a>
        </div>
      </div>
      <div class="card-body">
        <div class="row mb-3">
          <div class="col-md-4">
            <label for="filter_indikator_id">Filter Indikator</label>
            <select class="form-control select2" id="filter_indikator_id" name="filter_indikator_id">
              <option value="">Semua Indikator</option>
              <?php if (isset($indikator_list)): ?>
                <?php foreach($indikator_list as $indikator): ?>
                  <option value="<?php echo $indikator->id; ?>"><?php echo $indikator->nama; ?></option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>
        </div>
        <table id="indikatorIsianTable" class="table table-bordered table-striped datatable">
          <thead>
            <tr>
              <th>No</th>
              <th>Indikator</th>
              <th>Nama Isian</th>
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
    var table = $('#indikatorIsianTable');
    if (table.length === 0) {
      return;
    }
    
    if (typeof $.fn.select2 !== 'undefined') {
      $('#filter_indikator_id').select2({
        theme: 'bootstrap-5',
        placeholder: 'Semua Indikator',
        allowClear: true
      });
    }
    
    var dataTable = table.DataTable({
      "processing": true,
      "serverSide": true,
      "ajax": {
        "url": "<?php echo site_url('perencanaan/kemiskinan/indikator_isian/datatable'); ?>",
        "type": "POST",
        "data": function(d) {
          d.filter_indikator_id = $('#filter_indikator_id').val();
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
        {"data": "nama_indikator", "defaultContent": "-"},
        {"data": "nama"},
        {
          "data": "id",
          "orderable": false,
          "render": function(data, type, row) {
            return '<a href="<?php echo site_url('perencanaan/kemiskinan/indikator_isian/edit'); ?>/' + data + '" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a> ' +
                   '<a href="javascript:void(0)" onclick="confirmDelete(\'<?php echo site_url('perencanaan/kemiskinan/indikator_isian/delete'); ?>/' + data + '\')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>';
          }
        }
      ],
      "order": [[1, "asc"]]
    });
    
    $('#filter_indikator_id').on('change', function() {
      dataTable.ajax.reload();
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
