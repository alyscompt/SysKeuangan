<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$fmt = function($n) { return number_format((float)$n, 0, ',', '.'); };
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<title><?php echo $type === 'monthly' ? 'Laporan Bulanan' : 'Laporan Tahunan'; ?> - <?php echo htmlspecialchars($project->project_name); ?></title>
	<style>
		body { font-family: Arial, sans-serif; font-size: 10pt; }
		h1 { font-size: 14pt; margin-bottom: 4px; }
		.sub { color: #666; margin-bottom: 12px; }
		table { width: 100%; border-collapse: collapse; margin-top: 8px; }
		th, td { border: 1px solid #333; padding: 6px 8px; text-align: left; }
		th { background: #eee; font-weight: bold; }
		td.numeric { text-align: right; }
		tr.total td { font-weight: bold; background: #f5f5f5; }
	</style>
</head>
<body>
	<h1><?php echo $type === 'monthly' ? 'Laporan Bulanan' : 'Laporan Tahunan'; ?></h1>
	<p class="sub">Proyek: <?php echo htmlspecialchars($project->project_name); ?> | Tahun: <?php echo (int)$year; ?></p>

	<?php if ($type === 'monthly'): ?>
	<?php
		$months = array('Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
		$project_net = isset($calculations['net_contract']) ? $calculations['net_contract'] : 0;
		$project_estimasi = isset($calculations['total_expenses']) ? $calculations['total_expenses'] : 0;
		$project_fee = isset($calculations['management_fee']) ? $calculations['management_fee'] : 0;
		$sum_realisasi = 0;
	?>
	<table>
		<thead>
			<tr>
				<th>Bulan</th>
				<th class="numeric">Pendapatan</th>
				<th class="numeric">Pengeluaran Estimasi</th>
				<th class="numeric">Pengeluaran Realisasi</th>
				<th class="numeric">Laba Bersih</th>
				<th class="numeric">Fee Management</th>
			</tr>
		</thead>
		<tbody>
			<?php for ($i = 1; $i <= 12; $i++):
				$report = null;
				foreach ($monthly_reports as $r) {
					if ($r->report_month == $i) { $report = $r; break; }
				}
				$realisasi = $report ? $report->actual_expenses : 0;
				$laba = $report ? $report->net_profit : 0;
				$sum_realisasi += $realisasi;
			?>
			<tr>
				<td><?php echo $months[$i-1]; ?></td>
				<td class="numeric">—</td>
				<td class="numeric">—</td>
				<td class="numeric">Rp <?php echo $fmt($realisasi); ?></td>
				<td class="numeric">Rp <?php echo $fmt($laba); ?></td>
				<td class="numeric">—</td>
			</tr>
			<?php endfor; ?>
			<tr class="total">
				<td>TOTAL</td>
				<td class="numeric">Rp <?php echo $fmt($project_net); ?></td>
				<td class="numeric">Rp <?php echo $fmt($project_estimasi); ?></td>
				<td class="numeric">Rp <?php echo $fmt($sum_realisasi); ?></td>
				<td class="numeric">Rp <?php echo $fmt($project_net - $sum_realisasi); ?></td>
				<td class="numeric">Rp <?php echo $fmt($project_fee); ?></td>
			</tr>
		</tbody>
	</table>

	<?php else: ?>
	<?php
		$project_net = isset($calculations['net_contract']) ? $calculations['net_contract'] : 0;
		$project_fee = isset($calculations['management_fee']) ? $calculations['management_fee'] : 0;
		$tot_exp = 0;
	?>
	<table>
		<thead>
			<tr>
				<th>Bulan</th>
				<th class="numeric">Pendapatan</th>
				<th class="numeric">Pengeluaran</th>
				<th class="numeric">Laba Bersih</th>
				<th class="numeric">Fee Management</th>
			</tr>
		</thead>
		<tbody>
			<?php
				foreach ($annual_data as $row):
					$r = $row['report'];
					$exp = $r ? $r->actual_expenses : 0;
					$profit = $r ? $r->net_profit : 0;
					$tot_exp += $exp;
			?>
			<tr>
				<td><?php echo htmlspecialchars($row['month']); ?></td>
				<td class="numeric">—</td>
				<td class="numeric">Rp <?php echo $fmt($exp); ?></td>
				<td class="numeric">Rp <?php echo $fmt($profit); ?></td>
				<td class="numeric">—</td>
			</tr>
			<?php endforeach; ?>
			<tr class="total">
				<td>TOTAL</td>
				<td class="numeric">Rp <?php echo $fmt($project_net); ?></td>
				<td class="numeric">Rp <?php echo $fmt($tot_exp); ?></td>
				<td class="numeric">Rp <?php echo $fmt($project_net - $tot_exp); ?></td>
				<td class="numeric">Rp <?php echo $fmt($project_fee); ?></td>
			</tr>
		</tbody>
	</table>
	<?php endif; ?>
</body>
</html>
