<div class="row">
  <div class="col-md-10 offset-md-1">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Tambah Rekomendasi</h3>
      </div>
      <form action="<?php echo site_url('rekomendasi/store'); ?>" method="post" id="rekomendasiForm">
        <div class="card-body">
          <div class="form-group">
            <label for="judul_rekomendasi" class="required-field">Judul Rekomendasi</label>
            <input type="text" class="form-control" id="judul_rekomendasi" name="judul_rekomendasi" required>
          </div>
          
          <div class="form-group">
            <label for="skpd_id" class="required-field">SKPD</label>
            <select class="form-control select2" id="skpd_id" name="skpd_id" required>
              <option value="">Pilih SKPD</option>
              <?php if (isset($skpd_list)): ?>
                <?php foreach($skpd_list as $skpd): ?>
                  <option value="<?php echo $skpd->id; ?>"><?php echo $skpd->nama_skpd; ?></option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>

          <div class="form-group">
            <label for="subkegiatan_id" class="required-field">Sub Kegiatan</label>
            <select class="form-control select2" id="subkegiatan_id" name="subkegiatan_id" required>
              <option value="">Pilih Sub Kegiatan</option>
              <?php if (isset($subkegiatan_list)): ?>
                <?php foreach($subkegiatan_list as $sub): ?>
                  <option value="<?php echo $sub->id; ?>">
                    <?php echo (isset($sub->kode_subkegiatan) ? $sub->kode_subkegiatan . ' - ' : '') . $sub->nama_subkegiatan; ?>
                  </option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>

          <div class="form-group">
            <label for="jenis" class="required-field">Jenis</label>
            <select class="form-control" id="jenis" name="jenis" required>
              <option value="">Pilih Jenis</option>
              <option value="perbaikan">Perbaikan</option>
              <option value="peningkatan">Peningkatan</option>
              <option value="evaluasi">Evaluasi</option>
              <option value="lainnya">Lainnya</option>
            </select>
          </div>

          <div class="form-group">
            <label for="status">Status</label>
            <select class="form-control" id="status" name="status">
              <option value="draft">Draft</option>
              <option value="diajukan">Diajukan</option>
              <option value="disetujui">Disetujui</option>
              <option value="ditolak">Ditolak</option>
            </select>
          </div>

          <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5"></textarea>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="<?php echo site_url('rekomendasi'); ?>" class="btn btn-default">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  // Initialize Select2 if available
  if (typeof $.fn.select2 !== 'undefined') {
    $('.select2').select2({
      theme: 'bootstrap-5'
    });
  }
});
</script>
