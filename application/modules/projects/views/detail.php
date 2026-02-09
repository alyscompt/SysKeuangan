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
					<table class="table table-bordered">
						<thead>
							<tr>
								<th>Jenis Pajak</th>
								<th>Persentase</th>
								<th>Jumlah</th>
							</tr>
						</thead>
						<tbody>
							<?php 
							$total_tax = 0;
							foreach ($taxes as $tax): 
								$total_tax += $tax->amount;
							?>
								<tr>
									<td><?php echo $tax->tax_name; ?></td>
									<td><?php echo number_format($tax->percentage, 2); ?>%</td>
									<td><?php echo $this->format_rupiah($tax->amount); ?></td>
								</tr>
							<?php endforeach; ?>
							<tr class="table-info">
								<td colspan="2"><strong>Total Pajak</strong></td>
								<td><strong><?php echo $this->format_rupiah($total_tax); ?></strong></td>
							</tr>
							<tr class="table-success">
								<td colspan="2"><strong>Nilai Kontrak Bersih</strong></td>
								<td><strong><?php echo $this->format_rupiah($calculations['net_contract']); ?></strong></td>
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
				<table class="table table-sm">
					<tr>
						<td>Nilai Kontrak</td>
						<td class="text-end"><strong><?php echo $this->format_rupiah($calculations['contract_value']); ?></strong></td>
					</tr>
					<tr>
						<td>Total Pajak</td>
						<td class="text-end"><strong><?php echo $this->format_rupiah($calculations['total_tax']); ?></strong></td>
					</tr>
					<tr class="table-info">
						<td>Kontrak Bersih</td>
						<td class="text-end"><strong><?php echo $this->format_rupiah($calculations['net_contract']); ?></strong></td>
					</tr>
					<tr>
						<td>Total Pengeluaran</td>
						<td class="text-end"><strong><?php echo $this->format_rupiah($calculations['total_expenses']); ?></strong></td>
					</tr>
					<tr class="table-<?php echo $calculations['net_profit'] >= 0 ? 'success' : 'danger'; ?>">
						<td>Laba Bersih</td>
						<td class="text-end"><strong><?php echo $this->format_rupiah($calculations['net_profit']); ?></strong></td>
					</tr>
					<tr>
						<td>Persentase Laba</td>
						<td class="text-end"><strong><?php echo number_format($calculations['profit_percentage'], 2); ?>%</strong></td>
					</tr>
					<?php if ($calculations['management_fee'] > 0): ?>
					<tr>
						<td>Fee Management</td>
						<td class="text-end"><strong><?php echo $this->format_rupiah($calculations['management_fee']); ?></strong></td>
					</tr>
					<?php endif; ?>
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
	} else {
		window.addEventListener('load', initDetailChart);
	}
</script>
