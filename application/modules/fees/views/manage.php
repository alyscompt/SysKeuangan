<div class="row mb-3">
	<div class="col-12">
		<a href="<?php echo base_url('fees'); ?>" class="btn btn-secondary">
			<i class="bi bi-arrow-left"></i> Kembali
		</a>
	</div>
</div>

<div class="row">
	<div class="col-md-6">
		<div class="card mb-4">
			<div class="card-header">
				<h5 class="mb-0"><i class="bi bi-percent"></i> Fee Management</h5>
			</div>
			<div class="card-body">
				<div class="alert alert-info">
					<strong>Laba Bersih:</strong> <?php echo $this->format_rupiah($calculations['net_profit']); ?>
				</div>
				
				<form id="feeForm">
					<input type="hidden" name="project_id" value="<?php echo $project->id; ?>">
					<div class="mb-3">
						<label class="form-label">Tipe Perhitungan</label>
						<select class="form-select" id="fee_type" name="fee_type" onchange="toggleFeeType()">
							<option value="percentage" <?php echo $fee && $fee->fee_type == 'percentage' ? 'selected' : ''; ?>>Persentase dari Laba Bersih</option>
							<option value="nominal" <?php echo $fee && $fee->fee_type == 'nominal' ? 'selected' : ''; ?>>Nominal Langsung</option>
						</select>
					</div>
					<div class="mb-3">
						<label class="form-label" id="feeValueLabel">Persentase (%)</label>
						<div class="input-group">
							<input type="text" class="form-control" id="fee_value" name="value" required onkeyup="calculateFeeTotal()" value="<?php echo $fee ? ($fee->fee_type == 'percentage' ? $fee->percentage_value : $fee->nominal_value) : ''; ?>">
							<span class="input-group-text" id="feeValueSuffix">%</span>
						</div>
					</div>
					<div class="mb-3">
						<label class="form-label">Total Fee Management</label>
						<input type="text" class="form-control bg-light" id="fee_total" readonly value="<?php echo $fee ? $this->format_rupiah($fee->total_fee) : ''; ?>">
					</div>
					<button type="submit" class="btn btn-primary w-100">
						<i class="bi bi-save"></i> Simpan Fee Management
					</button>
				</form>
			</div>
		</div>
	</div>
	
	<div class="col-md-6">
		<div class="card">
			<div class="card-header bg-info text-white">
				<h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi</h5>
			</div>
			<div class="card-body">
				<p>Fee Management adalah biaya yang dikenakan untuk pengelolaan proyek.</p>
				<p>Anda dapat menghitung fee berdasarkan:</p>
				<ul>
					<li><strong>Persentase:</strong> Fee dihitung dari laba bersih (misalnya 10% dari laba bersih)</li>
					<li><strong>Nominal:</strong> Fee dengan nilai tetap (misalnya Rp 5.000.000)</li>
				</ul>
				<div class="alert alert-warning">
					<small>Pastikan laba bersih sudah dihitung terlebih dahulu sebelum mengatur fee management.</small>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	var netProfit = <?php echo $calculations['net_profit']; ?>;
	
	function formatRupiah(value) {
		var num = parseInt(value, 10) || 0;
		return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
	}
	
	function initFeesManage() {
		if (typeof window.jQuery === 'undefined') {
			setTimeout(initFeesManage, 50);
			return;
		}
		var $ = window.jQuery;
		$(function() {
			$('#feeForm').on('submit', function(e) {
				e.preventDefault();
				saveFee();
			});
			calculateFeeTotal();
		});
	}
	if (document.readyState === 'complete') {
		initFeesManage();
	} else {
		window.addEventListener('load', function() { initFeesManage(); });
	}
	
	function toggleFeeType() {
		var type = $('#fee_type').val();
		if (type == 'percentage') {
			$('#feeValueLabel').text('Persentase (%)');
			$('#feeValueSuffix').text('%');
		} else {
			$('#feeValueLabel').text('Nominal (Rp)');
			$('#feeValueSuffix').text('');
		}
		calculateFeeTotal();
	}
	
	function calculateFeeTotal() {
		var type = $('#fee_type').val();
		var value = parseFloat($('#fee_value').val().replace(/\./g, '')) || 0;
		var total = 0;
		
		if (type == 'percentage') {
			total = (netProfit * value) / 100;
		} else {
			total = value;
		}
		
		$('#fee_total').val(formatRupiah(total));
	}
	
	function saveFee() {
		var formData = $('#feeForm').serialize();
		var value = $('#fee_value').val().replace(/\./g, '');
		formData = formData.replace(/value=[^&]*/, 'value=' + value);
		
		$.ajax({
			url: '<?php echo base_url("fees/ajax_save"); ?>',
			type: 'POST',
			data: formData,
			dataType: 'json',
			success: function(response) {
				if (response.status) {
					showAlert('success', response.message);
					$('#fee_total').val(formatRupiah(response.total_fee));
				} else {
					showAlert('danger', response.message);
				}
			},
			error: function(xhr) {
				var response = xhr.responseJSON;
				showAlert('danger', response ? response.message : 'Terjadi kesalahan');
			}
		});
	}
</script>
