<?php
$this->load->view('templates/adminlte/header');
$this->load->view('templates/adminlte/navbar');
$this->load->view('templates/adminlte/sidebar');
?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo site_url('dashboard'); ?>">Home</a></li>
              <?php if (isset($breadcrumb)): ?>
                <?php foreach($breadcrumb as $item): ?>
                  <?php if (isset($item['url'])): ?>
                    <li class="breadcrumb-item"><a href="<?php echo site_url($item['url']); ?>"><?php echo $item['title']; ?></a></li>
                  <?php else: ?>
                    <li class="breadcrumb-item active"><?php echo $item['title']; ?></li>
                  <?php endif; ?>
                <?php endforeach; ?>
              <?php else: ?>
                <li class="breadcrumb-item active"><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></li>
              <?php endif; ?>
            </ol>
          </div>
        </div>
      </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <?php echo $content; ?>
      </div>
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

<?php $this->load->view('templates/adminlte/footer'); ?>


