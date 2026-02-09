<div class="row">
  <div class="col-md-8 offset-md-2">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Edit User</h3>
      </div>
      <form action="<?php echo site_url('security/auth/edit_user/'.$user->id); ?>" method="post" id="userForm">
        <div class="card-body">
          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" value="<?php echo $user->email; ?>" disabled>
            <small class="form-text text-muted">Email tidak dapat diubah</small>
          </div>
          <div class="form-group">
            <label for="first_name" class="required-field">Nama Depan</label>
            <input type="text" class="form-control" id="first_name" name="first_name" value="<?php echo isset($user->first_name) ? $user->first_name : ''; ?>" required>
          </div>
          <div class="form-group">
            <label for="last_name">Nama Belakang</label>
            <input type="text" class="form-control" id="last_name" name="last_name" value="<?php echo isset($user->last_name) ? $user->last_name : ''; ?>">
          </div>
          <div class="form-group">
            <label for="password">Password Baru</label>
            <input type="password" class="form-control" id="password" name="password">
            <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password</small>
          </div>
          <div class="form-group">
            <label for="phone">Telepon</label>
            <input type="text" class="form-control" id="phone" name="phone" value="<?php echo isset($user->phone) ? $user->phone : ''; ?>">
          </div>
          <div class="form-group">
            <label for="skpd_id">SKPD</label>
            <select class="form-control select2" id="skpd_id" name="skpd_id">
              <option value="">Pilih SKPD</option>
              <?php if (isset($skpd_list)): ?>
                <?php foreach($skpd_list as $skpd): ?>
                  <option value="<?php echo $skpd->id; ?>" <?php echo (isset($user->skpd_id) && $user->skpd_id == $skpd->id) ? 'selected' : ''; ?>>
                    <?php echo $skpd->nama_skpd; ?>
                  </option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
            <small class="form-text text-muted">Pilih SKPD untuk user ini</small>
          </div>
          <div class="form-group">
            <label for="role" class="required-field">Role</label>
            <select class="form-control select2" id="role" name="role">
              <option value="">Pilih Role</option>
              <option value="admin" <?php echo (isset($currentRole) && $currentRole == 'admin') ? 'selected' : ''; ?>>Admin</option>
              <option value="members" <?php echo (isset($currentRole) && $currentRole == 'members') ? 'selected' : ''; ?>>Members</option>
            </select>
            <small class="form-text text-muted">Pilih role, groups akan otomatis terisi sesuai role</small>
          </div>
          <div class="form-group">
            <label for="groups">Groups</label>
            <select class="form-control select2" id="groups" name="groups[]" multiple>
              <?php if (isset($groups)): ?>
                <?php foreach($groups as $group): ?>
                  <option value="<?php echo $group['id']; ?>" <?php echo (isset($currentGroups) && in_array($group['id'], $currentGroups)) ? 'selected' : ''; ?>>
                    <?php echo $group['name']; ?> - <?php echo $group['description']; ?>
                  </option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
            <small class="form-text text-muted">Groups akan terisi otomatis sesuai role, atau bisa diubah manual</small>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="<?php echo site_url('security/auth/users'); ?>" class="btn btn-default">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
// Wait for jQuery to be loaded
(function() {
  function initForm() {
    if (typeof jQuery === 'undefined') {
      setTimeout(initForm, 100);
      return;
    }
    
    var $ = jQuery;
    var form = $('#userForm');
    if (form.length === 0) {
      return;
    }

    // Initialize Select2 if available
    if (typeof $.fn.select2 !== 'undefined') {
      $('#role').select2({
        theme: 'bootstrap-5',
        allowClear: true
      });
      $('#groups').select2({
        theme: 'bootstrap-5',
        placeholder: 'Pilih Groups'
      });
      $('#skpd_id').select2({
        theme: 'bootstrap-5',
        allowClear: true,
        placeholder: 'Pilih SKPD'
      });
    }

    // Role to Group mapping
    var roleGroupMapping = <?php echo json_encode(isset($role_group_mapping) ? $role_group_mapping : array()); ?>;
    
    // Auto-select groups based on role
    $('#role').on('change', function() {
      var selectedRole = $(this).val();
      var $groupsSelect = $('#groups');
      
      if (selectedRole && roleGroupMapping[selectedRole]) {
        // Clear current selection
        $groupsSelect.val(null).trigger('change');
        // Select the group based on role
        $groupsSelect.val([roleGroupMapping[selectedRole]]).trigger('change');
      } else if (!selectedRole) {
        // Clear groups if no role selected
        $groupsSelect.val(null).trigger('change');
      }
    });
    
    form.on('submit', function(e) {
      e.preventDefault();
      if (typeof submitForm !== 'undefined') {
        submitForm('userForm');
      } else {
        this.submit();
      }
    });
  }
  
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initForm);
  } else {
    initForm();
  }
})();
</script>
