<div class="row mb-3">
	<div class="col-12">
		<a href="<?php echo base_url('reports'); ?>" class="btn btn-secondary">
			<i class="bi bi-arrow-left"></i> Kembali
		</a>
		<div class="float-end">
			<a href="<?php echo base_url('reports/export_monthly_excel/' . $project->id . '?year=' . $year); ?>" class="btn btn-success btn-sm me-1" target="_blank">
				<i class="bi bi-file-earmark-excel"></i> Export Excel
			</a>
			<a href="<?php echo base_url('reports/export_monthly_pdf/' . $project->id . '?year=' . $year); ?>" class="btn btn-danger btn-sm me-2" target="_blank">
				<i class="bi bi-file-earmark-pdf"></i> Export PDF
			</a>
			<select class="form-select d-inline-block" style="width: auto;" onchange="changeYear(this.value)">
				<?php for ($y = date('Y') - 2; $y <= date('Y') + 1; $y++): ?>
					<option value="<?php echo $y; ?>" <?php echo $y == $year ? 'selected' : ''; ?>><?php echo $y; ?></option>
				<?php endfor; ?>
			</select>
		</div>
	</div>
</div>

<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-header">
				<h5 class="mb-0"><i class="bi bi-calendar-month"></i> Laporan Bulanan - <?php echo $project->project_name; ?></h5>
			</div>
			<div class="card-body">
				<div class="table-responsive">
					<table class="table table-bordered">
						<thead>
							<tr>
								<th>Bulan</th>
								<th>Pendapatan</th>
								<th>Pengeluaran Estimasi</th>
								<th>Pengeluaran Realisasi</th>
								<th>Laba Bersih</th>
								<th>Fee Management</th>
								<th>Aksi</th>
							</tr>
						</thead>
						<tbody>
							<?php 
							$months = array('Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
							$project_net = isset($calculations['net_contract']) ? $calculations['net_contract'] : 0;
							$project_estimasi = isset($calculations['total_expenses']) ? $calculations['total_expenses'] : 0;
							$project_fee = isset($calculations['management_fee']) ? $calculations['management_fee'] : 0;
							$sum_realisasi = 0;
							for ($i = 1; $i <= 12; $i++): 
								$report = null;
								foreach ($monthly_reports as $r) {
									if ($r->report_month == $i) {
										$report = $r;
										break;
									}
								}
								$realisasi = $report ? $report->actual_expenses : 0;
								$sum_realisasi += $realisasi;
							?>
								<tr>
									<td><strong><?php echo $months[$i-1]; ?></strong></td>
									<td>—</td>
									<td>—</td>
									<td>
										<input type="text" class="form-control form-control-sm" 
											id="expense_<?php echo $i; ?>" 
											value="<?php echo $report ? $this->format_rupiah($report->actual_expenses) : ''; ?>"
											onblur="saveMonthly(<?php echo $i; ?>)">
									</td>
									<td><?php echo $this->format_rupiah($report ? $report->net_profit : 0); ?></td>
									<td>—</td>
									<td>
										<button class="btn btn-sm btn-primary" onclick="editMonthly(<?php echo $i; ?>)">
											<i class="bi bi-pencil"></i> Edit
										</button>
									</td>
								</tr>
							<?php endfor; ?>
							<tr class="table-primary fw-bold">
								<td>TOTAL</td>
								<td><?php echo $this->format_rupiah($project_net); ?></td>
								<td><?php echo $this->format_rupiah($project_estimasi); ?></td>
								<td><?php echo $this->format_rupiah($sum_realisasi); ?></td>
								<td><?php echo $this->format_rupiah($project_net - $sum_realisasi); ?></td>
								<td><?php echo $this->format_rupiah($project_fee); ?></td>
								<td>—</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	var projectId = <?php echo $project->id; ?>;
	var year = <?php echo $year; ?>;
	
	function changeYear(y) {
		window.location.href = '<?php echo base_url("reports/monthly/"); ?>' + projectId + '?year=' + y;
	}
	
	function saveMonthly(month) {
		var actualExpenses = $('#expense_' + month).val().replace(/[^0-9]/g, '');
		
		$.ajax({
			url: '<?php echo base_url("reports/ajax_save_monthly"); ?>',
			type: 'POST',
			data: {
				project_id: projectId,
				month: month,
				year: year,
				actual_expenses: actualExpenses
			},
			dataType: 'json',
			success: function(response) {
				if (response.status) {
					showAlert('success', response.message);
					setTimeout(function() {
						location.reload();
					}, 1000);
				} else {
					showAlert('danger', response.message);
				}
			}
		});
	}
	
	function editMonthly(month) {
		$('#expense_' + month).focus();
	}
</script>
