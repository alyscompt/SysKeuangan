<div class="row">
  <div class="col-md-10 offset-md-1">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Edit RPJMD</h3>
      </div>
      <form action="<?php echo site_url('perencanaan/rpjmd/edit/'.$rpjmd->id); ?>" method="post" id="rpjmdForm">
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="tahun_awal" class="required-field">Tahun Awal</label>
                <input type="number" class="form-control" id="tahun_awal" name="tahun_awal" value="<?php echo $rpjmd->tahun_awal; ?>" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="tahun_akhir" class="required-field">Tahun Akhir</label>
                <input type="number" class="form-control" id="tahun_akhir" name="tahun_akhir" value="<?php echo $rpjmd->tahun_akhir; ?>" required>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label for="tujuan" class="required-field">Tujuan</label>
            <textarea class="form-control" id="tujuan" name="tujuan" rows="3" required><?php echo $rpjmd->tujuan; ?></textarea>
          </div>
          <div class="form-group">
            <label for="sasaran" class="required-field">Sasaran</label>
            <textarea class="form-control" id="sasaran" name="sasaran" rows="3" required><?php echo $rpjmd->sasaran; ?></textarea>
          </div>
          <div class="form-group">
            <label for="indikator_sasaran">Indikator Sasaran</label>
            <textarea class="form-control" id="indikator_sasaran" name="indikator_sasaran" rows="2"><?php echo $rpjmd->indikator_sasaran; ?></textarea>
          </div>
          <div class="row">
            <div class="col-md-8">
              <div class="form-group">
                <label for="target_sasaran">Target Sasaran</label>
                <input type="number" step="0.01" class="form-control" id="target_sasaran" name="target_sasaran" value="<?php echo $rpjmd->target_sasaran; ?>">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label for="satuan_target">Satuan</label>
                <input type="text" class="form-control" id="satuan_target" name="satuan_target" value="<?php echo $rpjmd->satuan_target; ?>">
              </div>
            </div>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="<?php echo site_url('perencanaan/rpjmd'); ?>" class="btn btn-default">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  $('#rpjmdForm').on('submit', function(e) {
    e.preventDefault();
    submitForm('rpjmdForm');
  });
});
</script>

