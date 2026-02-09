<?php $this->load->view('templates/header'); ?>

<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-header">
				<h4 class="mb-0"><i class="bi bi-percent"></i> Fee Management</h4>
			</div>
			<div class="card-body">
				<div class="mb-3">
					<label class="form-label">Pilih Proyek</label>
					<select class="form-select" id="projectSelect" onchange="loadProjectFee()">
						<option value="">-- Pilih Proyek --</option>
						<?php foreach ($projects as $project): ?>
							<option value="<?php echo $project->id; ?>"><?php echo $project->project_code . ' - ' . $project->project_name; ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view('templates/footer'); ?>

<script>
	function loadProjectFee() {
		var projectId = $('#projectSelect').val();
		if (projectId) {
			window.location.href = '<?php echo base_url("fees/manage/"); ?>' + projectId;
		}
	}
</script>
