  <!-- Footer -->
   <center>
  <footer class="nxl-footer">
    <div class="footer-wrapper">
      <div class="footer-left">
        <strong>Copyright &copy; <?php echo date('Y'); ?> <a href="#">SysKeuangan</a>.</strong>
        All rights reserved.
      </div>
      <div class="footer-right">
        <b>Version 2.1</b> <?php echo $this->config->item('app_version'); ?>
      </div>
    </div>
  </footer>
</center>

<!-- ./nxl-wrapper -->

<!-- jQuery -->
<script src="<?php echo base_url('assets/duralux/vendors/js/jquery.min.js'); ?>"></script>
<!-- Bootstrap JS -->
<script src="<?php echo base_url('assets/duralux/vendors/js/bootstrap.min.js'); ?>"></script>
<!-- Vendors JS (must be loaded first after jQuery/Bootstrap) -->
<script src="<?php echo base_url('assets/duralux/vendors/js/vendors.min.js'); ?>"></script>
<!-- DataTables -->
<script src="<?php echo base_url('assets/duralux/vendors/js/dataTables.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/duralux/vendors/js/dataTables.bs5.min.js'); ?>"></script>
<!-- Moment.js (required for daterangepicker) -->
<script src="<?php echo base_url('assets/duralux/vendors/js/moment.min.js'); ?>"></script>
<!-- Date Range Picker (must be loaded before dashboard-init) -->
<script src="<?php echo base_url('assets/duralux/vendors/js/daterangepicker.min.js'); ?>"></script>
<!-- Bootstrap Datepicker -->
<script src="<?php echo base_url('assets/plugins/datepicker/bootstrap-datepicker.js'); ?>"></script>
<!-- Select2 -->
<script src="<?php echo base_url('assets/duralux/vendors/js/select2.min.js'); ?>"></script>
<!-- SweetAlert2 -->
<script src="<?php echo base_url('assets/duralux/vendors/js/sweetalert2.min.js'); ?>"></script>
<!-- ApexCharts (if needed) -->
<script src="<?php echo base_url('assets/duralux/vendors/js/apexcharts.min.js'); ?>"></script>
<!-- Chart.js -->
<script src="<?php echo base_url('assets/plugins/Chart.js/Chart.min.js'); ?>"></script>
<!-- jQuery Confirm (optional, for confirm dialogs) -->
<script src="<?php echo base_url('assets/plugins/jquery-confirm/jquery-confirm.min.js'); ?>"></script>
<!-- Circle Progress -->
<script src="<?php echo base_url('assets/duralux/vendors/js/circle-progress.min.js'); ?>"></script>
<!-- Common Init -->
<script src="<?php echo base_url('assets/duralux/js/common-init.min.js'); ?>"></script>
<!-- Dashboard Init (requires daterangepicker - must be loaded after daterangepicker) -->
<script src="<?php echo base_url('assets/duralux/js/dashboard-init.min.js'); ?>"></script>
<!-- Theme Customizer Init -->
<script src="<?php echo base_url('assets/duralux/js/theme-customizer-init.min.js'); ?>"></script>
<!-- Custom JS -->
<script src="<?php echo base_url('assets/custom/custom.js'); ?>"></script>
 

<?php if (isset($js)): ?>
  <?php foreach($js as $script): ?>
    <script src="<?php echo base_url($script); ?>"></script>
  <?php endforeach; ?>
<?php endif; ?>

<script>
   function showAlert(type, message) {
    if (typeof Swal !== 'undefined') {
      Swal.fire({
        icon: type === 'success' ? 'success' : 'error',
        title: type === 'success' ? 'Berhasil' : 'Error',
        text: message
      });
    } else {
      alert(message);
    }
  }
  $(function () {
    // Initialize Select2 (only if library is available and elements exist)
    if (typeof $.fn.select2 !== 'undefined' && $('.select2').length > 0) {
      $('.select2').select2({
        theme: 'bootstrap-5'
      });
    }
    
    // Initialize DataTables (only if library is available and elements exist, and not already initialized)
    if (typeof $.fn.DataTable !== 'undefined' && $('.datatable').length > 0) {
      $('.datatable').each(function() {
        if (!$.fn.DataTable.isDataTable(this)) {
          $(this).DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            "language": {
              "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json"
            }
          });
        }
      });
    }

    // Fullscreen toggle
    $('#fullscreen-toggle').on('click', function() {
      if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen();
      } else {
        document.exitFullscreen();
      }
    });
  });
</script>

</body>
</html>
