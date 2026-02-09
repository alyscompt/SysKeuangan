<div class="row">
  <div class="col-md-8 offset-md-2">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Tambah User</h3>
      </div>
      <form action="<?php echo site_url('master/user/create'); ?>" method="post" id="userForm">
        <div class="card-body">
          <div class="form-group">
            <label for="username" class="required-field">Username</label>
            <input type="text" class="form-control" id="username" name="username" required>
          </div>
          <div class="form-group">
            <label for="password" class="required-field">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
          </div>
          <div class="form-group">
            <label for="nama" class="required-field">Nama</label>
            <input type="text" class="form-control" id="nama" name="nama" required>
          </div>
          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email">
          </div>
          <div class="form-group">
            <label for="role" class="required-field">Role</label>
            <select class="form-control select2" id="role" name="role" required>
              <option value="">Pilih Role</option>
              <option value="admin">Admin</option>
              <option value="skpd">SKPD/PD</option>
              <option value="bappeda">Bappeda</option>
            </select>
          </div>
          <div class="form-group" id="skpdField" style="display:none;">
            <label for="skpd_id">SKPD</label>
            <select class="form-control select2" id="skpd_id" name="skpd_id">
              <option value="">Pilih SKPD</option>
              <?php foreach($skpd_list as $skpd): ?>
                <option value="<?php echo $skpd->id; ?>"><?php echo $skpd->nama_skpd; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="<?php echo site_url('master/user'); ?>" class="btn btn-default">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  $('#role').on('change', function() {
    if ($(this).val() == 'skpd') {
      $('#skpdField').show();
      $('#skpd_id').prop('required', true);
    } else {
      $('#skpdField').hide();
      $('#skpd_id').prop('required', false);
    }
  });

  $('#userForm').on('submit', function(e) {
    e.preventDefault();
    submitForm('userForm');
  });
});
</script>

