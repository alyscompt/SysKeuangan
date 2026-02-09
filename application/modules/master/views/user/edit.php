<div class="row">
  <div class="col-md-8 offset-md-2">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Edit User</h3>
      </div>
      <form action="<?php echo site_url('master/user/edit/'.$user->id); ?>" method="post" id="userForm">
        <div class="card-body">
          <div class="form-group">
            <label for="username">Username</label>
            <input type="text" class="form-control" id="username" value="<?php echo $user->username; ?>" disabled>
          </div>
          <div class="form-group">
            <label for="password">Password Baru</label>
            <input type="password" class="form-control" id="password" name="password">
            <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password</small>
          </div>
          <div class="form-group">
            <label for="nama" class="required-field">Nama</label>
            <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $user->nama; ?>" required>
          </div>
          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?php echo $user->email; ?>">
          </div>
          <div class="form-group">
            <label for="role" class="required-field">Role</label>
            <select class="form-control select2" id="role" name="role" required>
              <option value="admin" <?php echo $user->role == 'admin' ? 'selected' : ''; ?>>Admin</option>
              <option value="skpd" <?php echo $user->role == 'skpd' ? 'selected' : ''; ?>>SKPD/PD</option>
              <option value="bappeda" <?php echo $user->role == 'bappeda' ? 'selected' : ''; ?>>Bappeda</option>
            </select>
          </div>
          <div class="form-group" id="skpdField" style="<?php echo $user->role == 'skpd' ? '' : 'display:none;'; ?>">
            <label for="skpd_id">SKPD</label>
            <select class="form-control select2" id="skpd_id" name="skpd_id">
              <option value="">Pilih SKPD</option>
              <?php foreach($skpd_list as $skpd): ?>
                <option value="<?php echo $skpd->id; ?>" <?php echo $user->skpd_id == $skpd->id ? 'selected' : ''; ?>><?php echo $skpd->nama_skpd; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label for="is_active">Status</label>
            <select class="form-control" id="is_active" name="is_active">
              <option value="1" <?php echo $user->is_active == 1 ? 'selected' : ''; ?>>Aktif</option>
              <option value="0" <?php echo $user->is_active == 0 ? 'selected' : ''; ?>>Tidak Aktif</option>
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

