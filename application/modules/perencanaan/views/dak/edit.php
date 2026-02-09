<div class="row">
  <div class="col-md-10 offset-md-1">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Edit DAK</h3>
      </div>
      <form action="<?php echo site_url('perencanaan/dak/edit/'.$dak->id); ?>" method="post" id="dakForm">
        <div class="card-body">
          <div class="form-group">
            <label for="tahun" class="required-field">Tahun</label>
            <input type="number" class="form-control" id="tahun" name="tahun" value="<?php echo $dak->tahun; ?>" required>
          </div>
          <div class="form-group">
            <label for="kode_dak" class="required-field">Kode DAK</label>
            <input type="text" class="form-control" id="kode_dak" name="kode_dak" value="<?php echo $dak->kode_dak; ?>" required>
          </div>
          <div class="form-group">
            <label for="nama_dak" class="required-field">Nama DAK</label>
            <input type="text" class="form-control" id="nama_dak" name="nama_dak" value="<?php echo $dak->nama_dak; ?>" required>
          </div>
          <div class="form-group">
            <label for="jenis" class="required-field">Jenis</label>
            <select class="form-control" id="jenis" name="jenis" required>
              <option value="fisik" <?php echo $dak->jenis == 'fisik' ? 'selected' : ''; ?>>Fisik</option>
              <option value="non_fisik" <?php echo $dak->jenis == 'non_fisik' ? 'selected' : ''; ?>>Non Fisik</option>
            </select>
          </div>
          <div class="form-group">
            <label for="skpd_id" class="required-field">SKPD</label>
            <select class="form-control select2" id="skpd_id" name="skpd_id" required>
              <option value="">Pilih SKPD</option>
              <?php foreach($skpd_list as $skpd): ?>
                <option value="<?php echo $skpd->id; ?>" <?php echo $dak->skpd_id == $skpd->id ? 'selected' : ''; ?>><?php echo $skpd->nama_skpd; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label for="subkegiatan_id" class="required-field">Sub Kegiatan</label>
            <select class="form-control select2" id="subkegiatan_id" name="subkegiatan_id" required>
              <option value="">Pilih Sub Kegiatan</option>
              <?php foreach($subkegiatan_list as $sub): ?>
                <option value="<?php echo $sub->id; ?>" <?php echo $dak->subkegiatan_id == $sub->id ? 'selected' : ''; ?>>
                  <?php echo $sub->kode_subkegiatan . ' - ' . $sub->nama_subkegiatan; ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label for="pagu_anggaran" class="required-field">Pagu Anggaran (Rp)</label>
            <input type="number" step="0.01" class="form-control" id="pagu_anggaran" name="pagu_anggaran" value="<?php echo $dak->pagu_anggaran; ?>" required>
          </div>
          <div class="form-group">
            <label for="lokasi">Lokasi</label>
            <input type="text" class="form-control" id="lokasi" name="lokasi" value="<?php echo $dak->lokasi; ?>">
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="<?php echo site_url('perencanaan/dak'); ?>" class="btn btn-default">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  $('#dakForm').on('submit', function(e) {
    e.preventDefault();
    submitForm('dakForm');
  });
});
</script>

