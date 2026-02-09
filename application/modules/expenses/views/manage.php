<div class="row mb-3">
	<div class="col-12">
		<a href="<?php echo base_url('expenses'); ?>" class="btn btn-secondary">
			<i class="bi bi-arrow-left"></i> Kembali
		</a>
	</div>
</div>

<style>
	#materialModal .modal-content { background: #fff !important; color: #212529 !important; box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15); }
	#materialModal .modal-header { background: #fff !important; color: #212529 !important; border-bottom: 1px solid #dee2e6; }
	#materialModal .modal-body { background: #fff !important; color: #212529 !important; }
	#materialModal .modal-footer { background: #fff !important; border-top: 1px solid #dee2e6; }
	#materialModal .form-label { color: #212529 !important; }
	#materialModal .form-control, #materialModal .form-select { background-color: #fff !important; color: #212529 !important; border-color: #ced4da; }
	#materialModal .modal-content { pointer-events: auto !important; }
	/* Modal di atas backdrop dan bisa diklik (stacking context body) */
	#materialModal { z-index: 1060 !important; pointer-events: none; }
	#materialModal .modal-dialog { z-index: 1061 !important; pointer-events: auto !important; }
	body .modal-backdrop { z-index: 1050 !important; }
</style>

<div class="row">
	<div class="col-md-6">
		<div class="card mb-4">
			<div class="card-header">
				<h5 class="mb-0"><i class="bi bi-people"></i> Biaya Tukang</h5>
			</div>
			<div class="card-body">
				<form id="laborForm">
					<input type="hidden" name="project_id" value="<?php echo $project->id; ?>">
					<div class="mb-3">
						<label class="form-label">Tipe Perhitungan</label>
						<select class="form-select" id="calculation_type" name="calculation_type" onchange="toggleCalculationType()">
							<option value="percentage">Persentase dari Kontrak</option>
							<option value="nominal">Nominal Langsung</option>
						</select>
					</div>
					<div class="mb-3">
						<label class="form-label" id="valueLabel">Persentase (%)</label>
						<div class="input-group">
							<input type="text" class="form-control" id="labor_value" name="value" required onkeyup="calculateLaborTotal()">
							<span class="input-group-text" id="valueSuffix">%</span>
						</div>
						<small class="text-muted">Nilai kontrak: <?php echo $this->format_rupiah($project->contract_value); ?></small>
					</div>
					<div class="mb-3">
						<label class="form-label">Total Biaya Tukang</label>
						<input type="text" class="form-control bg-light" id="labor_total" readonly>
					</div>
					<button type="submit" class="btn btn-primary w-100">
						<i class="bi bi-save"></i> Simpan Biaya Tukang
					</button>
				</form>
			</div>
		</div>
	</div>
	
	<div class="col-md-6">
		<div class="card mb-4">
			<div class="card-header">
				<h5 class="mb-0"><i class="bi bi-box-seam"></i> Biaya Bahan</h5>
			</div>
			<div class="card-body">
				<button class="btn btn-success mb-3" onclick="addMaterial()">
					<i class="bi bi-plus-circle"></i> Tambah Bahan
				</button>
				
				<div class="table-responsive">
					<table class="table table-bordered" id="materialsTable">
						<thead>
							<tr>
								<th>Nama Bahan</th>
								<th>Jumlah</th>
								<th>Harga Satuan</th>
								<th>Total</th>
								<th>Aksi</th>
							</tr>
						</thead>
						<tbody id="materialsBody">
							<?php 
							$material_expense = null;
							foreach ($expenses as $exp) {
								if ($exp->expense_type == 'material') {
									$material_expense = $exp;
									break;
								}
							}
							$total_materials = 0;
							foreach ($materials as $mat): 
								$total_materials += $mat->total_price;
							?>
								<tr data-id="<?php echo $mat->id; ?>">
									<td><?php echo $mat->material_name; ?></td>
									<td><?php echo number_format($mat->quantity, 2); ?> <?php echo $mat->unit; ?></td>
									<td><?php echo $this->format_rupiah($mat->unit_price); ?></td>
									<td><?php echo $this->format_rupiah($mat->total_price); ?></td>
									<td>
										<button class="btn btn-sm btn-primary" onclick="editMaterial(<?php echo $mat->id; ?>)">
											<i class="bi bi-pencil"></i>
										</button>
										<button class="btn btn-sm btn-danger" onclick="deleteMaterial(<?php echo $mat->id; ?>)">
											<i class="bi bi-trash"></i>
										</button>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
						<tfoot>
							<tr class="table-info">
								<td colspan="3"><strong>Total Biaya Bahan</strong></td>
								<td><strong id="totalMaterials"><?php echo $this->format_rupiah($total_materials); ?></strong></td>
								<td></td>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-header bg-success text-white">
				<h5 class="mb-0"><i class="bi bi-calculator"></i> Ringkasan Pengeluaran</h5>
			</div>
			<div class="card-body">
				<div class="row">
					<div class="col-md-4">
						<h6>Biaya Tukang</h6>
						<h4 id="summaryLabor"><?php 
							$labor = null;
							foreach ($expenses as $exp) {
								if ($exp->expense_type == 'labor') {
									$labor = $exp;
									break;
								}
							}
							echo $this->format_rupiah($labor ? $labor->total_amount : 0);
						?></h4>
					</div>
					<div class="col-md-4">
						<h6>Biaya Bahan</h6>
						<h4 id="summaryMaterial"><?php echo $this->format_rupiah($total_materials); ?></h4>
					</div>
					<div class="col-md-4">
						<h6>Total Pengeluaran</h6>
						<h4 id="summaryTotal"><?php 
							$total = ($labor ? $labor->total_amount : 0) + $total_materials;
							echo $this->format_rupiah($total);
						?></h4>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Modal Material -->
