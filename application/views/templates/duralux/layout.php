<?php
$this->load->view('templates/duralux/header');
$this->load->view('templates/duralux/sidebar');
$this->load->view('templates/duralux/navbar');

?>

<!-- Main Content -->
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10"><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo site_url('dashboard-v2/dashboard'); ?>">Home</a></li>
                    <?php if (isset($breadcrumb)): ?>
                        <?php foreach($breadcrumb as $item): ?>
                            <?php if (isset($item['url'])): ?>
                                <li class="breadcrumb-item"><a href="<?php echo site_url($item['url']); ?>"><?php echo $item['title']; ?></a></li>
                            <?php else: ?>
                                <li class="breadcrumb-item"><?php echo $item['title']; ?></li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="breadcrumb-item"><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <!-- [ page-header ] end -->
        
        <!-- [ Main Content ] start -->
        <div class="main-content">
            <?php echo $content; ?>
        </div>
        <!-- [ Main Content ] end -->
    </div>
</main>
<!-- [ Main Content ] end -->

<?php $this->load->view('templates/duralux/footer'); ?>
