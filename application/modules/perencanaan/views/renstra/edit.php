<div class="row">
  <div class="col-md-10 offset-md-1">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Edit Renstra SKPD</h3>
      </div>
      <form action="<?php echo site_url('perencanaan/renstra/edit/'.$renstra->id); ?>" method="post" id="renstraForm">
        <div class="card-body">
          <div class="form-group">
            <label for="skpd_id" class="required-field">SKPD</label>
            <select class="form-control select2" id="skpd_id" name="skpd_id" required>
              <option value="">Pilih SKPD</option>
              <?php foreach($skpd_list as $skpd): ?>
                <option value="<?php echo $skpd->id; ?>" <?php echo $renstra->skpd_id == $skpd->id ? 'selected' : ''; ?>><?php echo $skpd->nama_skpd; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="tahun_awal" class="required-field">Tahun Awal</label>
                <input type="number" class="form-control" id="tahun_awal" name="tahun_awal" value="<?php echo $renstra->tahun_awal; ?>" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="tahun_akhir" class="required-field">Tahun Akhir</label>
                <input type="number" class="form-control" id="tahun_akhir" name="tahun_akhir" value="<?php echo $renstra->tahun_akhir; ?>" required>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label for="visi">Visi</label>
            <textarea class="form-control" id="visi" name="visi" rows="2"><?php echo $renstra->visi; ?></textarea>
          </div>
          <div class="form-group">
            <label for="misi">Misi</label>
            <textarea class="form-control" id="misi" name="misi" rows="3"><?php echo $renstra->misi; ?></textarea>
          </div>
          <div class="form-group">
            <label for="tujuan" class="required-field">Tujuan</label>
            <textarea class="form-control" id="tujuan" name="tujuan" rows="3" required><?php echo $renstra->tujuan; ?></textarea>
          </div>
          <div class="form-group">
            <label for="sasaran" class="required-field">Sasaran</label>
            <textarea class="form-control" id="sasaran" name="sasaran" rows="3" required><?php echo $renstra->sasaran; ?></textarea>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="<?php echo site_url('perencanaan/renstra'); ?>" class="btn btn-default">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  $('#renstraForm').on('submit', function(e) {
    e.preventDefault();
    submitForm('renstraForm');
  });
});
</script>