<div class="modal fade" id="materialModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="materialModalTitle">Tambah Bahan</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<form id="materialForm">
				<div class="modal-body">
					<input type="hidden" id="material_id" name="id">
					<input type="hidden" id="expense_id" name="expense_id" value="<?php echo $material_expense ? $material_expense->id : ''; ?>">
					<div class="mb-3">
						<label class="form-label">Nama Bahan <span class="text-danger">*</span></label>
						<input type="text" class="form-control" id="material_name" name="material_name" required>
					</div>
					<div class="row">
						<div class="col-md-4 mb-3">
							<label class="form-label">Jumlah <span class="text-danger">*</span></label>
							<input type="number" step="0.01" class="form-control" id="quantity" name="quantity" required onkeyup="calculateMaterialTotal()">
						</div>
						<div class="col-md-4 mb-3">
							<label class="form-label">Satuan <span class="text-danger">*</span></label>
							<input type="text" class="form-control" id="unit" name="unit" required placeholder="zak, m³, kg">
						</div>
						<div class="col-md-4 mb-3">
							<label class="form-label">Harga Satuan <span class="text-danger">*</span></label>
							<input type="text" class="form-control" id="unit_price" name="unit_price" required onkeyup="calculateMaterialTotal()">
						</div>
					</div>
					<div class="mb-3">
						<label class="form-label">Total Harga</label>
						<input type="text" class="form-control bg-light" id="total_price" readonly>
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
	var projectId = <?php echo $project->id; ?>;
	var contractValue = <?php echo $project->contract_value; ?>;
	var materialExpenseId = <?php echo $material_expense ? $material_expense->id : 'null'; ?>;
	
	function formatRupiah(value) {
		var num = parseInt(value, 10) || 0;
		return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
	}
	
	function initExpensesManage() {
		if (typeof window.jQuery === 'undefined') {
			setTimeout(initExpensesManage, 50);
			return;
		}
		var $ = window.jQuery;
		$(function() {
			$('#laborForm').on('submit', function(e) {
				e.preventDefault();
				saveLabor();
			});
			$('#materialForm').on('submit', function(e) {
				e.preventDefault();
				saveMaterial();
			});
			calculateLaborTotal();
		});
	}
	if (document.readyState === 'complete') {
		initExpensesManage();
	} else {
		window.addEventListener('load', function() { initExpensesManage(); });
	}
	
	function toggleCalculationType() {
		var type = $('#calculation_type').val();
		if (type == 'percentage') {
			$('#valueLabel').text('Persentase (%)');
			$('#valueSuffix').text('%');
		} else {
			$('#valueLabel').text('Nominal (Rp)');
			$('#valueSuffix').text('');
		}
		calculateLaborTotal();
	}
	
	function calculateLaborTotal() {
		var type = $('#calculation_type').val();
		var value = parseFloat($('#labor_value').val().replace(/\./g, '')) || 0;
		var total = 0;
		
		if (type == 'percentage') {
			total = (contractValue * value) / 100;
		} else {
			total = value;
		}
		
		$('#labor_total').val(formatRupiah(total));
	}
	
	function saveLabor() {
		var formData = $('#laborForm').serialize();
		var value = $('#labor_value').val().replace(/\./g, '');
		formData = formData.replace(/value=[^&]*/, 'value=' + value);
		
		$.ajax({
			url: '<?php echo base_url("expenses/ajax_save_labor"); ?>',
			type: 'POST',
			data: formData,
			dataType: 'json',
			success: function(response) {
				if (response.status) {
					showAlert('success', response.message);
					$('#summaryLabor').text(formatRupiah(response.total_amount));
					updateSummary();
				} else {
					showAlert('danger', response.message);
				}
			}
		});
	}
	
	function addMaterial() {
		if (!materialExpenseId) {
			// Initialize material expense
			$.ajax({
				url: '<?php echo base_url("expenses/ajax_init_material_expense/"); ?>' + projectId,
				type: 'GET',
				dataType: 'json',
				success: function(response) {
					if (response.status) {
						materialExpenseId = response.expense_id;
						$('#expense_id').val(materialExpenseId);
						showMaterialModal();
					}
				}
			});
		} else {
			showMaterialModal();
		}
	}

	var projectModalInstance = null;

	function ensureModalInBody() {
		var el = document.getElementById('materialModal');
		if (el && el.parentNode !== document.body) {
			document.body.appendChild(el);
		}
	}

	function showMaterialModal() {
		ensureModalInBody();
		var el = document.getElementById('materialModal');
		if (!el) return;
		if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
			projectModalInstance = bootstrap.Modal.getOrCreateInstance(el);
			projectModalInstance.show();
		} else {
			$(el).modal('show');
		}
	}
	
	// function showMaterialModal() {
	// 	$('#materialForm')[0].reset();
	// 	$('#material_id').val('');
	// 	$('#expense_id').val(materialExpenseId);
	// 	$('#materialModalTitle').text('Tambah Bahan');
	// 	$('#materialModal').modal('show');
	// }
	
	function editMaterial(id) {
		$.ajax({
			url: '<?php echo base_url("expenses/ajax_get_material/"); ?>' + id,
			type: 'GET',
			dataType: 'json',
			success: function(data) {
				$('#material_id').val(data.id);
				$('#material_name').val(data.material_name);
				$('#quantity').val(data.quantity);
				$('#unit').val(data.unit);
				$('#unit_price').val(formatRupiah(data.unit_price));
				$('#total_price').val(formatRupiah(data.total_price));
				$('#materialModalTitle').text('Edit Bahan');
				showMaterialModal();
			}
		});
	}
	
	function calculateMaterialTotal() {
		var qty = parseFloat($('#quantity').val()) || 0;
		var price = parseFloat($('#unit_price').val().replace(/\./g, '')) || 0;
		var total = qty * price;
		$('#total_price').val(formatRupiah(total));
	}
	
	function saveMaterial() {
		var formData = $('#materialForm').serialize();
		var unitPrice = $('#unit_price').val().replace(/\./g, '');
		formData = formData.replace(/unit_price=[^&]*/, 'unit_price=' + unitPrice);
		
		$.ajax({
			url: '<?php echo base_url("expenses/ajax_save_material"); ?>',
			type: 'POST',
			data: formData,
			dataType: 'json',
			success: function(response) {
				if (response.status) {
					showAlert('success', response.message);
					$('#materialModal').modal('hide');
					location.reload();
				} else {
					showAlert('danger', response.message);
				}
			}
		});
	}
	
	function deleteMaterial(id) {
		if (confirm('Yakin ingin menghapus bahan ini?')) {
			$.ajax({
				url: '<?php echo base_url("expenses/ajax_delete_material/"); ?>' + id,
				type: 'POST',
				dataType: 'json',
				success: function(response) {
					if (response.status) {
						showAlert('success', response.message);
						location.reload();
					} else {
						showAlert('danger', response.message);
					}
				}
			});
		}
	}
	
	function updateSummary() {
		var labor = parseFloat($('#summaryLabor').text().replace(/[^0-9]/g, '')) || 0;
		var material = parseFloat($('#summaryMaterial').text().replace(/[^0-9]/g, '')) || 0;
		var total = labor + material;
		$('#summaryTotal').text(formatRupiah(total));
	}
</script>
