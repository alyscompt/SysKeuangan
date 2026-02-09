<?php if ($this->session->flashdata('success')): ?>
<div class="row">
  <div class="col-12">
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="fas fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  </div>
</div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
<div class="row">
  <div class="col-12">
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <i class="fas fa-exclamation-circle"></i> <?php echo $this->session->flashdata('error'); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  </div>
</div>
<?php endif; ?>

<?php if ($this->session->flashdata('warning')): ?>
<div class="row">
  <div class="col-12">
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
      <i class="fas fa-exclamation-triangle"></i> <?php echo $this->session->flashdata('warning'); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  </div>
</div>
<?php endif; ?>

<?php if ($this->session->flashdata('info')): ?>
<div class="row">
  <div class="col-12">
    <div class="alert alert-info alert-dismissible fade show" role="alert">
      <i class="fas fa-info-circle"></i> <?php echo $this->session->flashdata('info'); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  </div>
</div>
<?php endif; ?>

<?php if (!empty($import_errors)): ?>
<div class="row">
  <div class="col-12">
    <div class="alert alert-warning alert-dismissible fade show">
      <h5><i class="icon fas fa-exclamation-triangle"></i> Detail Error Import</h5>
      <ul class="mb-0">
        <?php foreach($import_errors as $error): ?>
          <li><?php echo $error; ?></li>
        <?php endforeach; ?>
      </ul>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  </div>
</div>
<?php endif; ?>

<div class="row">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Import Excel dari SIPD</h3>
      </div>
      <div class="card-body">
        <p>Upload file Excel untuk mengimport data Sub Kegiatan dari SIPD</p>
        <p class="text-muted small">
          Format kolom: Kode | Jenis | Penanggung Jawab | Sub Kegiatan | Kode | Sub Kegiatan | Indikator | Satuan | Keterangan | Keterangan
        </p>
        <a href="<?php echo site_url('integrasi/import_excel'); ?>" class="btn btn-primary">
          <i class="fas fa-upload"></i> Import Excel
        </a>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Sinkronisasi Bipa4</h3>
      </div>
      <div class="card-body">
        <p>Sinkronkan data secara realtime dari Bipa4</p>
        <a href="<?php echo site_url('integrasi/sync_bipa4'); ?>" class="btn btn-success" onclick="return confirm('Apakah Anda yakin akan menyinkronkan data dari Bipa4?')">
          <i class="fas fa-sync"></i> Sinkronkan
        </a>
      </div>
    </div>
  </div>
</div>

