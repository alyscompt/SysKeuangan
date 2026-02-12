<!-- Konten dashboard-v2 (layout: templates/duralux/layout) -->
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
					<?php
					$pag = isset($recent_projects_pagination) ? $recent_projects_pagination : array('page' => 1, 'total_pages' => 0, 'total' => 0);
					$total_pages = (int) $pag['total_pages'];
					if ($total_pages > 1):
						$base = site_url('dashboard-v2/dashboard');
						$cur = (int) $pag['page'];
						$start = max(1, $cur - 2);
						$end = min($total_pages, $cur + 2);
					?>
					<nav class="mt-2" aria-label="Paginasi Proyek Terbaru">
						<ul class="pagination pagination-sm mb-0 justify-content-center">
							<li class="page-item <?php echo $cur <= 1 ? 'disabled' : ''; ?>">
								<a class="page-link" href="<?php echo $cur <= 1 ? '#' : $base . '?page=' . ($cur - 1); ?>">«</a>
							</li>
							<?php for ($i = $start; $i <= $end; $i++): ?>
							<li class="page-item <?php echo $i == $cur ? 'active' : ''; ?>">
								<a class="page-link" href="<?php echo $base . '?page=' . $i; ?>"><?php echo $i; ?></a>
							</li>
							<?php endfor; ?>
							<li class="page-item <?php echo $cur >= $total_pages ? 'disabled' : ''; ?>">
								<a class="page-link" href="<?php echo $cur >= $total_pages ? '#' : $base . '?page=' . ($cur + 1); ?>">»</a>
							</li>
						</ul>
						<p class="text-center text-muted small mb-0 mt-1"><?php echo $pag['total']; ?> proyek</p>
					</nav>
					<?php endif; ?>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>

<script>
	function initDashboardChart() {
		if (typeof window.jQuery === 'undefined' || typeof Chart === 'undefined') {
			setTimeout(initDashboardChart, 50);
			return;
		}
		var $ = window.jQuery;
		var chartUrl = '<?php echo base_url("dashboard-v2/dashboard/ajax_chart_data"); ?>';
		$.ajax({
			url: chartUrl,
			type: 'GET',
			dataType: 'json',
			timeout: 5000,
			success: function(data) {
				if (!data || !data.labels) return;
				var canvas = document.getElementById('financialChart');
				if (!canvas) return;
				var ctx = canvas.getContext('2d');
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
			error: function() {}
		});
	}
	if (document.readyState === 'complete') {
		initDashboardChart();
	} else {
		window.addEventListener('load', initDashboardChart);
	}
</script>
