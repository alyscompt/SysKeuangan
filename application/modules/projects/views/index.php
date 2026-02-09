<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-header d-flex justify-content-between align-items-center">
				<h4 class="mb-0"><i class="bi bi-folder"></i> Manajemen Proyek (SPK)</h4>
				<button class="btn btn-primary" onclick="addProject()">
					<i class="bi bi-plus-circle"></i> Tambah Proyek
				</button>
			</div>
			<div class="card-body">
				<div class="table-responsive">
					<table id="projectsTable" class="table table-striped table-bordered" style="width:100%">
						<thead>
							<tr>
								<th>No</th>
								<th>Kode Proyek</th>
								<th>Nama Proyek</th>
								<th>Nilai Kontrak</th>
								<th>Status</th>
								<th>Aksi</th>
							</tr>
						</thead>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Modal Project: dipindah ke body agar bisa diklik (di atas backdrop), Bootstrap 5 -->
<style>
	#projectModal .modal-content { background: #fff !important; color: #212529 !important; box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15); }
	#projectModal .modal-header { background: #fff !important; color: #212529 !important; border-bottom: 1px solid #dee2e6; }
	#projectModal .modal-body { background: #fff !important; color: #212529 !important; }
	#projectModal .modal-footer { background: #fff !important; border-top: 1px solid #dee2e6; }
	#projectModal .form-label { color: #212529 !important; }
	#projectModal .form-control, #projectModal .form-select { background-color: #fff !important; color: #212529 !important; border-color: #ced4da; }
	#projectModal .modal-content { pointer-events: auto !important; }
	/* Modal di atas backdrop dan bisa diklik (stacking context body) */
	#projectModal { z-index: 1060 !important; pointer-events: none; }
	#projectModal .modal-dialog { z-index: 1061 !important; pointer-events: auto !important; }
	body .modal-backdrop { z-index: 1050 !important; }
