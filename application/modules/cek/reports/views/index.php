<?php $this->load->view('templates/header'); ?>

<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-header">
				<h4 class="mb-0"><i class="bi bi-file-earmark-text"></i> Laporan</h4>
			</div>
			<div class="card-body">
				<div class="mb-3">
					<label class="form-label">Pilih Proyek</label>
					<select class="form-select" id="projectSelect" onchange="loadProjectReports()">
						<option value="">-- Pilih Proyek --</option>
						<?php foreach ($projects as $project): ?>
							<option value="<?php echo $project->id; ?>"><?php echo $project->project_code . ' - ' . $project->project_name; ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				
				<div class="row mt-4">
					<div class="col-md-6">
						<div class="card">
							<div class="card-body text-center">
								<i class="bi bi-calendar-month fs-1 text-primary"></i>
								<h5 class="mt-3">Laporan Bulanan</h5>
								<p class="text-muted">Input dan update realisasi pengeluaran per bulan</p>
								<button class="btn btn-primary" onclick="goToMonthly()" disabled id="btnMonthly">
									Lihat Laporan Bulanan
								</button>
							</div>
						</div>
					</div>
					<div class="col-md-6">
						<div class="card">
							<div class="card-body text-center">
								<i class="bi bi-calendar-year fs-1 text-success"></i>
								<h5 class="mt-3">Laporan Tahunan</h5>
								<p class="text-muted">Ringkasan 12 bulan dengan grafik cash flow</p>
								<button class="btn btn-success" onclick="goToAnnual()" disabled id="btnAnnual">
									Lihat Laporan Tahunan
								</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view('templates/footer'); ?>

<script>
	var selectedProjectId = null;
	
	function loadProjectReports() {
		selectedProjectId = $('#projectSelect').val();
		if (selectedProjectId) {
			$('#btnMonthly').prop('disabled', false);
			$('#btnAnnual').prop('disabled', false);
		} else {
			$('#btnMonthly').prop('disabled', true);
			$('#btnAnnual').prop('disabled', true);
		}
	}
	
	function goToMonthly() {
		if (selectedProjectId) {
			window.location.href = '<?php echo base_url("reports/monthly/"); ?>' + selectedProjectId;
		}
	}
	
	function goToAnnual() {
		if (selectedProjectId) {
			window.location.href = '<?php echo base_url("reports/annual/"); ?>' + selectedProjectId;
		}
	}
</script>
