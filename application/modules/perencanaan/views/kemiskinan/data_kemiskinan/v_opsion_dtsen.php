<!-- TOASTR CSS -->
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<!-- jQuery must be loaded first -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- TOASTR JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<div class="card card-primary card-outline "> 
  <div class="card-header">
    <h4 class="card-title"><i class="fas fa-filter"></i>Prelist KPM Program Penanganan Kemiskinan</h4>
    <div class="card-tools">
      <div class="
      card-tools">
          <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i></button>
      </div>
    </div>
  </div>
  <div class="card-body">
<div class="row"> 
   <div class="col-md-3">
    <label >NIK</label>
    <input type="text" id="searchNik" class="form-control form-control-sm" placeholder="Cari NIK..."></div>
      <div class="col-md-3"><label >Nama</label><input type="text" id="searchName" class="form-control form-control-sm" placeholder="Cari Nama..."></div>
      <div class="col-md-3">   <label >Kecamatan</label>
        <?php echo form_dropdown('searchUnit',$opt_kecamatan,'','class="form-control form-control-sm" id="searchUnit"');?></div>
        <div class="col-md-3"><label >Desa/Kelurahan</label>
        <select id="searchDeskel" class="form-control form-control-sm shadow-sm" disabled>
                    <option value="">-- Pilih Desa --</option>
                </select>   
        
    </div>
     
  </div>  <br/>
  <div class="row"> 
    <div class="col-md-3"> <label >Desil</label> 
        <?php echo form_dropdown('searchDesil',array(''=>'Pilih Desil','1'=>'Desil 1','2'=>'Desil 2','3'=>'Desil 3','4'=>'Desil 4','5'=>'Desil 5'),'','class="form-control form-control-sm" id="searchDesil"');?></div> 
         <div class="col-md-3">  
             <label for="filter_program_bantuan_id">Program Bantuan</label>
            <select class="form-control select2 form-control-sm" id="filter_program_bantuan_id" name="filter_program_bantuan_id" disabled title="Pilih Desa/Kelurahan terlebih dahulu">
              <option value="">Semua Program</option>
              <?php if (isset($program_list)): ?>
                <?php foreach($program_list as $program): ?>
                  <option value="<?php echo $program->id; ?>"><?php echo $program->nama; ?></option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
         </div>
         <div class="col-md-3">
             <label for="filter_indikator_logic">Logika Filter Indikator</label>
            <select class="form-control form-control-sm" id="filter_indikator_logic" name="filter_indikator_logic">
              <option value="and">AND (Semua Indikator Harus Sesuai)</option>
              <option value="or">OR (Salah Satu Indikator Sesuai)</option>
            </select>
         </div>
  </div>
  <br/>
  <div class="row"> 
 <div class="col-md-6">
    <button id="btnSearch" class="btn btn-info btn-sm"><i class="fas fa-search"></i>&nbsp;Tampilkan</button>
    <button id="btn_reset" class="btn btn-secondary px-4 ml-1 btn-sm">
                        <i class="fas fa-undo mr-1"></i> Reset
                    </button>
                     <?php if(!$this->ion_auth->in_group(array('desa','kecamatan','petugas_pkh'))){ ?>
                                 
                            <a class="btn btn-default btn-sm" href="javascript:void(0)" onclick="cekDataTarget()">
                                <i class="fa fa-list"></i>&nbsp;
                            Data Rekap Sasaran</a>
                               
                        <?php } ?>
 </div>

  </div>
  
 
  <br/><div class="table-responsive">
   <table class="table table-bordered mb-0 table-centered" id="userTable" style="width:100%">
  <!-- <table id="userTable" class="display" style="width:100%"> -->
    <thead>
      <tr><th>&nbsp;</th>
       <th>No</th>
                    <th>Nama & NIK</th>
                    <th>Alamat</th>
                    <th>Kecamatan, Desa/Kel</th>
                    <th>Bansos ( PBI, PKH, SEMBAKO )</th>
                    <th>Desil</th>
      </tr>
     
    </thead>
  </table></div>
  </div>
</div>



<script>
// Define site URL variable
var site = "<?php echo site_url(); ?>/";

