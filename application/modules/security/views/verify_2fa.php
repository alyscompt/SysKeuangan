<h2 class="fs-20 fw-bolder mb-4">Bumi Perwira</h2>
<h4 class="fs-13 fw-bold mb-2">Verifikasi dua faktor</h4>
<p class="fs-12 fw-medium text-muted">Masukkan kode 6 digit dari aplikasi <strong>Google Authenticator</strong> (atau aplikasi TOTP lain) di ponsel Anda.</p>

<?php if ($this->session->flashdata('error')): ?>
<div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
    <?php echo $this->session->flashdata('error'); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<form action="<?php echo site_url('security/auth/verify_2fa'); ?>" method="post" class="w-100 mt-4 pt-2">
    <div class="mb-4">
        <label for="code" class="form-label">Kode verifikasi</label>
        <input type="text" name="code" id="code" class="form-control form-control-lg text-center" placeholder="000000" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" autocomplete="one-time-code" required autofocus>
        <small class="text-muted">Buka aplikasi Google Authenticator dan masukkan kode yang tampil.</small>
    </div>
    <div class="mt-4">
        <button type="submit" class="btn btn-lg btn-primary w-100">Verifikasi &amp; Masuk</button>
    </div>
</form>

<div class="mt-4 text-center">
    <a href="<?php echo site_url('security/auth'); ?>" class="text-muted">Batal dan kembali ke login</a>
</div>

<script>
document.getElementById('code').addEventListener('input', function() {
    this.value = this.value.replace(/\D/g, '').slice(0, 6);
});
</script>
