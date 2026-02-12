<div class="row mb-3">
	<div class="col-12">
		<a href="<?php echo base_url('expenses'); ?>" class="btn btn-secondary">
			<i class="bi bi-arrow-left"></i> Kembali
		</a>
	</div>
</div>

<div class="row">
	<div class="col-md-6">
		<div class="card mb-4">
			<div class="card-header d-flex justify-content-between align-items-center">
				<h5 class="mb-0"><i class="bi bi-people"></i> Biaya Tenaga Pekerja / Tukang</h5>
				<button type="button" class="btn btn-primary btn-sm" onclick="showLaborModal()">
					<i class="bi bi-plus-circle"></i> Tambah Biaya Tukang
				</button>
			</div>
			<div class="card-body">
				<p class="text-muted small">Setiap pengeluaran tenaga tukang terekam per item. Perhitungan: <strong>persentase nilai kontrak</strong> atau <strong>nominal langsung</strong>. Nilai kontrak: <?php echo $this->format_rupiah($project->contract_value); ?></p>
				<div class="table-responsive">
					<table class="table table-bordered table-sm" id="laborTable">
						<thead>
							<tr>
								<th>Keterangan</th>
								<th>Tipe</th>
								<th class="text-end">Nilai (%)</th>
								<th class="text-end">Nominal</th>
								<th class="text-end">Jumlah</th>
								<th>Tanggal</th>
								<th>Aksi</th>
							</tr>
						</thead>
						<tbody id="laborBody">
							<?php 
							$labor_entries = isset($labor_entries) ? $labor_entries : array();
							foreach ($labor_entries as $le): 
							?>
								<tr>
									<td><?php echo htmlspecialchars($le->description ?: '-'); ?></td>
									<td><?php echo $le->calculation_type === 'percentage' ? 'Persen' : 'Nominal'; ?></td>
									<td class="text-end"><?php echo $le->calculation_type === 'percentage' ? number_format($le->percentage_value, 2) . '%' : '-'; ?></td>
									<td class="text-end"><?php echo $le->calculation_type === 'nominal' ? $this->format_rupiah($le->nominal_value) : '-'; ?></td>
									<td class="text-end"><strong><?php echo $this->format_rupiah($le->total_amount); ?></strong></td>
									<td><?php echo $le->entry_date ? date('d/m/Y', strtotime($le->entry_date)) : '-'; ?></td>
									<td>
										<button type="button" class="btn btn-sm btn-outline-primary" onclick="editLaborEntry(<?php echo $le->id; ?>)"><i class="bi bi-pencil"></i></button>
										<button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteLaborEntry(<?php echo $le->id; ?>)"><i class="bi bi-trash"></i></button>
									</td>
								</tr>
							<?php endforeach; ?>
							<?php if (empty($labor_entries)): ?>
								<tr><td colspan="7" class="text-center text-muted">Belum ada data. Klik &quot;Tambah Biaya Tukang&quot;.</td></tr>
							<?php endif; ?>
						</tbody>
						<tfoot>
							<tr class="table-info">
								<td colspan="4" class="text-end"><strong>Total Biaya Tukang</strong></td>
								<td class="text-end"><strong id="laborTableTotal"><?php 
									$labor_total = 0;
									if (!empty($labor_entries)) {
										foreach ($labor_entries as $le) { $labor_total += $le->total_amount; }
									} else {
										$labor = null;
										foreach ($expenses as $exp) { if ($exp->expense_type === 'labor') { $labor = $exp; break; } }
										$labor_total = $labor ? $labor->total_amount : 0;
									}
									echo $this->format_rupiah($labor_total);
								?></strong></td>
								<td colspan="2"></td>
							</tr>
						</tfoot>
					</table>
				</div>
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