var table;
$(document).ready(function() 
{
    // Program Bantuan hanya enable setelah Desa/Kelurahan dipilih
    function syncProgramBantuanState() {
        var deskelVal = $('#searchDeskel').val();
        var $programSelect = $('#filter_program_bantuan_id');
        if (deskelVal && deskelVal !== '') {
            $programSelect.prop('disabled', false).attr('title', '');
        } else {
            $programSelect.prop('disabled', true).attr('title', 'Pilih Desa/Kelurahan terlebih dahulu');
            $programSelect.val(null).trigger('change');
        }
    }
    syncProgramBantuanState();

    $(document).on('change', '#searchDeskel', function() {
        syncProgramBantuanState();
    });

    // Load indikator info when program is selected (without auto-apply filter)
    $('#filter_program_bantuan_id').on('change', function() {
      var programId = $(this).val();
      
      // Just show info, don't apply filter yet
      // Filter akan diterapkan ketika button "Tampilkan" diklik
      if (programId) {
        $.ajax({
          url: '<?php echo site_url("perencanaan/kemiskinan/data_kemiskinan/get_indikator_isian_by_program"); ?>',
          type: 'POST',
          data: { program_id: programId },
          dataType: 'json',
          success: function(response) {
            if (response.status === 'success' && response.data.length > 0) {
              // Show info about loaded indikator (optional, bisa dihapus jika tidak perlu)
              var indikatorCount = response.data.length;
              var uniqueIndikator = {};
              // Use kode_variabel from API response instead of nama_indikator
              $.each(response.data, function(index, item) {
                var kodeVar = item.kode_variabel || 'unknown';
                if (!uniqueIndikator[kodeVar]) {
                  uniqueIndikator[kodeVar] = true;
                }
              });
              var uniqueCount = Object.keys(uniqueIndikator).length;
              
              // Just show info, don't reload table
              // toastr.info('Program memiliki ' + indikatorCount + ' isian indikator dari ' + uniqueCount + ' indikator. Klik "Tampilkan" untuk menerapkan filter.');
              console.log('Loaded ' + indikatorCount + ' indikator isian for program ' + programId);
            } else {
              // No indikator configured
              // toastr.info('Program ini belum memiliki indikator yang dikonfigurasi.');
            }
          },
          error: function() {
            // Silent error, user will see when clicking "Tampilkan"
          }
        });
      }
    });

    table = $('#userTable').DataTable({
        processing: true,
        serverSide: true,
        searching: false,
        ajax: {
            url: "<?= base_url('perencanaan/kemiskinan/data_kemiskinan/ajax_dtsen_list') ?>",
            type: "POST",
            dataSrc: function(json) {
                // Display debug information if available
                if (json.debug) {
                    console.log('=== DEBUG INFO FROM GO API ===');
                    console.log('Program ID:', json.debug.program_id || '(not set)');
                    console.log('Indikator Logic:', json.debug.indikator_logic || '(not set)');
            console.log('Filter Applied:', json.debug.filter_applied);
            console.log('Use Potensi Sasaran:', json.debug.use_potensi_sasaran);
            console.log('Filters Applied:', json.debug.filters_applied || 0);
            console.log('Fields Not Found:', json.debug.fields_not_found || 0);
            console.log('Filter Data Found:', json.debug.filter_data_found);
            console.log('Filter Data Count:', json.debug.filter_data_count || 0);
            console.log('Database Used:', json.debug.database_used || '(not set)');
            console.log('Connection Status:', json.debug.connection_status || '(not set)');
            
            if (json.debug.filter_data_error) {
                console.error('Filter Data Error:', json.debug.filter_data_error);
            }
            
            if (json.debug.database_used && json.debug.database_used.indexOf('fallback') !== -1) {
                console.warn('⚠️ Using fallback database connection! This might cause filter data not to be found.');
                console.warn('⚠️ Expected: ugdk, Actual:', json.debug.database_used);
            }
            
            if (json.debug.filter_data) {
                console.log('Filter Data:', json.debug.filter_data);
            } else if (json.debug.program_id) {
                console.warn('⚠️ No filter data available for program_id:', json.debug.program_id);
                console.warn('⚠️ This means getIndikatorFilterDataByProgram did not find any data!');
            }
                    
                    if (json.debug.query) {
                        console.log('=== DATA QUERY ===');
                        console.log(json.debug.query);
                        console.log('Query Args:', json.debug.args || []);
                    }
                    
            if (json.debug.count_query) {
                console.log('=== COUNT QUERY ===');
                console.log(json.debug.count_query);
            }
            
            console.log('Total Rows:', json.recordsFiltered || json.total_rows || 0);
            console.log('Records Total:', json.recordsTotal || 0);
            console.log('Records Filtered:', json.recordsFiltered || 0);
            console.log('================================');
                    
                    // Show warning if filter was requested but not applied
                    var totalRows = json.recordsFiltered || json.total_rows || 0;
                    if (json.debug.program_id && !json.debug.filter_applied && totalRows > 500000) {
                        console.warn('⚠️ WARNING: Filter was requested but NOT applied! Total rows is very high:', totalRows);
                        if (json.debug.filter_data && Object.keys(json.debug.filter_data).length === 0) {
                            console.warn('⚠️ No filter data found for program_id:', json.debug.program_id);
                        }
                        if (json.debug.fields_not_found > 0) {
                            console.warn('⚠️ Fields not found:', json.debug.fields_not_found);
                        }
                    }
                }
                
                return json.data;
            },
            data: function (d) {
                var programId = $('#filter_program_bantuan_id').val();
                if (programId && programId !== '') {
                    d.program_bantuan_id = programId;
                    d._t = Date.now(); // cache-busting agar filter program benar-benar di-request ulang
                }
                
                var logic = $('#filter_indikator_logic').val();
                if (logic && logic !== '') {
                    d.indikator_logic = logic;
                } else {
                    d.indikator_logic = 'and';
                }
                
                var name = $('#searchName').val();
                if (name && name !== '') {
                    d.name = name;
                }
                
                var nik = $('#searchNik').val();
                if (nik && nik !== '') {
                    d.nik = nik;
                }
                
                var desil = $('#searchDesil').val();
                if (desil && desil !== '') {
                    d.desil = desil;
                }
                
                var kec = $('#searchUnit').val();
                if (kec && kec !== '') {
                    d.kec = kec;
                }
                
                var kel = $('#searchDeskel').val();
                if (kel && kel !== '') {
                    d.kel = kel;
                }
                
                // Debug logging
                console.log('DataTable filter values:', {
                    program_bantuan_id: d.program_bantuan_id || '(not set)',
                    indikator_logic: d.indikator_logic,
                    name: d.name || '(not set)',
                    nik: d.nik || '(not set)',
                    desil: d.desil || '(not set)',
                    kec: d.kec || '(not set)',
                    kel: d.kel || '(not set)'
                });
            }
        },
        columns: [
             {
            data: 'id_sasaran',
            orderable: false,
            searchable: false,
            render: function (data) {
                return `
                    <div class="action-sasaran" data-id="${data}">
                        <small class="text-muted">Loading...</small>
                    </div>
                `;
            }
        },
            { data: null, render: (d,t,r,m) => m.row + 1 + m.settings._iDisplayStart },
            { data: 'nama_lengkap', render: (d,t,r) => `<b>${d}</b><br><small><a class="btnDetail" data-id="${r.NIK}">${r.NIK}</a></small>`},
            { data: 'alamat', render: (d,t,r) => `${d}<br><small>RT.${r.rt} / RW.${r.rw}</small>` },
            { data: 'NAMA_KEC', render: (d,t,r) => `${d}<br>${r.NAMA_KEL}` },
            { data: 'PBI_JK', render: (d,t,r) => `<span class="badge badge-info">${d}</span>&nbsp;<span class="badge badge-info">${r.BANSOS_PKH}</span>&nbsp;<span class="badge badge-info">${r.BANSOS_SEMBAKO}</span>` },           
            { data: 'desil_nasional' }
        ]
    });

    // Filter hanya berjalan ketika button "Tampilkan" diklik
    $('#btnSearch').click(function() {
        var programId = $('#filter_program_bantuan_id').val();
        console.log('Applying filter. Program ID:', programId || '(not set)');
        
        // Reload table dengan filter yang dipilih; reset ke halaman 1 agar hasil filter terlihat
        table.ajax.reload(null, true);
        
        // Show info if program is selected
        if (programId) {
            $.ajax({
                url: '<?php echo site_url("perencanaan/kemiskinan/data_kemiskinan/get_indikator_isian_by_program"); ?>',
                type: 'POST',
                data: { program_id: programId },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success' && response.data.length > 0) {
                        var indikatorCount = response.data.length;
                        var uniqueIndikator = {};
                        // Use kode_variabel from API response instead of nama_indikator
                        $.each(response.data, function(index, item) {
                            var kodeVar = item.kode_variabel || 'unknown';
                            if (!uniqueIndikator[kodeVar]) {
                                uniqueIndikator[kodeVar] = true;
                            }
                        });
                        var uniqueCount = Object.keys(uniqueIndikator).length;
                        toastr.success('Filter diterapkan. Ditemukan ' + indikatorCount + ' isian indikator dari ' + uniqueCount + ' indikator.');
                    } else if (programId) {
                        toastr.warning('Program ini belum memiliki indikator yang dikonfigurasi. Data tidak ditampilkan.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error loading indikator:', error);
                }
            });
        } else {
            console.log('No program selected, showing all data');
        }
    });
     $('#btn_reset').click(function() {
        $('#searchName').val('');
        $('#searchNik').val('');
        $('#searchDesil').val('');
        $('#searchUnit').val('');
        $('#searchDeskel').val('').prop('disabled', true).html('<option value="">-- Pilih Desa --</option>');
        $('#filter_program_bantuan_id').val(null).trigger('change');
        $('#filter_indikator_logic').val('and');
        syncProgramBantuanState(); // nonaktifkan Program Bantuan sampai Desa dipilih lagi
        table.ajax.reload(); // Muat ulang data tanpa filter
    });

     // gunakan event delegation agar aman
$(document).on('change', '#searchUnit', function () {

    var id_kec = $(this).val();
    var el_kel = $('#searchDeskel');

    // reset desa
    el_kel
        .prop('disabled', true)
        .html('<option value="">-- Pilih Desa --</option>');
    if (typeof syncProgramBantuanState === 'function') syncProgramBantuanState();

    if (id_kec === '') {
        return;
    }

    $.ajax({
        url: "<?= site_url('perencanaan/kemiskinan/data_kemiskinan/ajax_kelurahan') ?>/" + id_kec,
        type: "GET",
        dataType: "json",
        success: function (res) {

    // res adalah OBJECT, bukan array
    if (res && typeof res === 'object' && Object.keys(res).length > 0) {

        $.each(res, function (key, value) {

            // skip option kosong jika tidak mau double
            if (key !== '') {
                el_kel.append(
                    `<option value="${key}">${value}</option>`
                );
            }
        });

        el_kel.prop('disabled', false);

    } else {
        el_kel.html('<option value="">Data desa tidak ditemukan</option>');
    }
}

,
        error: function (xhr) {
            console.error(xhr.responseText);
            el_kel.html('<option value="">Gagal memuat data desa</option>');
        }
    });
});

 $('#userTable').on('click', '.btnDetail', function() {
    let id = $(this).data('id');
     $('#ajax-modalin').load(site+"perencanaan/kemiskinan/data_kemiskinan/master_apidtsen_detail/"+id,'', function()
        {
          $('#ajax-modal').modal('show');
        });
    $('.modal-title').text('DSTEN - Detail');
  });

 $('#userTable').on('draw.dt', function () {

    $('.action-sasaran').each(function () {
        let el = $(this);
        let id = el.data('id');

        // cegah request ganda
        if (el.data('loaded')) return;
        el.data('loaded', true);

        $.getJSON(
            "<?= site_url('perencanaan/kemiskinan/data_kemiskinan/ajax_action_sasaran') ?>",
            { id_sasaran: id },
            function (res) {
                if (res.status) {
                    el.html(res.html);
                } else {
                    el.html('-');
                }
            }
        );
    });

});



});


  function kunciSasaran(id)
        {
        var r=confirm("Apakah anda yakin ambil Sasaran Data ?")
        if (r==true) {
            lockSasaran(id);             
        }            
        else {
            return false; 
        }
    }

    function lockSasaran(id){
      
        $.ajax({  
            type: "POST",
            url  : site+'pronangkis/verifikasi/lock_target_sasaran/'+id,
            contentType: false,
            processData: false,
            dataType: "JSON",
            beforeSend: function() {
                $("#loader").show();
            },
            success: function(res,status,xhr) {
                $("#loader").hide();
                if(res.status == 'success') {
                    toastr.success(res.message);
                    table.ajax.reload(null, false);
                } else {
                    toastr.error(res.message);                    
                }
            },
            
        });
    }

    function cekProfile(id)
    {

        $('#ajax-modalin').load(site+"pronangkis/verifikasi/cekProfile/"+id,
            '', function()
            {
              $('#ajax-modal').modal('show');
            });
        $('.modal-title').text('Detail Informasi Individu'); // Set Title to Bootstrap modal title
    }

    function cekDataTarget(id)
    {

        $('#ajax-modalin').load(site+"pronangkis/verifikasi/getTarget",
            '', function()
            {
              $('#ajax-modal').modal('show');
            });
        $('.modal-title').text('Detail Informasi Data Sasaran'); // Set Title to Bootstrap modal title
    } 


</script>
