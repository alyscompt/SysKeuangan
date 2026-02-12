<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>SysKeuangan | Log in</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo base_url('https://bumi-perwira.com/assets/images/bumi_perwira_logo.png'); ?>" />
    <!-- Bootstrap CSS -->
    <link href="<?php echo base_url('assets/duralux/css/bootstrap.min.css') ?>" rel="stylesheet" type="text/css" />
    <!-- Theme CSS -->
    <link href="<?php echo base_url('assets/duralux/css/theme.min.css') ?>" rel="stylesheet" type="text/css" />
    <!-- Font Awesome -->
    <link href="<?php echo base_url('assets/duralux/vendors/css/fontawesome.min.css') ?>" rel="stylesheet" type="text/css" />
    <!-- Feather Icons -->
    <link href="<?php echo base_url('assets/duralux/vendors/css/feather.min.css') ?>" rel="stylesheet" type="text/css" />
    <!-- Vendors CSS -->
    <link href="<?php echo base_url('assets/duralux/vendors/css/vendors.min.css') ?>" rel="stylesheet" type="text/css" />
    <!-- Toastr -->
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
    <?php if (!empty($recaptcha_site_key)): ?>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <?php endif; ?>
</head>

<body>
    <!-- Main Content -->
    <main class="auth-creative-wrapper">
        <div class="auth-creative-inner">
            <div class="creative-card-wrapper">
                <div class="card my-4 overflow-hidden" style="z-index: 1">
                    <div class="row flex-1 g-0">
                        <!-- Left Column - Login Form -->
                        <div class="col-lg-6 h-100 my-auto order-1 order-lg-0">
                            <div class="wd-50 bg-white p-2 rounded-circle shadow-lg position-absolute translate-middle top-50 start-50 d-none d-lg-block">
                                <center><i class="fas fa-user"></i></center>
                            </div>
                            <div class="creative-card-body card-body p-sm-5">
                                <!-- template -->
                                <?php
                                $view_data = isset($data) ? $data : [];
                                $this->load->view($page, $view_data);
                                ?>
                                <!-- template -->
                            </div>
                        </div>
                        <!-- Right Column - Image -->
                        <div class="col-lg-6 bg-primary order-0 order-lg-1">
                            <div class="h-100 d-flex align-items-center justify-content-center">
                                <img src="<?php echo base_url('assets/images/bumi_perwira_logo.png'); ?>" alt="E-MONEVA" class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- jQuery -->
    <script src="<?php echo base_url('assets/duralux/vendors/js/jquery.min.js') ?>"></script>
    <!-- Bootstrap JS -->
    <script src="<?php echo base_url('assets/duralux/vendors/js/bootstrap.min.js') ?>"></script>
    <!-- Vendors JS -->
    <script src="<?php echo base_url('assets/duralux/vendors/js/vendors.min.js') ?>"></script>
    <!-- Common Init -->
    <script src="<?php echo base_url('assets/duralux/js/common-init.min.js') ?>"></script>
    <!-- Toastr -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

    <script>
        <?php 
        $success = $this->session->flashdata('success');
        $error = $this->session->flashdata('error');
        $warning = $this->session->flashdata('warning');
        $info = $this->session->flashdata('info');
        ?>
        <?php if (!empty($success)) { ?>
            if (typeof toastr !== 'undefined') {
                toastr.success("<?php echo addslashes($success); ?>");
            } else {
                alert("<?php echo addslashes($success); ?>");
            }
        <?php } ?>
        <?php if (!empty($error)) { ?>
            if (typeof toastr !== 'undefined') {
                toastr.error("<?php echo addslashes($error); ?>");
            } else {
                alert("<?php echo addslashes($error); ?>");
            }
        <?php } ?>
        <?php if (!empty($warning)) { ?>
            if (typeof toastr !== 'undefined') {
                toastr.warning("<?php echo addslashes($warning); ?>");
            } else {
                alert("<?php echo addslashes($warning); ?>");
            }
        <?php } ?>
        <?php if (!empty($info)) { ?>
            if (typeof toastr !== 'undefined') {
                toastr.info("<?php echo addslashes($info); ?>");
            } else {
                alert("<?php echo addslashes($info); ?>");
            }
        <?php } ?>
    </script>

</body>

</html>
