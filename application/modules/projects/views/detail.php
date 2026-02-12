<div class="row mb-3">
	<div class="col-12">
		<a href="<?php echo base_url('projects'); ?>" class="btn btn-secondary">
			<i class="bi bi-arrow-left"></i> Kembali
		</a>
	</div>
</div>

<div class="row">
	<div class="col-md-8">
		<div class="card mb-4">
			<div class="card-header">
				<h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Proyek</h5>
			</div>
			<div class="card-body">
				<table class="table table-borderless">
					<tr>
						<td width="200"><strong>Kode Proyek</strong></td>
						<td>: <?php echo $project->project_code; ?></td>
					</tr>
					<tr>
						<td><strong>Nama Proyek</strong></td>
						<td>: <?php echo $project->project_name; ?></td>
					</tr>
					<tr>
						<td><strong>Nilai Kontrak</strong></td>
						<td>: <?php echo $this->format_rupiah($project->contract_value); ?></td>
					</tr>
					<tr>
						<td><strong>Status</strong></td>
						<td>: <span class="badge bg-<?php echo $project->status == 'active' ? 'success' : 'secondary'; ?>"><?php echo ucfirst($project->status); ?></span></td>
					</tr>
					<?php if ($project->description): ?>
					<tr>
						<td><strong>Keterangan</strong></td>
						<td>: <?php echo nl2br($project->description); ?></td>
					</tr>
					<?php endif; ?>
				</table>
			</div>
		</div>
		
		<div class="card mb-4">
			<div class="card-header">
				<h5 class="mb-0"><i class="bi bi-receipt"></i> Pajak</h5>
			</div>
			<div class="card-body">
				<?php if (empty($taxes)): ?>
					<p class="text-muted">Belum ada data pajak</p>
				<?php else: ?>
					<p class="text-muted small mb-2">Ubah nominal pada kolom Jumlah; Persentase dan Jenis Pajak terisi otomatis dari nilai kontrak.</p>
					<table class="table table-bordered">
						<thead>
							<tr>
								<th>Jenis Pajak</th>
								<th>Persentase</th>
								<th>Jumlah (Nominal)</th>
							</tr>
						</thead>
						<tbody>
							<?php 
							$total_tax = 0;
							foreach ($taxes as $tax): 
								$total_tax += $tax->amount;
							?>
								<tr data-tax-type="<?php echo htmlspecialchars($tax->tax_type); ?>">
									<td class="tax-name-cell"><?php echo $tax->tax_name; ?></td>
									<td class="tax-pct-cell"><?php echo number_format($tax->percentage, 2); ?>%</td>
									<td>
										<div class="input-group input-group-sm">
											<input type="text" class="form-control tax-amount-input" 
												data-project-id="<?php echo (int) $project->id; ?>"
												data-tax-type="<?php echo htmlspecialchars($tax->tax_type); ?>"
												value="<?php echo $this->format_rupiah($tax->amount); ?>"
												placeholder="Nominal">
											<button type="button" class="btn btn-primary btn-tax-update" title="Update">
												<i class="bi bi-check-lg"></i> Update
											</button>
										</div>
									</td>
								</tr>
							<?php endforeach; ?>
							<tr class="table-info">
								<td colspan="2"><strong>Total Pajak</strong></td>
								<td><strong class="total-tax-display"><?php echo $this->format_rupiah($total_tax); ?></strong></td>
							</tr>
							<tr class="table-success">
								<td colspan="2"><strong>Nilai Kontrak Bersih</strong></td>
								<td><strong class="net-contract-display"><?php echo $this->format_rupiah($calculations['net_contract']); ?></strong></td>
							</tr>
						</tbody>
					</table>
				<?php endif; ?>
			</div>
		</div>
	</div>
	
	<div class="col-md-4">
		<div class="card mb-4">
			<div class="card-header bg-success text-white">
				<h5 class="mb-0"><i class="bi bi-calculator"></i> Ringkasan Keuangan</h5>
			</div>
			<div class="card-body">
				<table class="table table-sm" id="ringkasan-keuangan-table">
					<tr>
						<td>Nilai Kontrak</td>
						<td class="text-end"><strong class="summary-contract-value"><?php echo $this->format_rupiah($calculations['contract_value']); ?></strong></td>
					</tr>
					<tr>
						<td>Total Pajak</td>
						<td class="text-end"><strong class="summary-total-tax"><?php echo $this->format_rupiah($calculations['total_tax']); ?></strong></td>
					</tr>
					<tr class="table-info">
						<td>Kontrak Bersih</td>
						<td class="text-end"><strong class="summary-net-contract"><?php echo $this->format_rupiah($calculations['net_contract']); ?></strong></td>
					</tr>
					<tr>
						<td>Total Pengeluaran</td>
						<td class="text-end"><strong class="summary-total-expenses"><?php echo $this->format_rupiah($calculations['total_expenses']); ?></strong></td>
					</tr>
					<tr class="table-<?php echo $calculations['net_profit'] >= 0 ? 'success' : 'danger'; ?>" id="row-net-profit">
						<td>Laba Bersih</td>
						<td class="text-end"><strong class="summary-net-profit"><?php echo $this->format_rupiah($calculations['net_profit']); ?></strong></td>
					</tr>
					<tr>
						<td>Persentase Laba</td>
						<td class="text-end"><strong class="summary-profit-pct"><?php echo number_format($calculations['profit_percentage'], 2); ?>%</strong></td>
					</tr>
					<tr class="summary-fee-row" style="<?php echo $calculations['management_fee'] > 0 ? '' : 'display:none'; ?>">
						<td>Fee Management</td>
						<td class="text-end"><strong class="summary-management-fee"><?php echo $this->format_rupiah($calculations['management_fee']); ?></strong></td>
					</tr>
				</table>
			</div>
		</div>
		
		<div class="card">
			<div class="card-header">
				<h5 class="mb-0"><i class="bi bi-pie-chart"></i> Grafik</h5>
			</div>
			<div class="card-body">
				<canvas id="summaryChart"></canvas>
			</div>
		</div>
	</div>
