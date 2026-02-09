<?php $this->load->view('templates/header'); ?>

<div class="row mb-3">
	<div class="col-12">
		<a href="<?php echo base_url('reports'); ?>" class="btn btn-secondary">
			<i class="bi bi-arrow-left"></i> Kembali
		</a>
		<div class="float-end">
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
							for ($i = 1; $i <= 12; $i++): 
								$report = null;
								foreach ($monthly_reports as $r) {
									if ($r->report_month == $i) {
										$report = $r;
										break;
									}
								}
							?>
								<tr>
									<td><strong><?php echo $months[$i-1]; ?></strong></td>
									<td><?php echo $this->format_rupiah($report ? $report->net_contract_value : 0); ?></td>
									<td><?php echo $this->format_rupiah($report ? $report->estimated_expenses : 0); ?></td>
									<td>
										<input type="text" class="form-control form-control-sm" 
											id="expense_<?php echo $i; ?>" 
											value="<?php echo $report ? $this->format_rupiah($report->actual_expenses) : ''; ?>"
											onblur="saveMonthly(<?php echo $i; ?>)">
									</td>
									<td><?php echo $this->format_rupiah($report ? $report->net_profit : 0); ?></td>
									<td><?php echo $this->format_rupiah($report ? $report->management_fee : 0); ?></td>
									<td>
										<button class="btn btn-sm btn-primary" onclick="editMonthly(<?php echo $i; ?>)">
											<i class="bi bi-pencil"></i> Edit
										</button>
									</td>
								</tr>
							<?php endfor; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view('templates/footer'); ?>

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
