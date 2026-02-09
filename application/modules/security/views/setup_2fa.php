<?php
$has_2fa = isset($has_2fa) && $has_2fa;
$email = isset($email) ? $email : '';
?>
<h2 class="fs-20 fw-bolder mb-4">Bumi Perwira</h2>
<h4 class="fs-13 fw-bold mb-2">Google Authenticator (2FA)</h4>
<p class="fs-12 fw-medium text-muted">Tambah keamanan akun dengan verifikasi dua faktor. Setelah diaktifkan, setiap login akan meminta kode dari aplikasi <strong>Google Authenticator</strong>.</p>

<?php if ($this->session->flashdata('success')): ?>
<div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
    <?php echo $this->session->flashdata('success'); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
<div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
    <?php echo $this->session->flashdata('error'); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if ($has_2fa): ?>
<div class="mt-4">
    <p class="text-success"><i class="feather icon-check-circle"></i> Google Authenticator aktif untuk akun ini.</p>
    <form action="<?php echo site_url('security/auth/setup_2fa'); ?>" method="post" class="mt-3">
        <input type="hidden" name="action" value="disable">
        <div class="mb-3">
            <label for="password_disable" class="form-label">Nonaktifkan 2FA (masukkan password Anda)</label>
            <input type="password" name="password_disable" id="password_disable" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-outline-danger">Nonaktifkan Google Authenticator</button>
    </form>
</div>
<?php else: ?>
<div class="mt-4">
    <p class="fw-bold">Langkah 1: Scan QR code dengan aplikasi Google Authenticator</p>
    <?php if (!empty($qr_url)): ?>
    <div class="mb-3">
        <img src="<?php echo htmlspecialchars($qr_url); ?>" alt="QR Code" class="img-fluid border">
    </div>
    <?php endif; ?>
    <p class="small text-muted">Atau masukkan kode rahasia secara manual: <code><?php echo htmlspecialchars(isset($ga_secret) ? $ga_secret : ''); ?></code></p>
    <p class="fw-bold mt-4">Langkah 2: Masukkan kode 6 digit dari aplikasi</p>
    <form action="<?php echo site_url('security/auth/setup_2fa'); ?>" method="post">
        <input type="hidden" name="action" value="enable">
        <div class="mb-3">
            <input type="text" name="code" class="form-control" placeholder="000000" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" required>
        </div>
        <button type="submit" class="btn btn-primary">Aktifkan Google Authenticator</button>
    </form>
</div>
<?php endif; ?>

<div class="mt-5">
    <a href="<?php echo site_url('dashboard-v2/dashboard'); ?>" class="text-muted">&larr; Kembali ke Dashboard</a>
</div>