</div>

<script>
	var summaryChartData = {
		net_contract: <?php echo (float) $calculations['net_contract']; ?>,
		total_expenses: <?php echo (float) $calculations['total_expenses']; ?>,
		net_profit: <?php echo (float) max(0, $calculations['net_profit']); ?>
	};
	var projectContractValue = <?php echo (float) $project->contract_value; ?>;

	function formatRupiahDetail(num) {
		return new Intl.NumberFormat('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 }).format(num);
	}

	function formatRupiahInput(el) {
		var start = el.selectionStart || 0;
		var digitsBefore = el.value.substring(0, start).replace(/[^0-9]/g, '').length;
		var val = String(el.value || '').replace(/[^0-9]/g, '');
		var num = parseInt(val, 10) || 0;
		var formatted = formatRupiahDetail(num);
		el.value = formatted;
		var newPos = formatted.length, digitCount = 0;
		for (var i = 0; i < formatted.length; i++) {
			if (formatted[i] >= '0' && formatted[i] <= '9') {
				digitCount++;
				if (digitCount === digitsBefore) {
					newPos = i + 1;
					break;
				}
			}
		}
		el.setSelectionRange(newPos, newPos);
	}

	function initTaxAmountInputs() {
		if (typeof jQuery === 'undefined') {
			setTimeout(initTaxAmountInputs, 50);
			return;
		}
		var $ = jQuery;
		$(document).on('input', '.tax-amount-input', function() {
			formatRupiahInput(this);
		});
		$(document).on('click', '.btn-tax-update', function() {
			var $btn = $(this);
			var $input = $btn.closest('tr').find('.tax-amount-input');
			var projectId = $input.data('project-id');
			var taxType = $input.data('tax-type');
			var raw = parseFloat(String($input.val()).replace(/[^0-9]/g, '')) || 0;
			var $row = $input.closest('tr');
			var $nameCell = $row.find('.tax-name-cell');
			var $pctCell = $row.find('.tax-pct-cell');
			$btn.prop('disabled', true);
			$.ajax({
				url: '<?php echo base_url("projects/ajax_update_tax_amount"); ?>',
				type: 'POST',
				data: { project_id: projectId, tax_type: taxType, amount: raw },
				dataType: 'json',
				success: function(res) {
					$btn.prop('disabled', false);
					if (res.status) {
						$input.val(formatRupiahDetail(res.amount));
						$nameCell.text(res.tax_name);
						$pctCell.text(parseFloat(res.percentage).toFixed(2) + '%');
						var total = 0;
						$('.tax-amount-input').each(function() {
							total += parseFloat(String($(this).val()).replace(/[^0-9]/g, '')) || 0;
						});
						$('.total-tax-display').text(formatRupiahDetail(total));
						$('.net-contract-display').text(formatRupiahDetail(projectContractValue - total));
						$.getJSON('<?php echo base_url("projects/ajax_get_summary/"); ?>' + projectId, function(summary) {
							if (summary.status) {
								$('.summary-contract-value').text(formatRupiahDetail(summary.contract_value));
								$('.summary-total-tax').text(formatRupiahDetail(summary.total_tax));
								$('.summary-net-contract').text(formatRupiahDetail(summary.net_contract));
								$('.summary-total-expenses').text(formatRupiahDetail(summary.total_expenses));
								$('.summary-net-profit').text(formatRupiahDetail(summary.net_profit));
								$('.summary-profit-pct').text(parseFloat(summary.profit_percentage).toFixed(2) + '%');
								$('#row-net-profit').removeClass('table-success table-danger').addClass(summary.net_profit >= 0 ? 'table-success' : 'table-danger');
								$('.summary-management-fee').text(formatRupiahDetail(summary.management_fee));
								$('.summary-fee-row').toggle(summary.management_fee > 0);
								summaryChartData.net_contract = summary.net_contract;
								summaryChartData.net_profit = Math.max(0, summary.net_profit);
							}
						});
						if (typeof showAlert === 'function') showAlert('success', res.message);
					} else {
						if (typeof showAlert === 'function') showAlert('danger', res.message || 'Gagal update');
					}
				},
				error: function() {
					$btn.prop('disabled', false);
					if (typeof showAlert === 'function') showAlert('danger', 'Gagal menyimpan pajak');
				}
			});
		});
	}

	function initDetailChart() {
		if (typeof Chart === 'undefined') {
			setTimeout(initDetailChart, 50);
			return;
		}
		var canvas = document.getElementById('summaryChart');
		if (!canvas) return;
		var ctx = canvas.getContext('2d');
		new Chart(ctx, {
			type: 'doughnut',
			data: {
				labels: ['Kontrak Bersih', 'Pengeluaran', 'Laba Bersih'],
				datasets: [{
					data: [summaryChartData.net_contract, summaryChartData.total_expenses, summaryChartData.net_profit],
					backgroundColor: ['rgb(54, 162, 235)', 'rgb(255, 99, 132)', 'rgb(75, 192, 192)']
				}]
			},
			options: {
				responsive: true,
				plugins: {
					legend: { position: 'bottom' },
					tooltip: {
						callbacks: {
							label: function(context) {
								return context.label + ': Rp ' + context.parsed.toLocaleString('id-ID');
							}
						}
					}
				}
			}
		});
	}
	if (document.readyState === 'complete') {
		initDetailChart();
		initTaxAmountInputs();
	} else {
		window.addEventListener('load', function() {
			initDetailChart();
			initTaxAmountInputs();
		});
	}
</script>
