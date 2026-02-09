<div class="row">
  <div class="col-md-10 offset-md-1">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Edit RKPD</h3>
      </div>
      <form action="<?php echo site_url('perencanaan/rkpd/edit/'.$rkpd->id); ?>" method="post" id="rkpdForm">
        <div class="card-body">
          <div class="form-group">
            <label for="tahun" class="required-field">Tahun</label>
            <input type="number" class="form-control" id="tahun" name="tahun" value="<?php echo $rkpd->tahun; ?>" required>
          </div>
          <div class="form-group">
            <label for="subkegiatan_id" class="required-field">Sub Kegiatan</label>
            <select class="form-control select2" id="subkegiatan_id" name="subkegiatan_id" required>
              <option value="">Pilih Sub Kegiatan</option>
              <?php foreach($subkegiatan_list as $sub): ?>
                <option value="<?php echo $sub->id; ?>" <?php echo $rkpd->subkegiatan_id == $sub->id ? 'selected' : ''; ?>>
                  <?php echo $sub->kode_subkegiatan . ' - ' . $sub->nama_subkegiatan; ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label for="pagu_anggaran" class="required-field">Pagu Anggaran (Rp)</label>
            <input type="number" step="0.01" class="form-control" id="pagu_anggaran" name="pagu_anggaran" value="<?php echo $rkpd->pagu_anggaran; ?>" required>
          </div>
          <div class="form-group">
            <label for="tipe" class="required-field">Tipe</label>
            <select class="form-control" id="tipe" name="tipe" required>
              <option value="induk" <?php echo $rkpd->tipe == 'induk' ? 'selected' : ''; ?>>Induk</option>
              <option value="perubahan" <?php echo $rkpd->tipe == 'perubahan' ? 'selected' : ''; ?>>Perubahan</option>
            </select>
          </div>
          <div class="form-group">
            <label for="status">Status</label>
            <select class="form-control" id="status" name="status">
              <option value="draft" <?php echo $rkpd->status == 'draft' ? 'selected' : ''; ?>>Draft</option>
              <option value="disetujui" <?php echo $rkpd->status == 'disetujui' ? 'selected' : ''; ?>>Disetujui</option>
              <option value="ditolak" <?php echo $rkpd->status == 'ditolak' ? 'selected' : ''; ?>>Ditolak</option>
            </select>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="<?php echo site_url('perencanaan/rkpd'); ?>" class="btn btn-default">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  $('#rkpdForm').on('submit', function(e) {
    e.preventDefault();
    submitForm('rkpdForm');
  });
});
</script>

