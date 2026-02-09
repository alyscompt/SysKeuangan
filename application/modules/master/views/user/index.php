<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data User</h3>
        <div class="card-tools">
          <a href="<?php echo site_url('master/user/create'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah User
          </a>
        </div>
      </div>
      <div class="card-body">
        <table id="userTable" class="table table-bordered table-striped datatable">
          <thead>
            <tr>
              <th>No</th>
              <th>Username</th>
              <th>Nama</th>
              <th>Email</th>
              <th>Role</th>
              <th>SKPD</th>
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
$(document).ready(function() {
  $('#userTable').DataTable({
    "processing": true,
    "serverSide": true,
    "ajax": {
      "url": "<?php echo site_url('master/user/datatable'); ?>",
      "type": "POST"
    },
    "columns": [
      {"data": "id", "orderable": false},
      {"data": "username"},
      {"data": "nama"},
      {"data": "email"},
      {"data": "role"},
      {"data": "nama_skpd", "defaultContent": "-"},
      {
        "data": "is_active",
        "render": function(data, type, row) {
          return data == 1 ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-danger">Tidak Aktif</span>';
        }
      },
      {
        "data": "id",
        "orderable": false,
        "render": function(data, type, row) {
          return '<a href="<?php echo site_url('master/user/edit'); ?>/' + data + '" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a> ' +
                 '<a href="javascript:void(0)" onclick="confirmDelete(\'<?php echo site_url('master/user/delete'); ?>/' + data + '\')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>';
        }
      }
    ],
    "order": [[1, "asc"]]
  });
});
</script>

