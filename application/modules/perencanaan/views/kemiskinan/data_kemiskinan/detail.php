<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Detail Data Kemiskinan</h3>
        <div class="card-tools">
          <a href="<?php echo site_url('perencanaan/kemiskinan/data_kemiskinan'); ?>" class="btn btn-default btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
          </a>
        </div>
      </div>
      <div class="card-body">
        <?php if (isset($data)): ?>
        <div class="row">
          <div class="col-md-6">
            <h5>Informasi Dasar</h5>
            <table class="table table-bordered">
              <tr>
                <th width="40%">ID Sasaran</th>
                <td><?php echo $data->id_sasaran; ?></td>
              </tr>
              <tr>
                <th>NIK</th>
                <td><?php echo $data->NIK; ?></td>
              </tr>
              <tr>
                <th>NO KK</th>
                <td><?php echo $data->NO_KK; ?></td>
              </tr>
              <tr>
                <th>Nama Lengkap</th>
                <td><?php echo $data->NAMA_LGKP; ?></td>
              </tr>
              <tr>
                <th>Alamat</th>
                <td><?php echo $data->ALAMAT; ?></td>
              </tr>
              <tr>
                <th>RT/RW</th>
                <td><?php echo $data->NO_RT; ?>/<?php echo $data->NO_RW; ?></td>
              </tr>
              <tr>
                <th>Kecamatan</th>
                <td><?php echo $data->nama_kecamatan; ?></td>
              </tr>
              <tr>
                <th>Desa/Kelurahan</th>
                <td><?php echo $data->nama_desa; ?></td>
              </tr>
            </table>
          </div>
          <div class="col-md-6">
            <h5>Informasi Tambahan</h5>
            <table class="table table-bordered">
              <tr>
                <th width="40%">Jenis Kelamin</th>
                <td><?php echo $data->JENIS_KLMIN; ?></td>
              </tr>
              <tr>
                <th>Umur</th>
                <td><?php echo $data->r407_umur; ?> tahun</td>
              </tr>
              <tr>
                <th>Status Pernikahan</th>
                <td><?php echo $data->STAT_KWN; ?></td>
              </tr>
              <tr>
                <th>Status Keluarga</th>
                <td><?php echo isset($data->status_keluarga) ? $data->status_keluarga : '-'; ?></td>
              </tr>
              <tr>
                <th>Status Kesejahteraan</th>
                <td><?php echo isset($data->status_kesejahteraan) ? $data->status_kesejahteraan : '-'; ?></td>
              </tr>
              <tr>
                <th>Pendidikan</th>
                <td><?php echo isset($data->r413_jenjang_pendidikan_tertinggi_yang_pernah_sedang_diduduki) ? $data->r413_jenjang_pendidikan_tertinggi_yang_pernah_sedang_diduduki : '-'; ?></td>
              </tr>
              <tr>
                <th>Pekerjaan</th>
                <td><?php echo isset($data->r416a_apakah_bekerja_membantu_bekerja_selama_seminggu_yang_lalu) ? $data->r416a_apakah_bekerja_membantu_bekerja_selama_seminggu_yang_lalu : '-'; ?></td>
              </tr>
            </table>
          </div>
        </div>
        <?php else: ?>
        <div class="alert alert-danger">Data tidak ditemukan.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