<!-- Modal Biaya Tukang -->
<div class="modal fade" id="laborModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="laborModalTitle">Tambah Biaya Tukang</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<form id="laborEntryForm">
				<div class="modal-body">
					<input type="hidden" name="project_id" value="<?php echo $project->id; ?>">
					<input type="hidden" name="id" id="labor_entry_id" value="">
					<div class="mb-3">
						<label class="form-label">Tipe Perhitungan</label>
						<select class="form-select" id="labor_calculation_type" name="calculation_type" onchange="toggleLaborCalculationType()">
							<option value="percentage">Persentase dari Nilai Kontrak</option>
							<option value="nominal">Nominal Langsung</option>
						</select>
					</div>
					<div class="mb-3">
						<label class="form-label" id="labor_value_label">Persentase (%)</label>
						<div class="input-group">
							<input type="text" class="form-control" id="labor_value" name="value" required placeholder="0" oninput="formatRupiahLaborInput(this); calculateLaborEntryTotal();">
							<span class="input-group-text" id="labor_value_suffix">%</span>
						</div>
					</div>
					<div class="mb-3">
						<label class="form-label">Total Item</label>
						<input type="text" class="form-control bg-light" id="labor_entry_total" readonly>
					</div>
					<div class="mb-3">
						<label class="form-label">Keterangan</label>
						<input type="text" class="form-control" name="description" id="labor_description" placeholder="Contoh: Tukang fondasi, Borongan tahap 1">
					</div>
					<div class="mb-3">
						<label class="form-label">Tanggal</label>
						<input type="date" class="form-control" name="entry_date" id="labor_entry_date" value="<?php echo date('Y-m-d'); ?>">
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
					<button type="submit" class="btn btn-primary"><i class="bi bi-check"></i> Simpan</button>
				</div>
			</form>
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
	
	function formatRupiahLaborInput(el) {
		var start = el.selectionStart || 0;
		var digitsBefore = el.value.substring(0, start).replace(/[^0-9]/g, '').length;
		var val = String(el.value || '').replace(/[^0-9]/g, '');
		var num = parseInt(val, 10) || 0;
		var formatted = num.toLocaleString('id-ID', { maximumFractionDigits: 0 });
		el.value = formatted;
		var newPos = formatted.length, digitCount = 0;
		for (var i = 0; i < formatted.length; i++) {
			if (formatted[i] >= '0' && formatted[i] <= '9') {
				digitCount++;
				if (digitCount === digitsBefore) { newPos = i + 1; break; }
			}
		}
		el.setSelectionRange(newPos, newPos);
	}

	function initExpensesManage() {
		if (typeof window.jQuery === 'undefined') {
			setTimeout(initExpensesManage, 50);
			return;
		}
		var $ = window.jQuery;
		$(function() {
			$('#laborEntryForm').on('submit', function(e) {
				e.preventDefault();
				saveLaborEntry();
			});
			$('#materialForm').on('submit', function(e) {
				e.preventDefault();
				saveMaterial();
			});
		});
	}
	if (document.readyState === 'complete') {
		initExpensesManage();
	} else {
		window.addEventListener('load', function() { initExpensesManage(); });
	}

	var projectModalInstance = null;
	var materialModalInstance = null;

	function ensureModalInBody() {
		var el = document.getElementById('laborModal');
		if (el && el.parentNode !== document.body) {
			document.body.appendChild(el);
		}
	}
	function materialModalInBody() {
		var el = document.getElementById('materialModal');
		if (el && el.parentNode !== document.body) {
			document.body.appendChild(el);
		}
	}

	function showLaborModal() {
    ensureModalInBody();

    var el = document.getElementById('laborModal');
    if (!el) return;

    resetLaborForm();

    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        projectModalInstance = bootstrap.Modal.getOrCreateInstance(el);
        projectModalInstance.show();
    } else {
        $(el).modal('show');
    }
}
function resetLaborForm() {
    var form = document.getElementById('laborEntryForm');
    if (form) form.reset();

    document.getElementById('labor_entry_id').value = '';
    document.getElementById('labor_value').value = '';
    document.getElementById('labor_entry_total').value = '';
    document.getElementById('labor_description').value = '';
    document.getElementById('labor_entry_date').value = '<?= date("Y-m-d"); ?>';

    document.getElementById('laborModalTitle').innerText = 'Tambah Biaya Tukang';

    toggleLaborCalculationType();
}


	// function showLaborModal() {
	// 	$('#laborEntryForm')[0].reset();
	// 	$('#labor_entry_id').val('');
	// 	$('#labor_value').val('');
	// 	$('#labor_entry_total').val('');
	// 	$('#labor_description').val('');
	// 	$('#labor_entry_date').val('<?php echo date("Y-m-d"); ?>');
	// 	$('#laborModalTitle').text('Tambah Biaya Tukang');
	// 	toggleLaborCalculationType();
	// 	$('#laborModal').modal('show');
	// }

	function toggleLaborCalculationType() {
		var type = $('#labor_calculation_type').val();
		if (type === 'percentage') {
			$('#labor_value_label').text('Persentase (%)');
			$('#labor_value_suffix').text('%');
		} else {
			$('#labor_value_label').text('Nominal (Rp)');
			$('#labor_value_suffix').text('');
		}
		calculateLaborEntryTotal();
	}

	function calculateLaborEntryTotal() {
		var type = $('#labor_calculation_type').val();
		var raw = parseFloat(String($('#labor_value').val() || '').replace(/[^0-9]/g, '')) || 0;
		var total = type === 'percentage' ? (contractValue * raw) / 100 : raw;
		$('#labor_entry_total').val(formatRupiah(total));
	}

	function saveLaborEntry() {
		var formData = $('#laborEntryForm').serializeArray();
		var data = {};
		$.each(formData, function(i, f) { data[f.name] = f.value; });
		data.value = String($('#labor_value').val() || '').replace(/[^0-9]/g, '') || 0;
		$.ajax({
			url: '<?php echo base_url("expenses/ajax_save_labor_entry"); ?>',
			type: 'POST',
			data: data,
			dataType: 'json',
			success: function(res) {
				if (res.status) {
					if (typeof showAlert === 'function') showAlert('success', res.message);
					$('#laborModal').modal('hide');
					$('#summaryLabor').text(formatRupiah(res.total_amount));
					updateSummary();
					location.reload();
				} else {
					if (typeof showAlert === 'function') showAlert('danger', res.message || 'Gagal menyimpan');
				}
			},
			error: function() {
				if (typeof showAlert === 'function') showAlert('danger', 'Gagal menyimpan biaya tenaga');
			}
		});
	}

	function editLaborEntry(id) {
		$.getJSON('<?php echo base_url("expenses/ajax_get_labor_entry/"); ?>' + id, function(entry) {
			$('#labor_entry_id').val(entry.id);
			$('#labor_calculation_type').val(entry.calculation_type);
			$('#labor_description').val(entry.description || '');
			$('#labor_entry_date').val(entry.entry_date || '');
			if (entry.calculation_type === 'percentage') {
				$('#labor_value').val(parseFloat(entry.percentage_value).toLocaleString('id-ID'));
			} else {
				$('#labor_value').val(parseFloat(entry.nominal_value).toLocaleString('id-ID'));
			}
			toggleLaborCalculationType();
			$('#laborModalTitle').text('Edit Biaya Tukang');
			$('#laborModal').modal('show');
		});
	}

	function deleteLaborEntry(id) {
		if (!confirm('Hapus item biaya tenaga ini?')) return;
		$.ajax({
			url: '<?php echo base_url("expenses/ajax_delete_labor_entry/"); ?>' + id,
			type: 'POST',
			dataType: 'json',
			success: function(res) {
				if (res.status) {
					if (typeof showAlert === 'function') showAlert('success', res.message);
					location.reload();
				} else {
					if (typeof showAlert === 'function') showAlert('danger', res.message || 'Gagal menghapus');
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
	function resetMaterialForm() {
    var form = document.getElementById('materialForm');
    if (form) form.reset();

    document.getElementById('material_id').value = '';
    document.getElementById('expense_id').value = materialExpenseId;
    document.getElementById('materialModalTitle').innerText = 'Tambah Bahan';
}
function showMaterialModal() {
    materialModalInBody();

    var el = document.getElementById('materialModal');
    if (!el) return;

    resetMaterialForm();

    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        materialModalInstance = bootstrap.Modal.getOrCreateInstance(el);
        materialModalInstance.show();
    } else {
        $(el).modal('show');
    }
}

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
				$('#materialModal').modal('show');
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
