<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo isset($title) ? $title : 'SysKeuangan'; ?> | <?php echo $this->config->item('app_name'); ?></title>
    <!--! BEGIN: Favicon-->
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo base_url('assets/images/bumi_perwira_logo.png'); ?>" />
    <!--! END: Favicon-->
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="<?php echo base_url('assets/duralux/css/bootstrap.min.css'); ?>">
  <!-- Theme CSS -->
  <link rel="stylesheet" href="<?php echo base_url('assets/duralux/css/theme.min.css'); ?>">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo base_url('assets/duralux/vendors/css/fontawesome.min.css'); ?>">
  <!-- Feather Icons -->
  <link rel="stylesheet" href="<?php echo base_url('assets/duralux/vendors/css/feather.min.css'); ?>">
  <!-- DataTables -->
  <link rel="stylesheet" href="<?php echo base_url('assets/duralux/vendors/css/dataTables.bs5.min.css'); ?>">
  <!-- Select2 -->
  <link rel="stylesheet" href="<?php echo base_url('assets/duralux/vendors/css/select2.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo base_url('assets/duralux/vendors/css/select2-theme.min.css'); ?>">
  <!-- Date Range Picker -->
  <link rel="stylesheet" href="<?php echo base_url('assets/duralux/vendors/css/daterangepicker.min.css'); ?>">
  <!-- Bootstrap Datepicker -->
  <link rel="stylesheet" href="<?php echo base_url('assets/plugins/datepicker/datepicker3.css'); ?>">
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="<?php echo base_url('assets/duralux/vendors/css/sweetalert2.min.css'); ?>">
  <!-- jQuery Confirm -->
  <link rel="stylesheet" href="<?php echo base_url('assets/plugins/jquery-confirm/jquery-confirm.min.css'); ?>">
  <!-- Vendors CSS -->
  <link rel="stylesheet" href="<?php echo base_url('assets/duralux/vendors/css/vendors.min.css'); ?>">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="<?php echo base_url('assets/custom/custom.css'); ?>">

  
  
  <?php if (isset($css)): ?>
    <?php foreach($css as $style): ?>
      <link rel="stylesheet" href="<?php echo base_url($style); ?>">
    <?php endforeach; ?>
  <?php endif; ?>
</head>
<body>

