<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Program Bantuan</h3>
        <div class="card-tools">
          <a href="<?php echo site_url('perencanaan/kemiskinan/program_bantuan/create'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Program Bantuan
          </a>
        </div>
      </div>
      <div class="card-body">
        <?php if (isset($skpd_list)): ?>
        <div class="row mb-3">
          <div class="col-md-4">
            <label for="filter_unit">Filter Unit/SKPD</label>
            <select class="form-control select2" id="filter_unit" name="filter_unit">
              <option value="">Semua Unit</option>
              <?php foreach($skpd_list as $skpd): ?>
                <option value="<?php echo $skpd->nama_skpd; ?>"><?php echo $skpd->nama_skpd; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <?php endif; ?>
        <table id="programBantuanTable" class="table table-bordered table-striped datatable">
          <thead>
            <tr>
              <th>No</th>
              <th>Unit</th>
              <th>Nama Program</th>
              <th>Sektor</th>
              <th>Jenis</th>
              <th>Kode DPA Program</th>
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
    var table = $('#programBantuanTable');
    if (table.length === 0) {
      return;
    }
    
    if (typeof $.fn.select2 !== 'undefined') {
      $('#filter_unit').select2({
        theme: 'bootstrap-5',
        placeholder: 'Semua Unit',
        allowClear: true
      });
    }
    
    var dataTable = table.DataTable({
      "processing": true,
      "serverSide": true,
      "ajax": {
        "url": "<?php echo site_url('perencanaan/kemiskinan/program_bantuan/datatable'); ?>",
        "type": "POST",
        "data": function(d) {
          d.filter_unit = $('#filter_unit').val();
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
        {"data": "unit"},
        {"data": "nama"},
        {"data": "nama_sektor", "defaultContent": "-"},
        {"data": "nama_jenis", "defaultContent": "-"},
        {"data": "kode_dpa_program", "defaultContent": "-"},
        {
          "data": "id",
          "orderable": false,
          "render": function(data, type, row) {
            return '<a href="<?php echo site_url('perencanaan/kemiskinan/program_bantuan/manage_indikator'); ?>/' + data + '" class="btn btn-sm btn-info" title="Manage Indikator"><i class="fas fa-list"></i></a> ' +
                   '<a href="<?php echo site_url('perencanaan/kemiskinan/program_bantuan/edit'); ?>/' + data + '" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a> ' +
                   '<a href="javascript:void(0)" onclick="confirmDelete(\'<?php echo site_url('perencanaan/kemiskinan/program_bantuan/delete'); ?>/' + data + '\')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>';
          }
        }
      ],
      "order": [[2, "asc"]]
    });
    
    $('#filter_unit').on('change', function() {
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
