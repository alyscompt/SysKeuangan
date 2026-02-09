<!-- Sidebar -->
<?php 
// Ensure role is available from session
$role = $this->session->userdata('role');
if (empty($role) && isset($this->ion_auth) && $this->ion_auth->logged_in()) {
    // Fallback: get role from ion_auth groups if session role is not set
    $user = $this->ion_auth->user()->row();
    if ($user) {
        $groups = $this->ion_auth->get_users_groups($user->id);
        $role = 'user';
        if ($groups && $groups->num_rows() > 0) {
            $role = $groups->row()->name;
        }
        // Set session role for future use
        $this->session->set_userdata('role', $role);
    }
}
?>

 <nav class="nxl-navigation">
        <div class="navbar-wrapper">
            <div class="m-header">
                <a href="<?php echo base_url();?>dashboard" class="b-brand">
                    SysKeuangan  <?php //echo $this->session->userdata('role'); ?>
                </a>
            </div>
            <div class="navbar-content">
                <ul class="nxl-navbar">
                    
                    <li class="nxl-item nxl-caption">
                        <label>Navigation</label>
                    </li>
                     <?php if ($this->ion_auth->in_group('admin_keuangan')) { ?>

                        <li class="nxl-item nxl-hasmenu <?php echo (strpos(uri_string(), 'master') !== false) ? 'open' : ''; ?>">
                        <a href="javascript:void(0);" class="nxl-link <?php echo (strpos(uri_string(), 'master') !== false) ? 'active' : ''; ?>">
                            <span class="nxl-micon"><i class="feather-airplay"></i></span>
                            <span class="nxl-mtext">Manajemen Keuangan</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'master/skpd') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('master/skpd'); ?>">dashboard</a></li>
                            <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'master/projects') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('master/projects'); ?>">Proyek</a></li>
                            <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/expenses') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/expenses'); ?>">Pengeluaran</a></li>
                            <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/fees') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/fees'); ?>">Fee Management</a></li>
                            <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/reports') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/reports'); ?>">Laporan</a></li>
                            
                        </ul> 
                    </li>    

                     <?php } ?>
                    <?php if ($this->ion_auth->in_group('admin')) { ?>
                    <li class="nxl-item nxl-hasmenu <?php echo (strpos(uri_string(), 'master') !== false) ? 'open' : ''; ?>">
                        <a href="javascript:void(0);" class="nxl-link <?php echo (strpos(uri_string(), 'master') !== false) ? 'active' : ''; ?>">
                            <span class="nxl-micon"><i class="feather-airplay"></i></span>
                            <span class="nxl-mtext">Data Master</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'master/skpd') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('master/skpd'); ?>">SKPD</a></li>
                            <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'master/satuan') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('master/satuan'); ?>">Satuan</a></li>
                            <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/program') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/program'); ?>">Program</a></li>
                            <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/kegiatan') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/kegiatan'); ?>">Kegiatan</a></li>
                            <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/subkegiatan') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/subkegiatan'); ?>">Sub Kegiatan</a></li>
                            
                        </ul> 
                    </li><?php } ?> 

                    <?php if ($this->ion_auth->in_group('skpd')) { ?>
                    <li class="nxl-item nxl-hasmenu <?php echo (strpos(uri_string(), 'perencanaan') !== false) ? 'open' : ''; ?>">
                        <a href="javascript:void(0);" class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan') !== false) ? 'active' : ''; ?>">
                            <span class="nxl-micon"><i class="feather-airplay"></i></span>
                            <span class="nxl-mtext">Perencanaan</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/rpjmd') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/rpjmd'); ?>">RPJMD</a></li>
                            <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/renstra') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/renstra'); ?>">Renstra</a></li>
                            <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/rkpd') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/rkpd'); ?>">RKPD</a></li>
                            <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/renja') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/renja'); ?>">RENJA</a></li>
                            <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/dpa') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/dpa'); ?>">DPA</a></li>
                            <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/dak') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/dak'); ?>">DAK</a></li>
                            <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/pagu') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/pagu'); ?>">PAGU</a></li>
                            <li class="nxl-item nxl-hasmenu <?php echo (strpos(uri_string(), 'perencanaan/kemiskinan') !== false) ? 'open' : ''; ?>">
                                <a href="javascript:void(0);" class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/kemiskinan') !== false) ? 'active' : ''; ?>">
                                    Data Master Kemiskinan <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                                </a>
                                <ul class="nxl-submenu">
                                    <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/kemiskinan/program_bantuan') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/kemiskinan/program_bantuan'); ?>">Program Bantuan</a></li>
                                    <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/kemiskinan/indikator') !== false && strpos(uri_string(), 'indikator_isian') === false && strpos(uri_string(), 'relasi_indikator') === false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/kemiskinan/indikator'); ?>">Indikator</a></li>
                                    <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/kemiskinan/indikator_isian') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/kemiskinan/indikator_isian'); ?>">Indikator Isian</a></li>
                                    <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/kemiskinan/jenis') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/kemiskinan/jenis'); ?>">Jenis Program</a></li>
                                    <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/kemiskinan/sektor') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/kemiskinan/sektor'); ?>">Sektor Program</a></li>
                                    <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/kemiskinan/data_kemiskinan') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/kemiskinan/data_kemiskinan'); ?>">Data Kemiskinan</a></li>
                                </ul>
                            </li>
                        </ul> 
                    </li><?php } ?>
                    <?php if ($this->ion_auth->in_group('admin')) { ?>
                    <li class="nxl-item nxl-hasmenu <?php echo (strpos(uri_string(), 'perencanaan/kemiskinan') !== false) ? 'open' : ''; ?>">
                        <a href="javascript:void(0);" class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/kemiskinan') !== false) ? 'active' : ''; ?>">
                            <span class="nxl-micon"><i class="feather-users"></i></span>
                            <span class="nxl-mtext">Data Master Kemiskinan</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/kemiskinan/program_bantuan') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/kemiskinan/program_bantuan'); ?>">Program Bantuan</a></li>
                            <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/kemiskinan/indikator') !== false && strpos(uri_string(), 'indikator_isian') === false && strpos(uri_string(), 'relasi_indikator') === false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/kemiskinan/indikator'); ?>">Indikator</a></li>
                            <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/kemiskinan/indikator_isian') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/kemiskinan/indikator_isian'); ?>">Indikator Isian</a></li>
                            <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/kemiskinan/jenis') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/kemiskinan/jenis'); ?>">Jenis Program</a></li>
                            <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/kemiskinan/sektor') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/kemiskinan/sektor'); ?>">Sektor Program</a></li>
                            <li class="nxl-item"><a class="nxl-link <?php echo (strpos(uri_string(), 'perencanaan/kemiskinan/data_kemiskinan') !== false) ? 'active' : ''; ?>" href="<?php echo site_url('perencanaan/kemiskinan/data_kemiskinan'); ?>">Data Kemiskinan</a></li>
                        </ul>
                    </li>
                    <?php } ?>
                    <?php if ($this->ion_auth->in_group('admin')): ?>
                    <li class="nxl-item"> 
                        <a href="<?php echo site_url('integrasi'); ?>" class="nxl-link <?php echo (strpos(uri_string(), 'integrasi') !== false) ? 'active' : ''; ?>">
                            <span class="nxl-micon"><i class="fas fa-sync"></i></span>
                            <span class="nxl-mtext"> Integrasi Data</span>
                        </a>                        
                    </li>
                    <?php endif; ?>
                    <?php if ($this->ion_auth->in_group(array('admin','skpd'))): ?>
        <li class="nxl-item"> 
            <a href="<?php echo site_url('monitoring'); ?>" class="nxl-link <?php echo (strpos(uri_string(), 'monitoring') !== false) ? 'active' : ''; ?>">
             

               <span class="nxl-micon"><i class="nav-icon feather-cast"></i></span>
                            <span class="nxl-mtext"> Monitoring</span>
            </a>
          </li>
          <?php endif; ?>

        <?php if ($role == 'bappeda' || $role == 'admin'): ?>
        <li class="nxl-item"> 
            <a href="<?php echo site_url('verifikasi'); ?>" class="nxl-link <?php echo (strpos(uri_string(), 'verifikasi') !== false) ? 'active' : ''; ?>">
             

               <span class="nxl-micon"><i class="nav-icon fas fa-check"></i></span>
                            <span class="nxl-mtext"> Verifikasi</span>
            </a>
          </li>
           <li class="nxl-item"> 
            <a href="<?php echo site_url('evaluasi'); ?>" class="nxl-link <?php echo (strpos(uri_string(), 'evaluasi') !== false) ? 'active' : ''; ?>">
             

               <span class="nxl-micon"><i class="nav-icon fas fa-credit-card"></i></span>
                            <span class="nxl-mtext"> Evaluasi</span>
            </a>
          </li>
          <?php endif; ?>

          <?php if ($this->ion_auth->in_group(array('admin','skpd'))): ?>
        <li class="nxl-item"> 
            <a href="<?php echo site_url('pelaporan'); ?>" class="nxl-link <?php echo (strpos(uri_string(), 'pelaporan') !== false) ? 'active' : ''; ?>">
             

               <span class="nxl-micon"><i class="nav-icon fas fa-file-code"></i></span>
                            <span class="nxl-mtext"> Pelaporan</span>
            </a>
          </li>
          <?php endif; ?>
          <?php if ($this->ion_auth->in_group(array('admin','bappeda'))): ?>
        <li class="nxl-item"> 
            <a href="<?php echo site_url('rekomendasi'); ?>" class="nxl-link <?php echo (strpos(uri_string(), 'rekomendasi') !== false) ? 'active' : ''; ?>">
             

               <span class="nxl-micon"><i class="nav-icon fas fa-pencil"></i></span>
                            <span class="nxl-mtext"> Rekomendasi</span>
            </a>
          </li>
          <?php endif; ?>
          <li class="nxl-item">
            <a href="<?php echo site_url('security/auth/setup_2fa'); ?>" class="nxl-link <?php echo (strpos(uri_string(), 'security/auth/setup_2fa') !== false) ? 'active' : ''; ?>">
                <span class="nxl-micon"><i class="feather-shield"></i></span>
                <span class="nxl-mtext">Google Authenticator (2FA)</span>
            </a>
          </li>

          
                
                </ul>
            
            </div>
        </div>
    </nav>



