<div class="row mb-3">
	<div class="col-12">
		<a href="<?php echo base_url('reports'); ?>" class="btn btn-secondary">
			<i class="bi bi-arrow-left"></i> Kembali
		</a>
		<div class="float-end">
			<a href="<?php echo base_url('reports/export_annual_excel/' . $project->id . '?year=' . $year); ?>" class="btn btn-success btn-sm me-1" target="_blank">
				<i class="bi bi-file-earmark-excel"></i> Export Excel
			</a>
			<a href="<?php echo base_url('reports/export_annual_pdf/' . $project->id . '?year=' . $year); ?>" class="btn btn-danger btn-sm me-2" target="_blank">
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
	<div class="col-md-8">
		<div class="card mb-4">
			<div class="card-header">
				<h5 class="mb-0"><i class="bi bi-bar-chart"></i> Grafik Cash Flow Tahunan</h5>
			</div>
			<div class="card-body">
				<canvas id="cashFlowChart" height="100"></canvas>
			</div>
		</div>
	</div>
	
	<div class="col-md-4">
		<div class="card">
			<div class="card-header bg-success text-white">
				<h5 class="mb-0"><i class="bi bi-calculator"></i> Ringkasan Tahunan</h5>
			</div>
			<div class="card-body">
				<?php 
				// Pendapatan = nilai kontrak bersih proyek. Fee = total fee proyek (satu nilai, bukan jumlah per bulan)
				$project_net_contract = isset($calculations['net_contract']) ? $calculations['net_contract'] : 0;
				$project_fee = isset($calculations['management_fee']) ? $calculations['management_fee'] : 0;
				$total_expenses = 0;
				foreach ($annual_data as $data) {
					if ($data['report']) {
						$total_expenses += $data['report']->actual_expenses;
					}
				}
				$total_profit = $project_net_contract - $total_expenses;
				?>
				<table class="table table-sm">
					<tr>
						<td>Total Pendapatan (Nilai Kontrak Bersih)</td>
						<td class="text-end"><strong><?php echo $this->format_rupiah($project_net_contract); ?></strong></td>
					</tr>
					<tr>
						<td>Total Pengeluaran</td>
						<td class="text-end"><strong><?php echo $this->format_rupiah($total_expenses); ?></strong></td>
					</tr>
					<tr class="table-success">
						<td>Total Laba Bersih</td>
						<td class="text-end"><strong><?php echo $this->format_rupiah($total_profit); ?></strong></td>
					</tr>
					<tr>
						<td>Total Fee Management</td>
						<td class="text-end"><strong><?php echo $this->format_rupiah($project_fee); ?></strong></td>
					</tr>
				</table>
			</div>
		</div>
	</div>
</div>

<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-header">
				<h5 class="mb-0"><i class="bi bi-table"></i> Tabel Ringkasan Bulanan</h5>
			</div>
			<div class="card-body">
				<div class="table-responsive">
					<table class="table table-bordered table-striped">
						<thead>
							<tr>
								<th>Bulan</th>
								<th>Pendapatan</th>
								<th>Pengeluaran</th>
								<th>Laba Bersih</th>
								<th>Fee Management</th>
							</tr>
						</thead>
						<tbody>
							<?php 
							$months = array('Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des');
							$project_net = isset($calculations['net_contract']) ? $calculations['net_contract'] : 0;
							$project_fee = isset($calculations['management_fee']) ? $calculations['management_fee'] : 0;
							$sum_expenses = 0;
							foreach ($annual_data as $data): 
								$exp = $data['report'] ? $data['report']->actual_expenses : 0;
								$sum_expenses += $exp;
								$lababulan = $data['report'] ? $data['report']->net_profit : 0;
							?>
								<tr>
									<td><strong><?php echo $data['month']; ?></strong></td>
									<td>—</td>
									<td><?php echo $this->format_rupiah($exp); ?></td>
									<td class="<?php echo $lababulan >= 0 ? 'text-success' : 'text-danger'; ?>">
										<strong><?php echo $this->format_rupiah($lababulan); ?></strong>
									</td>
									<td>—</td>
								</tr>
							<?php endforeach; ?>
							<tr class="table-primary fw-bold">
								<td>TOTAL</td>
								<td><?php echo $this->format_rupiah($project_net); ?></td>
								<td><?php echo $this->format_rupiah($sum_expenses); ?></td>
								<td class="<?php echo ($project_net - $sum_expenses) >= 0 ? 'text-success' : 'text-danger'; ?>"><?php echo $this->format_rupiah($project_net - $sum_expenses); ?></td>
								<td><?php echo $this->format_rupiah($project_fee); ?></td>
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
	
	function initAnnualChart() {
		if (typeof window.jQuery === 'undefined' || typeof Chart === 'undefined') {
			setTimeout(initAnnualChart, 50);
			return;
		}
		var $ = window.jQuery;
		var chartUrl = '<?php echo base_url("reports/ajax_chart_data/"); ?>' + projectId + '/' + year;
		$.ajax({
			url: chartUrl,
			type: 'GET',
			dataType: 'json',
			success: function(data) {
				if (!data || !data.labels) return;
				var canvas = document.getElementById('cashFlowChart');
				if (!canvas) return;
				var ctx = canvas.getContext('2d');
				new Chart(ctx, {
					type: 'line',
					data: {
						labels: data.labels || [],
						datasets: [{
							label: 'Pendapatan',
							data: data.income || [],
							borderColor: 'rgb(54, 162, 235)',
							backgroundColor: 'rgba(54, 162, 235, 0.2)',
							tension: 0.1
						}, {
							label: 'Pengeluaran',
							data: data.expenses || [],
							borderColor: 'rgb(255, 99, 132)',
							backgroundColor: 'rgba(255, 99, 132, 0.2)',
							tension: 0.1
						}, {
							label: 'Laba Bersih',
							data: data.profit || [],
							borderColor: 'rgb(75, 192, 192)',
							backgroundColor: 'rgba(75, 192, 192, 0.2)',
							tension: 0.1
						}]
					},
					options: {
						responsive: true,
						maintainAspectRatio: true,
						scales: {
							y: {
								beginAtZero: true,
								ticks: {
									callback: function(value) {
										return 'Rp ' + value.toLocaleString('id-ID');
									}
								}
							}
						},
						plugins: {
							tooltip: {
								callbacks: {
									label: function(context) {
										return context.dataset.label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
									}
								}
							}
						}
					}
				});
			}
		});
	}
	if (document.readyState === 'complete') {
		initAnnualChart();
	} else {
		window.addEventListener('load', initAnnualChart);
	}
	
	function changeYear(y) {
		window.location.href = '<?php echo base_url("reports/annual/"); ?>' + projectId + '?year=' + y;
	}
</script>
