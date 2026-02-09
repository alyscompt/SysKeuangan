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
				$total_income = 0;
				$total_expenses = 0;
				$total_profit = 0;
				$total_fee = 0;
				
				foreach ($annual_data as $data) {
					if ($data['report']) {
						$total_income += $data['report']->net_contract_value;
						$total_expenses += $data['report']->actual_expenses;
						$total_profit += $data['report']->net_profit;
						$total_fee += $data['report']->management_fee;
					}
				}
				?>
				<table class="table table-sm">
					<tr>
						<td>Total Pendapatan</td>
						<td class="text-end"><strong><?php echo $this->format_rupiah($total_income); ?></strong></td>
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
						<td class="text-end"><strong><?php echo $this->format_rupiah($total_fee); ?></strong></td>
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
							foreach ($annual_data as $data): 
							?>
								<tr>
									<td><strong><?php echo $data['month']; ?></strong></td>
									<td><?php echo $this->format_rupiah($data['report'] ? $data['report']->net_contract_value : 0); ?></td>
									<td><?php echo $this->format_rupiah($data['report'] ? $data['report']->actual_expenses : 0); ?></td>
									<td class="<?php echo $data['report'] && $data['report']->net_profit >= 0 ? 'text-success' : 'text-danger'; ?>">
										<strong><?php echo $this->format_rupiah($data['report'] ? $data['report']->net_profit : 0); ?></strong>
									</td>
									<td><?php echo $this->format_rupiah($data['report'] ? $data['report']->management_fee : 0); ?></td>
								</tr>
							<?php endforeach; ?>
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
	
	$(document).ready(function() {
		$.ajax({
			url: '<?php echo base_url("reports/ajax_chart_data/"); ?>' + projectId + '/' + year,
			type: 'GET',
			dataType: 'json',
			success: function(data) {
				var ctx = document.getElementById('cashFlowChart').getContext('2d');
				new Chart(ctx, {
					type: 'line',
					data: {
						labels: data.labels,
						datasets: [{
							label: 'Pendapatan',
							data: data.income,
							borderColor: 'rgb(54, 162, 235)',
							backgroundColor: 'rgba(54, 162, 235, 0.2)',
							tension: 0.1
						}, {
							label: 'Pengeluaran',
							data: data.expenses,
							borderColor: 'rgb(255, 99, 132)',
							backgroundColor: 'rgba(255, 99, 132, 0.2)',
							tension: 0.1
						}, {
							label: 'Laba Bersih',
							data: data.profit,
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
	});
	
	function changeYear(y) {
		window.location.href = '<?php echo base_url("reports/annual/"); ?>' + projectId + '?year=' + y;
	}
</script>
