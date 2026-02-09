<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Integrasi_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->model('perencanaan/Subkegiatan_model', 'subkegiatan_model');
		$this->load->model('perencanaan/Kegiatan_model', 'kegiatan_model');
	}

	public function import_from_excel($file_path)
	{
		try {
			log_message('debug', 'Starting import_from_excel with file: ' . $file_path);
			
			// Check if file exists first
			if (!file_exists($file_path)) {
				$error_msg = 'File tidak ditemukan: ' . $file_path;
				log_message('error', $error_msg);
				$this->session->set_userdata('import_error_message', $error_msg);
				return FALSE;
			}
			
			// Load PhpSpreadsheet library via Composer autoload
			$autoload_path = APPPATH . '../vendor/autoload.php';
			if (file_exists($autoload_path)) {
				require_once $autoload_path;
				log_message('debug', 'Loaded autoload from: ' . $autoload_path);
			} else {
				// Try alternative path
				$autoload_path = FCPATH . 'vendor/autoload.php';
				if (file_exists($autoload_path)) {
					require_once $autoload_path;
					log_message('debug', 'Loaded autoload from: ' . $autoload_path);
				} else {
					$error_msg = 'Library PhpSpreadsheet tidak ditemukan. Silakan install via composer: composer require phpoffice/phpspreadsheet';
					log_message('error', $error_msg);
					$this->session->set_userdata('import_error_message', $error_msg);
					return FALSE;
				}
			}

			// Check if PhpSpreadsheet classes are available
			if (!class_exists('PhpOffice\PhpSpreadsheet\IOFactory')) {
				$error_msg = 'Class PhpSpreadsheet tidak tersedia. Pastikan PhpSpreadsheet sudah diinstall dengan benar.';
				log_message('error', $error_msg);
				$this->session->set_userdata('import_error_message', $error_msg);
				return FALSE;
			}
			
			log_message('debug', 'PhpSpreadsheet library loaded successfully');

			// Load spreadsheet
			try {
				$spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file_path);
				log_message('debug', 'Excel file loaded successfully');
			} catch (Exception $e) {
				$error_msg = 'Gagal memuat file Excel: ' . $e->getMessage();
				log_message('error', $error_msg);
				$this->session->set_userdata('import_error_message', $error_msg);
				return FALSE;
			}
			
			$worksheet = $spreadsheet->getActiveSheet();
			$rows = $worksheet->toArray();
			
			log_message('debug', 'Total rows in Excel: ' . count($rows));

			if (count($rows) < 2) {
				$error_msg = 'File Excel tidak memiliki data (minimal 2 baris: header + data)';
				log_message('error', $error_msg);
				$this->session->set_userdata('import_error_message', $error_msg);
				return FALSE;
			}

			// Skip header row (row 1), start from row 2 (index 1)
			$success_count = 0;
			$error_count = 0;
			$errors = array();

			for ($i = 1; $i < count($rows); $i++) {
				$row = $rows[$i];
				
				// Skip empty rows
				if (empty($row[0]) && empty($row[4]) && empty($row[5])) {
					continue;
				}

				try {
					// Mapping kolom Excel ke field database
					// Format kolom: Kode | Jenis | Penanggung Jawab | Sub Kegiatan | Kode | Sub Kegiatan | Indikator | Satuan | Keterangan | Keterangan
					// Index:         0     | 1      | 2                | 3            | 4     | 5            | 6         | 7      | 8          | 9
					
					$kode_program_kegiatan = isset($row[0]) ? trim($row[0]) : ''; // Kode (kolom 1) - untuk mencari kegiatan
					$kode_subkegiatan = isset($row[4]) ? trim($row[4]) : ''; // Kode (kolom 5) - kode subkegiatan
					$nama_subkegiatan = isset($row[5]) ? trim($row[5]) : ''; // Sub Kegiatan (kolom 6)
					$indikator = isset($row[6]) ? trim($row[6]) : ''; // Indikator (kolom 7) - bisa untuk target
					$satuan_target = isset($row[7]) ? trim($row[7]) : ''; // Satuan (kolom 8)
					
					// Validasi data minimal
					if (empty($kode_subkegiatan) || empty($nama_subkegiatan)) {
						$error_count++;
						$errors[] = "Baris " . ($i + 1) . ": Kode atau Nama Sub Kegiatan kosong";
						continue;
					}

					// Cari kegiatan_id berdasarkan kode program/kegiatan
					// Kode bisa berupa kode program atau kode kegiatan
					$kegiatan_id = $this->find_kegiatan_by_kode($kode_program_kegiatan);
					
					if (!$kegiatan_id) {
						// Jika tidak ditemukan berdasarkan kode pertama, coba cari berdasarkan kode subkegiatan
						// Ekstrak kode kegiatan dari kode subkegiatan (biasanya kode subkegiatan = kode kegiatan + suffix)
						$kode_kegiatan_from_sub = $this->extract_kegiatan_kode_from_subkegiatan($kode_subkegiatan);
						if ($kode_kegiatan_from_sub) {
							$kegiatan_id = $this->find_kegiatan_by_kode($kode_kegiatan_from_sub);
						}
					}

					if (!$kegiatan_id) {
						$error_count++;
						$errors[] = "Baris " . ($i + 1) . ": Kegiatan tidak ditemukan untuk kode '" . $kode_program_kegiatan . "'";
						continue;
					}

					// Parse target dari indikator jika ada angka
					$target_subkegiatan = NULL;
					if (!empty($indikator)) {
						// Extract number from indikator string
						preg_match('/(\d+(?:\.\d+)?)/', $indikator, $matches);
						if (!empty($matches[1])) {
							$target_subkegiatan = (float) $matches[1];
						}
					}

					// Check if subkegiatan already exists by kode
					$existing = $this->db->get_where('subkegiatan', array('kode_subkegiatan' => $kode_subkegiatan))->row();
					
					$data = array(
						'kode_subkegiatan' => $kode_subkegiatan,
						'nama_subkegiatan' => $nama_subkegiatan,
						'kegiatan_id' => $kegiatan_id,
						'satuan_target' => !empty($satuan_target) ? $satuan_target : NULL,
						'target_subkegiatan' => $target_subkegiatan
					);

					if ($existing) {
						// Update existing
						$this->db->where('id', $existing->id);
						if ($this->db->update('subkegiatan', $data)) {
							$success_count++;
						} else {
							$error_count++;
							$errors[] = "Baris " . ($i + 1) . ": Gagal update subkegiatan '" . $kode_subkegiatan . "'";
						}
					} else {
						// Insert new
						if ($this->db->insert('subkegiatan', $data)) {
							$success_count++;
						} else {
							$error_count++;
							$errors[] = "Baris " . ($i + 1) . ": Gagal insert subkegiatan '" . $kode_subkegiatan . "'";
						}
					}

				} catch (Exception $e) {
					$error_count++;
					$errors[] = "Baris " . ($i + 1) . ": " . $e->getMessage();
					log_message('error', 'Error importing row ' . ($i + 1) . ': ' . $e->getMessage());
				}
			}

			// Log results
			log_message('info', "Import selesai. Berhasil: $success_count, Gagal: $error_count");
			if (!empty($errors)) {
				log_message('error', 'Import errors: ' . implode(' | ', $errors));
			}

			// Store errors in session for display (use regular session, not flashdata, to persist)
			if (!empty($errors)) {
				$this->session->set_userdata('import_errors', $errors);
			} else {
				$this->session->unset_userdata('import_errors');
			}

			// Store summary
			$this->session->set_userdata('import_summary', array(
				'success' => $success_count,
				'error' => $error_count
			));

			return $success_count > 0;

		} catch (Exception $e) {
			$error_msg = 'Error importing Excel: ' . $e->getMessage();
			log_message('error', $error_msg);
			log_message('error', 'Stack trace: ' . $e->getTraceAsString());
			$this->session->set_userdata('import_error_message', $error_msg);
			return FALSE;
		}
	}

	/**
	 * Find kegiatan_id by kode (can be program code or kegiatan code)
	 */
	private function find_kegiatan_by_kode($kode)
	{
		if (empty($kode)) {
			return NULL;
		}

		// Try to find by kegiatan kode first
		$kegiatan = $this->db->get_where('kegiatan', array('kode_kegiatan' => $kode))->row();
		if ($kegiatan) {
			return $kegiatan->id;
		}

		// Try to find by program kode, then get first kegiatan in that program
		$program = $this->db->get_where('program', array('kode_program' => $kode))->row();
		if ($program) {
			$kegiatan = $this->db->get_where('kegiatan', array('program_id' => $program->id))->limit(1)->row();
			if ($kegiatan) {
				return $kegiatan->id;
			}
		}

		return NULL;
	}

	/**
	 * Extract kegiatan kode from subkegiatan kode
	 * Usually subkegiatan kode = kegiatan kode + additional digits
	 * e.g., if kegiatan kode is "1.2.3", subkegiatan might be "1.2.3.01"
	 */
	private function extract_kegiatan_kode_from_subkegiatan($kode_subkegiatan)
	{
		if (empty($kode_subkegiatan)) {
			return NULL;
		}

		// Try different patterns
		// Pattern 1: Remove last segment (e.g., "1.2.3.01" -> "1.2.3")
		$parts = explode('.', $kode_subkegiatan);
		if (count($parts) > 1) {
			array_pop($parts);
			$kode_kegiatan = implode('.', $parts);
			
			// Verify if this kode exists as kegiatan
			$kegiatan = $this->db->get_where('kegiatan', array('kode_kegiatan' => $kode_kegiatan))->row();
			if ($kegiatan) {
				return $kode_kegiatan;
			}
		}

		return NULL;
	}

	public function sync_from_bipa4()
	{
		// API sync logic would be implemented here
		// Calling Bipa4 API endpoint
		return TRUE;
	}
}
