<h2 class="fs-20 fw-bolder mb-4">Sistem Keuangan</h2>
<h4 class="fs-13 fw-bold mb-2">Login to your account</h4>
<p class="fs-12 fw-medium text-muted">Thank you for getting back to <strong>Bumi Perwira</strong> web applications, let's access our the best recommendation for you.</p>

<?php if(isset($message) && $message): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?php echo $message; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<form action="<?php echo base_url('security/auth/check'); ?>" method="post" class="w-100 mt-4 pt-2">
    <div class="mb-4">
        <input type="email" name="email" class="form-control" placeholder="Email or Username" required>
    </div>
    <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
    </div>
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="rememberMe" name="remember" value="1" checked>
                <label class="form-check-label c-pointer" for="rememberMe">Remember Me</label>
            </div>
        </div>
        <div>
            <a href="<?php echo base_url('security/auth/forgot'); ?>" class="fs-11 text-primary">Lupa password?</a>
        </div>
    </div>
    <?php if (!empty($recaptcha_site_key)): ?>
    <div class="mb-3 mt-3">
        <div class="g-recaptcha" data-sitekey="<?php echo htmlspecialchars($recaptcha_site_key); ?>"></div>
        <small class="text-muted">Verifikasi bahwa Anda bukan robot</small>
    </div>
    <?php endif; ?>
    <div class="mt-5">
        <button type="submit" class="btn btn-lg btn-primary w-100">Login</button>
    </div>
</form>
<!-- 
<div class="w-100 mt-5 text-center mx-auto">
    <div class="mb-4 border-bottom position-relative">
        <span class="small py-1 px-3 text-uppercase text-muted bg-white position-absolute translate-middle">or</span>
    </div>
   
</div> -->

<!-- <div class="mt-5 text-muted">
    <span>Don't have an account?</span>
    <a href="<?php echo base_url('security/auth/register'); ?>" class="fw-bold">Create an Account</a>
</div>
 -->