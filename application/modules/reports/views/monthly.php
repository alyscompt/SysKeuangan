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
				<p class="text-muted small mb-3"><i class="bi bi-info-circle"></i> Pendapatan dan Pengeluaran bersumber dari modul <strong>Pengeluaran</strong> (total Biaya Tenaga Pekerja/Tukang + Biaya Bahan). Kelola rincian di menu Pengeluaran proyek.</p>
				<div class="table-responsive">
					<table class="table table-bordered">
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
							$months = array('Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
							$project_net = isset($calculations['net_contract']) ? $calculations['net_contract'] : 0;
							$project_fee = isset($calculations['management_fee']) ? $calculations['management_fee'] : 0;
							$total_pengeluaran = isset($calculations['total_expenses']) ? $calculations['total_expenses'] : 0;
							$total_laba = isset($calculations['net_profit']) ? $calculations['net_profit'] : ($project_net - $total_pengeluaran);
							$rincian = isset($expense_rincian) ? $expense_rincian : array('labor' => 0, 'material' => 0);
							$monthly_labor = isset($monthly_labor) ? $monthly_labor : array();
							for ($i = 1; $i <= 12; $i++): 
								$labor_bulan = isset($monthly_labor[$i]) ? $monthly_labor[$i] : 0;
							?>
								<tr>
									<td><strong><?php echo $months[$i-1]; ?></strong></td>
									<td>—</td>
									<td>
										<?php if ($labor_bulan > 0): ?>
											<span class="d-block small">Biaya Tenaga: <?php echo $this->format_rupiah($labor_bulan); ?></span>
										<?php else: ?>—<?php endif; ?>
									</td>
									<td>—</td>
									<td>—</td>
								</tr>
							<?php endfor; ?>
							<tr class="table-primary fw-bold">
								<td>TOTAL</td>
								<td><?php echo $this->format_rupiah($project_net); ?></td>
								<td>
									<span class="d-block">Biaya Tenaga: <?php echo $this->format_rupiah($rincian['labor']); ?></span>
									<span class="d-block">Biaya Bahan: <?php echo $this->format_rupiah($rincian['material']); ?></span>
									<span class="d-block border-top pt-1 mt-1">Total: <?php echo $this->format_rupiah($total_pengeluaran); ?></span>
								</td>
								<td><?php echo $this->format_rupiah($total_laba); ?></td>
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
	
	function changeYear(y) {
		window.location.href = '<?php echo base_url("reports/monthly/"); ?>' + projectId + '?year=' + y;
	}
</script>
