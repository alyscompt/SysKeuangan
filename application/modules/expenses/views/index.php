<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-header">
				<h4 class="mb-0"><i class="bi bi-cash-stack"></i> Manajemen Pengeluaran</h4>
			</div>
			<div class="card-body">
				<div class="mb-3">
					<label class="form-label">Pilih Proyek</label>
					<select class="form-select" id="projectSelect" onchange="loadProjectExpenses()">
						<option value="">-- Pilih Proyek --</option>
						<?php foreach ($projects as $project): ?>
							<option value="<?php echo $project->id; ?>"><?php echo $project->project_code . ' - ' . $project->project_name; ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				
				<div id="expenseContent" style="display: none;">
					<!-- Content will be loaded here -->
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	function loadProjectExpenses() {
		var projectId = $('#projectSelect').val();
		if (projectId) {
			window.location.href = '<?php echo base_url("expenses/manage/"); ?>' + projectId;
		}
	}
		function formatRupiah(value) {
		var num = parseInt(value, 10) || 0;
		return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
	}
</script>
