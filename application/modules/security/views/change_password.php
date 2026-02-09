<h2 class="fs-20 fw-bolder mb-4">Sistem Keuangan</h2>
<h4 class="fs-13 fw-bold mb-2">Ubah Password</h4>
<p class="fs-12 fw-medium text-muted">Silakan masukkan password lama dan password baru Anda untuk mengubah password akun <strong>Bumi Perwira</strong>.</p>

<?php if(isset($message) && $message): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?php echo $message; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<form action="<?php echo base_url('security/auth/change_password'); ?>" method="post" class="w-100 mt-4 pt-2">
    <div class="mb-4">
        <label for="old" class="form-label fs-12 fw-medium">Password Lama</label>
        <input type="password" name="old" id="old" class="form-control" placeholder="Masukkan password lama" required>
    </div>
    <div class="mb-4">
        <label for="new" class="form-label fs-12 fw-medium">Password Baru (minimal <?php echo isset($min_password_length) ? $min_password_length : 8; ?> karakter)</label>
        <input type="password" name="new" id="new" class="form-control" placeholder="Masukkan password baru" minlength="<?php echo isset($min_password_length) ? $min_password_length : 8; ?>" required>
    </div>
    <div class="mb-4">
        <label for="new_confirm" class="form-label fs-12 fw-medium">Konfirmasi Password Baru</label>
        <input type="password" name="new_confirm" id="new_confirm" class="form-control" placeholder="Konfirmasi password baru" minlength="<?php echo isset($min_password_length) ? $min_password_length : 8; ?>" required>
    </div>
    <?php if(isset($user_id)): ?>
    <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
    <?php endif; ?>
    <div class="mt-5">
        <button type="submit" class="btn btn-lg btn-primary w-100">Ubah Password</button>
    </div>
</form>

<div class="mt-5 text-muted">
    <a href="<?php echo base_url('dashboard-v2/dashboard'); ?>" class="fw-bold">Kembali ke Dashboard</a>
</div>