</style>
<div class="modal fade" id="projectModal" tabindex="-1" aria-labelledby="projectModalTitle" aria-hidden="true" data-bs-backdrop="true" data-bs-keyboard="true">
	<div class="modal-dialog modal-lg modal-dialog-centered">
		<div class="modal-content bg-white">
			<div class="modal-header">
				<h5 class="modal-title" id="projectModalTitle">Tambah Proyek</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
			</div>
			<form id="projectForm">
				<div class="modal-body">
					<input type="hidden" id="project_id" name="id">
					<div class="row">
						<div class="col-md-6 mb-3">
							<label class="form-label">Kode Proyek <span class="text-danger">*</span></label>
							<input type="text" class="form-control" id="project_code" name="project_code" required>
						</div>
						<div class="col-md-6 mb-3">
							<label class="form-label">Status <span class="text-danger">*</span></label>
							<select class="form-select" id="status" name="status" required>
								<option value="draft">Draft</option>
								<option value="active">Active</option>
								<option value="completed">Completed</option>
								<option value="cancelled">Cancelled</option>
							</select>
						</div>
					</div>
					<div class="mb-3">
						<label class="form-label">Nama Proyek <span class="text-danger">*</span></label>
						<input type="text" class="form-control" id="project_name" name="project_name" required>
					</div>
					<div class="row">
						<div class="col-md-4 mb-3">
							<label class="form-label">Nilai Kontrak <span class="text-danger">*</span></label>
							<input type="text" class="form-control" id="contract_value" name="contract_value" required onkeyup="formatRupiahInput(this)">
							<small class="text-muted">Pajak akan dihitung otomatis (PPN 10%, PPh 2%)</small>
						</div>
						<div class="col-md-4 mb-3">
							<label class="form-label">Tanggal Kontrak</label>
							<input type="date" class="form-control" id="contract_date" name="contract_date">
						</div>
						<div class="col-md-4 mb-3">
							<label class="form-label">Tanggal Mulai</label>
							<input type="date" class="form-control" id="start_date" name="start_date">
						</div>
					</div>
					<div class="row">
						<div class="col-md-6 mb-3">
							<label class="form-label">Tanggal Selesai</label>
							<input type="date" class="form-control" id="end_date" name="end_date">
						</div>
					</div>
					<div class="mb-3">
						<label class="form-label">Keterangan</label>
						<textarea class="form-control" id="description" name="description" rows="3"></textarea>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
					<button type="submit" class="btn btn-primary">Simpan</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script>
	var table;
	var projectModalInstance = null;

	function ensureModalInBody() {
		var el = document.getElementById('projectModal');
		if (el && el.parentNode !== document.body) {
			document.body.appendChild(el);
		}
	}

	function showProjectModal() {
		ensureModalInBody();
		var el = document.getElementById('projectModal');
		if (!el) return;
		if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
			projectModalInstance = bootstrap.Modal.getOrCreateInstance(el);
			projectModalInstance.show();
		} else {
			$(el).modal('show');
		}
	}

	function hideProjectModal() {
		var el = document.getElementById('projectModal');
		if (!el) return;
		if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
			var inst = bootstrap.Modal.getInstance(el);
			if (inst) inst.hide();
		} else {
			$(el).modal('hide');
		}
	}

	// Jalankan setelah jQuery & DataTables dimuat (footer layout load script setelah content)
	function initProjectsPage() {
		if (typeof window.jQuery === 'undefined' || typeof window.jQuery.fn.DataTable === 'undefined') {
			setTimeout(initProjectsPage, 50);
			return;
		}
		var $ = window.jQuery;
		$(function() {
			ensureModalInBody();
			table = $('#projectsTable').DataTable({
			processing: true,
			serverSide: true,
			ajax: {
				url: '<?php echo base_url("projects/ajax_list"); ?>',
				type: 'POST'
			},
			columns: [
				{ data: 0, orderable: false },
				{ data: 1 },
				{ data: 2 },
				{ data: 3 },
				{ data: 4 },
				{ data: 5, orderable: false, searchable: false }
			],
			order: [[0, 'desc']],
			language: {
				url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
			}
		});
		
		$('#projectForm').on('submit', function(e) {
			e.preventDefault();
			saveProject();
		});
		});
	}
	// Jalankan setelah semua script (footer: jQuery, DataTables) dimuat
	if (document.readyState === 'complete') {
		initProjectsPage();
	} else {
		window.addEventListener('load', function() { initProjectsPage(); });
	}
	
	function addProject() {
		$('#projectForm')[0].reset();
		$('#project_id').val('');
		$('#projectModalTitle').text('Tambah Proyek');
		showProjectModal();
	}
	
	function editProject(id) {
		$.ajax({
			url: '<?php echo base_url("projects/ajax_get/"); ?>' + id,
			type: 'GET',
			dataType: 'json',
			success: function(data) {
				$('#project_id').val(data.id);
				$('#project_code').val(data.project_code);
				$('#project_name').val(data.project_name);
				$('#contract_value').val(formatRupiah(data.contract_value));
				$('#contract_date').val(data.contract_date);
				$('#start_date').val(data.start_date);
				$('#end_date').val(data.end_date);
				$('#description').val(data.description);
				$('#status').val(data.status);
				$('#projectModalTitle').text('Edit Proyek');
				showProjectModal();
			}
		});
	}
	
	function saveProject() {
		var formData = $('#projectForm').serialize();
		// Remove dots from contract_value
		var contractValue = $('#contract_value').val().replace(/\./g, '');
		formData = formData.replace(/contract_value=[^&]*/, 'contract_value=' + contractValue);
		
		$.ajax({
			url: '<?php echo base_url("projects/ajax_save"); ?>',
			type: 'POST',
			data: formData,
			dataType: 'json',
			success: function(response) {
				if (response.status) {
					showAlert('success', response.message);
					hideProjectModal();
					table.ajax.reload();
				} else {
					showAlert('danger', response.message);
				}
			},
			error: function(xhr) {
				var response = xhr.responseJSON;
				showAlert('danger', response ? response.message : 'Terjadi kesalahan');
			}
		});
	}
	
	function deleteProject(id) {
		if (confirm('Yakin ingin menghapus proyek ini? Semua data terkait akan ikut terhapus.')) {
			$.ajax({
				url: '<?php echo base_url("projects/ajax_delete/"); ?>' + id,
				type: 'POST',
				dataType: 'json',
				success: function(response) {
					if (response.status) {
						showAlert('success', response.message);
						table.ajax.reload();
					} else {
						showAlert('danger', response.message);
					}
				}
			});
		}
	}
	
	function formatRupiah(value) {
		var num = parseInt(value, 10) || 0;
		return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
	}
	
	function formatRupiahInput(input) {
		var value = input.value.replace(/[^0-9]/g, '');
		input.value = formatRupiah(value);
	}
</script>
