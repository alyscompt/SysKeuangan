<?php //$this->load->view('templates/header'); ?>

<div class="row mb-4">
	<div class="col-md-3">
		<div class="card text-white bg-primary">
			<div class="card-body">
				<div class="d-flex justify-content-between align-items-center">
					<div>
						<h6 class="card-title mb-0">Total Proyek</h6>
						<h2 class="mb-0"><?php echo isset($stats['total_projects']) ? $stats['total_projects'] : 0; ?></h2>
					</div>
					<i class="bi bi-folder fs-1"></i>
				</div>
			</div>
		</div>
	</div>
	<div class="col-md-3">
		<div class="card text-white bg-success">
			<div class="card-body">
				<div class="d-flex justify-content-between align-items-center">
					<div>
						<h6 class="card-title mb-0">Proyek Aktif</h6>
						<h2 class="mb-0"><?php echo isset($stats['active_projects']) ? $stats['active_projects'] : 0; ?></h2>
					</div>
					<i class="bi bi-check-circle fs-1"></i>
				</div>
			</div>
		</div>
	</div>
	<div class="col-md-3">
		<div class="card text-white bg-info">
			<div class="card-body">
				<div class="d-flex justify-content-between align-items-center">
					<div>
						<h6 class="card-title mb-0">Total Kontrak</h6>
						<h4 class="mb-0"><?php echo $this->format_rupiah(isset($stats['total_contract']) ? $stats['total_contract'] : 0); ?></h4>
					</div>
					<i class="bi bi-cash-coin fs-1"></i>
				</div>
			</div>
		</div>
	</div>
	<div class="col-md-3">
		<div class="card text-white bg-warning">
			<div class="card-body">
				<div class="d-flex justify-content-between align-items-center">
					<div>
						<h6 class="card-title mb-0">Total Laba</h6>
						<h4 class="mb-0"><?php echo $this->format_rupiah(isset($stats['total_profit']) ? $stats['total_profit'] : 0); ?></h4>
					</div>
					<i class="bi bi-graph-up fs-1"></i>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="row">
	<div class="col-md-8">
		<div class="card">
			<div class="card-header">
				<h5 class="mb-0"><i class="bi bi-bar-chart"></i> Grafik Tren Keuangan Tahunan</h5>
			</div>
			<div class="card-body">
				<canvas id="financialChart" height="100"></canvas>
			</div>
		</div>
	</div>
	<div class="col-md-4">
		<div class="card">
			<div class="card-header">
				<h5 class="mb-0"><i class="bi bi-clock-history"></i> Proyek Terbaru</h5>
			</div>
			<div class="card-body">
				<?php if (empty($recent_projects) || !isset($recent_projects)): ?>
					<p class="text-muted">Belum ada proyek</p>
				<?php else: ?>
					<ul class="list-group list-group-flush">
						<?php foreach ($recent_projects as $project): ?>
							<li class="list-group-item d-flex justify-content-between align-items-center">
								<div>
									<strong><?php echo isset($project->project_name) ? htmlspecialchars($project->project_name) : 'N/A'; ?></strong><br>
									<small class="text-muted"><?php echo isset($project->project_code) ? htmlspecialchars($project->project_code) : ''; ?></small>
								</div>
								<span class="badge bg-<?php echo (isset($project->status) && $project->status == 'active') ? 'success' : 'secondary'; ?>">
									<?php echo isset($project->status) ? ucfirst($project->status) : 'N/A'; ?>
								</span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>

<?php //$this->load->view('templates/footer'); ?>

<script>
	$(document).ready(function() {
		// Check if Chart.js is loaded
		if (typeof Chart === 'undefined') {
			console.error('Chart.js is not loaded');
			return;
		}
		
		$.ajax({
			url: '<?php echo base_url("dashboard-v2/dashboard/ajax_chart_data"); ?>',
			type: 'GET',
			dataType: 'json',
			timeout: 5000, // 5 second timeout
			success: function(data) {
				if (!data || !data.labels) {
					console.error('Invalid chart data received');
					return;
				}
				
				var ctx = document.getElementById('financialChart');
				if (!ctx) {
					console.error('Chart canvas not found');
					return;
				}
				
				ctx = ctx.getContext('2d');
				new Chart(ctx, {
					type: 'line',
					data: {
						labels: data.labels || [],
						datasets: [{
							label: 'Laba Bersih',
							data: data.profit || [],
							borderColor: 'rgb(75, 192, 192)',
							backgroundColor: 'rgba(75, 192, 192, 0.2)',
							tension: 0.1
						}, {
							label: 'Pengeluaran',
							data: data.expenses || [],
							borderColor: 'rgb(255, 99, 132)',
							backgroundColor: 'rgba(255, 99, 132, 0.2)',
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
			},
			error: function(xhr, status, error) {
				console.error('Chart data error:', status, error);
				// Don't reload page on error
			}
		});
	});
</script>
