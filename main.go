package main

import (
	"database/sql"
	"encoding/json"
	"errors"
	"fmt"
	"log"
	"net/http"
	"net/url"
	"strconv"
	"strings"

	mysql "github.com/go-sql-driver/mysql"
)

// User struct untuk scan dari database
type User struct {
	Is_Sasaran    sql.NullString
	ID            sql.NullString
	Name          sql.NullString
	Unit          sql.NullString
	Kec           sql.NullString
	NamaKec       sql.NullString
	Kel           sql.NullString
	NamaKel       sql.NullString
	NoKK          sql.NullString
	NoRT          sql.NullString
	NoRW          sql.NullString
	PbiJK         sql.NullString
	BansosPKH     sql.NullString
	BansosSembako sql.NullString
	DesilNasional sql.NullString
}

// UserResponse struct untuk JSON response
type UserResponse struct {
	Is_Sasaran    string `json:"id_sasaran"`
	ID            string `json:"id"`
	Name          string `json:"nama_lengkap"`
	Unit          string `json:"NO_KEC"`
	Kec           string `json:"kec"`
	NamaKec       string `json:"NAMA_KEC"`
	Kel           string `json:"NO_KEL"`
	NamaKel       string `json:"NAMA_KEL"`
	NoKK          string `json:"NO_KK"`
	NoRT          string `json:"rt"`
	NoRW          string `json:"rw"`
	PbiJK         string `json:"PBI_JK"`
	BansosPKH     string `json:"BANSOS_PKH"`
	BansosSembako string `json:"BANSOS_SEMBAKO"`
	DesilNasional string `json:"desil_nasional"`
}

// DebugInfo struct untuk informasi debug
type DebugInfo struct {
	Query             string                 `json:"query,omitempty"`
	CountQuery        string                 `json:"count_query,omitempty"`
	Args              []interface{}          `json:"args,omitempty"`
	FilterData        map[string]interface{} `json:"filter_data,omitempty"`
	FilterApplied     bool                   `json:"filter_applied"`
	UsePotensiSasaran bool                   `json:"use_potensi_sasaran"`
	ProgramID         string                 `json:"program_id,omitempty"`
	IndikatorLogic    string                 `json:"indikator_logic,omitempty"`
	FiltersApplied    int                    `json:"filters_applied"`
	FieldsNotFound    int                    `json:"fields_not_found,omitempty"`
	FilterDataFound   bool                   `json:"filter_data_found,omitempty"`
	FilterDataError   string                 `json:"filter_data_error,omitempty"`
	FilterDataCount   int                    `json:"filter_data_count,omitempty"`
	DatabaseUsed      string                 `json:"database_used,omitempty"`
	ConnectionStatus  string                 `json:"connection_status,omitempty"`
}

// DataTablesResponse struct untuk response API
type DataTablesResponse struct {
	Status     bool           `json:"status"`
	Message    string         `json:"message"`
	Data       []UserResponse `json:"data"`
	TotalRows  int            `json:"total_rows"`
	Page       int            `json:"page"`
	PerPage    int            `json:"per_page"`
	TotalPages int            `json:"total_pages"`
	Debug      *DebugInfo     `json:"debug,omitempty"`
}

// FilterData represents filter data structure
type FilterData map[string][]string // kode_variabel -> []nama_jawaban

// FilterDataResult contains filter data and metadata
type FilterDataResult struct {
	FilterData      FilterData
	DatabaseUsed    string
	ConnectionError error
}

// getIndikatorFilterDataByProgram retrieves filter data for a program
// Returns map[kode_variabel][]nama_jawaban
// Note: This function uses database 'ugdk' (same as PHP) instead of 'db_sosial'
func getIndikatorFilterDataByProgram(db *sql.DB, programID int) (FilterData, error) {
	return getIndikatorFilterDataByProgramWithInfo(db, programID).FilterData, nil
}

// getIndikatorFilterDataByProgramWithInfo retrieves filter data with metadata
func getIndikatorFilterDataByProgramWithInfo(db *sql.DB, programID int) FilterDataResult {
	result := FilterDataResult{
		FilterData:   make(FilterData),
		DatabaseUsed: "db_sosial (fallback)",
	}
	filterData := make(FilterData)

	log.Printf("🔍 [getIndikatorFilterDataByProgram] Starting for program_id: %d", programID)

	// Create separate connection to 'ugdk' database (same as PHP uses).
	// Password di-encode agar karakter @ # dll tidak merusak parsing DSN.
	ugdkPass := url.QueryEscape("teamugdk3510!@#$")
	ugdkDSN := fmt.Sprintf("ugdkdata:%s@tcp(103.202.227.150:3306)/ugdk", ugdkPass)
	dbUgdK, err := sql.Open("mysql", ugdkDSN)
	useUgdK := false
	if err != nil {
		log.Printf("❌ [getIndikatorFilterDataByProgram] Error connecting to ugdk database: %v", err)
		result.ConnectionError = err
		result.DatabaseUsed = "db_sosial (fallback - connection error)"
		// Fallback to using provided db connection (might not work if table is in different database)
		log.Printf("⚠️ [getIndikatorFilterDataByProgram] Falling back to provided database connection")
		dbUgdK = db
	} else {
		// Test connection
		if err := dbUgdK.Ping(); err != nil {
			log.Printf("❌ [getIndikatorFilterDataByProgram] Error pinging ugdk database: %v", err)
			result.ConnectionError = err
			result.DatabaseUsed = "db_sosial (fallback - ping error)"
			log.Printf("⚠️ [getIndikatorFilterDataByProgram] Falling back to provided database connection")
			dbUgdK.Close()
			dbUgdK = db
		} else {
			useUgdK = true
			result.DatabaseUsed = "ugdk"
			log.Printf("✅ [getIndikatorFilterDataByProgram] Connected to ugdk database successfully")
		}
	}

	// Close ugdk connection at the end if we created it
	if useUgdK {
		defer dbUgdK.Close()
	}

	// Method 1: Try using pronangkis_potensi_sasaran_indikator_trx (preferred)
	query1 := `
		SELECT DISTINCT 
			dj.kode_variabel, 
			dj.nama_jawaban
		FROM pronangkis_potensi_sasaran_indikator_trx trx
		INNER JOIN data_jawaban_form_regsosek dj ON trx.id_jawaban = dj.id
		WHERE trx.id_bantuan = ?
			AND dj.kode_variabel IS NOT NULL
			AND dj.kode_variabel != ''
			AND dj.nama_jawaban IS NOT NULL
			AND dj.nama_jawaban != ''
	`

	log.Printf("📝 [getIndikatorFilterDataByProgram] Executing query with program_id: %d", programID)
	log.Printf("📝 [getIndikatorFilterDataByProgram] Query: %s", query1)
	log.Printf("📝 [getIndikatorFilterDataByProgram] Using database: ugdk (same as PHP)")
	rows, err := dbUgdK.Query(query1, programID)
	if err == nil {
		defer rows.Close()
		count := 0
		rowCount := 0
		for rows.Next() {
			rowCount++
			var kodeVariabel, namaJawaban string
			if err := rows.Scan(&kodeVariabel, &namaJawaban); err == nil {
				kodeVariabel = strings.TrimSpace(kodeVariabel)
				namaJawaban = strings.TrimSpace(namaJawaban)
				if kodeVariabel != "" && namaJawaban != "" {
					if filterData[kodeVariabel] == nil {
						filterData[kodeVariabel] = []string{}
					}
					// Check if nama_jawaban already exists
					exists := false
					for _, existing := range filterData[kodeVariabel] {
						if existing == namaJawaban {
							exists = true
							break
						}
					}
					if !exists {
						filterData[kodeVariabel] = append(filterData[kodeVariabel], namaJawaban)
						count++
						log.Printf("   ✅ Added: %s -> %s", kodeVariabel, namaJawaban)
					}
				} else {
					log.Printf("   ⚠️ Skipped row %d: kode_variabel='%s', nama_jawaban='%s' (empty)", rowCount, kodeVariabel, namaJawaban)
				}
			} else {
				log.Printf("⚠️ [getIndikatorFilterDataByProgram] Error scanning row %d: %v", rowCount, err)
			}
		}

		log.Printf("📊 [getIndikatorFilterDataByProgram] Processed %d rows from query", rowCount)

		// Check for errors from iterating over rows
		if err := rows.Err(); err != nil {
			log.Printf("❌ [getIndikatorFilterDataByProgram] Error iterating rows: %v", err)
		}

		if len(filterData) > 0 {
			log.Printf("✅ [getIndikatorFilterDataByProgram] Found %d filter entries from pronangkis_potensi_sasaran_indikator_trx", count)
			for kode, jawabanList := range filterData {
				log.Printf("   - %s: %v (%d values)", kode, jawabanList, len(jawabanList))
			}
			result.FilterData = filterData
			return result
		} else {
			log.Printf("⚠️ [getIndikatorFilterDataByProgram] No data found in pronangkis_potensi_sasaran_indikator_trx for program_id: %d", programID)
			// Check if table has any data for this program_id
			var countCheck int
			checkQuery := "SELECT COUNT(*) FROM pronangkis_potensi_sasaran_indikator_trx WHERE id_bantuan = ?"
			err := dbUgdK.QueryRow(checkQuery, programID).Scan(&countCheck)
			if err == nil {
				log.Printf("📊 [getIndikatorFilterDataByProgram] Total rows in trx table for program_id %d: %d", programID, countCheck)
				if countCheck > 0 {
					// Check if join is working
					var joinCheck int
					joinQuery := `
						SELECT COUNT(*) 
						FROM pronangkis_potensi_sasaran_indikator_trx trx
						INNER JOIN data_jawaban_form_regsosek dj ON trx.id_jawaban = dj.id
						WHERE trx.id_bantuan = ?
					`
					err2 := dbUgdK.QueryRow(joinQuery, programID).Scan(&joinCheck)
					if err2 == nil {
						log.Printf("📊 [getIndikatorFilterDataByProgram] Rows after JOIN: %d", joinCheck)
						if joinCheck == 0 {
							log.Printf("❌ [getIndikatorFilterDataByProgram] JOIN returned 0 rows - check if id_jawaban matches!")
							log.Printf("❌ [getIndikatorFilterDataByProgram] This might mean:")
							log.Printf("   1. Table data_jawaban_form_regsosek doesn't exist in db_sosial database")
							log.Printf("   2. Or id_jawaban values don't match between tables")
							log.Printf("   3. Or tables are in different databases (PHP uses 'ugdk', Go API uses 'db_sosial')")
						}
					} else {
						log.Printf("❌ [getIndikatorFilterDataByProgram] Error checking JOIN: %v", err2)
					}
				} else {
					log.Printf("⚠️ [getIndikatorFilterDataByProgram] No rows found in trx table for program_id %d", programID)
					log.Printf("⚠️ [getIndikatorFilterDataByProgram] This might mean:")
					log.Printf("   1. Program %d has no data in pronangkis_potensi_sasaran_indikator_trx", programID)
					log.Printf("   2. Or table is in different database (PHP uses 'ugdk', Go API uses 'db_sosial')")
				}
			} else {
				log.Printf("❌ [getIndikatorFilterDataByProgram] Error checking table: %v", err)
				log.Printf("❌ [getIndikatorFilterDataByProgram] This might mean table doesn't exist in db_sosial database")
			}
		}
	} else {
		log.Printf("❌ [getIndikatorFilterDataByProgram] Error querying pronangkis_potensi_sasaran_indikator_trx: %v", err)
		log.Printf("   Query was: %s", query1)
		log.Printf("   Program ID: %d", programID)
	}

	// Method 2: Use program_bantuan_relasi_indikator (fallback) - kolom: program_indikator_id (sama seperti PHP)
	query2 := `
		SELECT DISTINCT
			pi.kode_variabel,
			dj.nama_jawaban
		FROM program_bantuan_relasi_indikator pri
		INNER JOIN program_bantuan_indikator pi ON pi.id = pri.program_indikator_id
		INNER JOIN data_jawaban_form_regsosek dj ON pri.kode_jawaban = dj.kode_jawaban 
			AND pi.kode_variabel = dj.kode_variabel
		WHERE pri.program_bantuan_id = ?
			AND pi.kode_variabel IS NOT NULL
			AND pi.kode_variabel != ''
			AND dj.nama_jawaban IS NOT NULL
			AND dj.nama_jawaban != ''
	`

	log.Printf("🔍 [getIndikatorFilterDataByProgram] Trying fallback method with program_bantuan_relasi_indikator")
	log.Printf("📝 [getIndikatorFilterDataByProgram] Using database: ugdk (same as PHP)")
	rows2, err2 := dbUgdK.Query(query2, programID)
	if err2 == nil {
		defer rows2.Close()
		count := 0
		for rows2.Next() {
			var kodeVariabel, namaJawaban string
			if err := rows2.Scan(&kodeVariabel, &namaJawaban); err == nil {
				kodeVariabel = strings.TrimSpace(kodeVariabel)
				namaJawaban = strings.TrimSpace(namaJawaban)
				if kodeVariabel != "" && namaJawaban != "" {
					if filterData[kodeVariabel] == nil {
						filterData[kodeVariabel] = []string{}
					}
					// Check if nama_jawaban already exists
					exists := false
					for _, existing := range filterData[kodeVariabel] {
						if existing == namaJawaban {
							exists = true
							break
						}
					}
					if !exists {
						filterData[kodeVariabel] = append(filterData[kodeVariabel], namaJawaban)
						count++
					}
				}
			}
		}
		if len(filterData) > 0 {
			log.Printf("✅ [getIndikatorFilterDataByProgram] Found %d entries from program_bantuan_relasi_indikator", count)
			for kode, jawabanList := range filterData {
				log.Printf("   - %s: %v", kode, jawabanList)
			}
			result.FilterData = filterData
			return result
		} else {
			log.Printf("⚠️ [getIndikatorFilterDataByProgram] No data in program_bantuan_relasi_indikator for program_id: %d", programID)
		}
	} else {
		log.Printf("❌ [getIndikatorFilterDataByProgram] Error querying program_bantuan_relasi_indikator (kode_jawaban): %v", err2)
	}

	// Method 3: Jika tabel punya indikator_isian_id (tanpa kode_jawaban), ambil dari program_bantuan_indikator_isian
	// Sama seperti PHP fallback get_indikator_with_isian_ids_by_program + resolve nama
	query3 := `
		SELECT DISTINCT
			pi.kode_variabel,
			pii.nama AS nama_jawaban
		FROM program_bantuan_relasi_indikator pri
		INNER JOIN program_bantuan_indikator_isian pii ON pii.id = pri.indikator_isian_id
		INNER JOIN program_bantuan_indikator pi ON pi.id = pii.indikator_id
		WHERE pri.program_bantuan_id = ?
			AND pi.kode_variabel IS NOT NULL
			AND pi.kode_variabel != ''
			AND pii.nama IS NOT NULL
			AND pii.nama != ''
	`
	log.Printf("🔍 [getIndikatorFilterDataByProgram] Trying Method 3 (indikator_isian_id)")
	rows3, err3 := dbUgdK.Query(query3, programID)
	if err3 == nil {
		defer rows3.Close()
		count3 := 0
		for rows3.Next() {
			var kodeVariabel, namaJawaban string
			if err := rows3.Scan(&kodeVariabel, &namaJawaban); err == nil {
				kodeVariabel = strings.TrimSpace(kodeVariabel)
				namaJawaban = strings.TrimSpace(namaJawaban)
				if kodeVariabel != "" && namaJawaban != "" {
					if filterData[kodeVariabel] == nil {
						filterData[kodeVariabel] = []string{}
					}
					exists := false
					for _, existing := range filterData[kodeVariabel] {
						if existing == namaJawaban {
							exists = true
							break
						}
					}
					if !exists {
						filterData[kodeVariabel] = append(filterData[kodeVariabel], namaJawaban)
						count3++
					}
				}
			}
		}
		if len(filterData) > 0 {
			log.Printf("✅ [getIndikatorFilterDataByProgram] Found %d entries from Method 3 (indikator_isian_id)", count3)
			for kode, jawabanList := range filterData {
				log.Printf("   - %s: %v", kode, jawabanList)
			}
			result.FilterData = filterData
			return result
		}
		log.Printf("⚠️ [getIndikatorFilterDataByProgram] Method 3 returned no rows for program_id: %d", programID)
	} else {
		log.Printf("⚠️ [getIndikatorFilterDataByProgram] Method 3 (indikator_isian_id) failed (table/column may not exist): %v", err3)
	}

	if len(filterData) == 0 {
		log.Printf("❌ [getIndikatorFilterDataByProgram] NO FILTER DATA FOUND for program_id: %d - This means filter will NOT be applied!", programID)
	}

	result.FilterData = filterData
	return result
}

// kodeVariabelToColumn maps kode_variabel (from data_jawaban_form_regsosek) to column name in pronangkis_data_potensi_sasaran.
// Sinkron dengan Data_kemiskinan_model.php indikator_field_mapping (nilai kolom).
var kodeVariabelToColumn = map[string]string{
	"r301a": "r301a_status_kepemilikan_bangunan_tempat_tinggal_yang_ditempati",
	"r301b": "r301b_apa_jenis_bukti_kepemilikan_tanah_bangunan_tempat_tinggal",
	"r302":  "r302_luas_lantai_bangunan_tempat_tinggal",
	"r303":  "r303_jenis_lantai_terluas",
	"r304":  "r304_jenis_dinding_terluas",
	"r305":  "r305_jenis_atap_terluas",
	"r306a": "r306a_sumber_air_minum_utama",
	"r306b": "r306b_jarak_sumber_air_minum_tempat_kotoran_tinja",
	"r307a": "r307a_sumber_penerangan_utama",
	"r308":  "r308_bahan_bakar_energi_utama_untuk_memasak",
	"r309a": "r309a_kepemilikan_penggunaan_fasilitas_tempat_bak",
	"r309b": "r309b_jenis_kloset",
	"r407":  "r407_umur",
	"r409":  "r409_status_hubungan_dengan_kepala_keluarga",
	"r410":  "r410_jika_merupakan_wanita_apakah_saat_ini_sedang_hamil",
	"r411":  "r411_apakah_memiliki_kartu_identitas",
	"r412":  "r412_partisipasi_sekolah",
	"r413":  "r413_jenjang_pendidikan_tertinggi_yang_pernah_sedang_diduduki",
	"r414":  "r414_kelas_tertinggi_yang_pernah_sedang_diduduki",
	"r415":  "r415_ijazah_sttb_tertinggi_yang_dimiliki",
	"r416a": "r416a_apakah_bekerja_membantu_bekerja_selama_seminggu_yang_lalu",
	"r416b": "r416b_berapa_jam_bekerja",
	"r417":  "r417_lapangan_usaha_dari_pekerjaan_utama",
	"r418":  "r418_status_dalam_pekerjaan_utama",
	"r419":  "r419_apakah_memiliki_npwp",
	"r420a": "r420a_apakah_memiliki_usaha_sendiri_bersama",
	"r420b": "r420b_berapa_jumlah_usaha_sendiri_bersama_yang_dimiliki",
	"r421":  "r421_apakah_lapangan_usaha_dari_usaha_utama_tersebut",
	"r422":  "r422_jumlah_pekerja_yang_dibayar_pada_usaha_utama",
	"r423":  "r423_jumlah_pekerja_yang_tidak_dibayar_pada_usaha_utama",
	"r424":  "r424_kepemilikan_perizinan_usaha_utama",
	"r425":  "r425_omzet_usaha_utama_perbulan",
	"r426":  "r426_penggunaan_internet_dalam_kegiatan_usaha_utama",
	"r427":  "r427_kondisi_gizi_anak_dari_pemeriksaan_3_bulan_terakhir",
	"r428a": "r428a_apakah_mengalami_kesulitan_gangguan_penglihatan",
	"r428b": "r428b_apakah_mengalami_kesulitan_gangguan_pendengaran",
	"r428c": "r428c_apakah_mengalami_kesulitan_gangguan_berjalan",
	"r428d": "r428d_apakah_mengalami_kesulitan_gangguan_menggunakan_tangan",
	"r428e": "r428e_apakah_mengalami_kesulitan_gangguan_dalam_belajar",
	"r428f": "r428f_apakah_mengalami_kesulitan_mengendalikan_perilaku",
	"r428g": "r428g_apakah_mengalami_kesulitan_gangguan_berkomunikasi",
	"r428h": "r428h_apakah_mengalami_kesulitan_gangguan_mengurus_diri_sendiri",
	"r428i": "r428i_apakah_mengalami_kesulitan_gangguan_mengingat",
	"r428j": "r428j_seberapa_sering_mengalami_gangguan_kesedihan_depresi",
	"r429":  "r429_apakah_memiliki_caregiver_pemberi_rawat_pengasuh_wali",
	"r430":  "r430_apakah_memiliki_keluhan_kesehatan_kronis_menahun",
	"r431a": "r431a_satu_tahun_terakhir_apakah_memiliki_jaminan_kesehatan",
	"r431b": "r431b_dalam_1_tahun_terakhir_apakah_ikut_program_pra_kerja",
	"r431c": "r431c_dalam_1_tahun_terakhir_apakah_ikut_program_kur",
	"r431d": "r431d_dalam_1_tahun_terakhir_apakah_ikut_program_umi",
	"r431e": "r431e_dalam_1_tahun_terakhir_apakah_ikut_program_pip",
	"r431f": "r431f_dalam_1_tahun_terakhir_apakah_memiliki_jaminan_tenagakerja",
}

// findFieldName finds the actual column name in the table that matches kode_variabel.
// If SHOW COLUMNS fails (e.g. user has no permission on ugdk.pronangkis_data_potensi_sasaran),
// falls back to kodeVariabelToColumn so filter clauses are still applied; fix DB permission to run the query.
func findFieldName(db *sql.DB, tableName string, kodeVariabel string) (string, bool) {
	log.Printf("🔍 [findFieldName] Looking for field matching: %s in table: %s", kodeVariabel, tableName)

	// Get all columns from the table (supports qualified name e.g. ugdk.pronangkis_data_potensi_sasaran)
	query := fmt.Sprintf("SHOW COLUMNS FROM %s", tableName)
	rows, err := db.Query(query)
	if err != nil {
		log.Printf("❌ [findFieldName] Error getting columns from %s: %v", tableName, err)
		// Fallback: use hardcoded mapping so filter is applied; query may still fail with SELECT denied until DB user has permission
		if mapped, ok := kodeVariabelToColumn[kodeVariabel]; ok {
			log.Printf("⚠️ [findFieldName] Using mapping fallback (table not accessible): %s -> %s (grant SELECT on %s to fix)", kodeVariabel, mapped, tableName)
			return mapped, true
		}
		return "", false
	}
	defer rows.Close()

	var tableFields []string
	for rows.Next() {
		var field, fieldType, null, key, defaultValue, extra sql.NullString
		if err := rows.Scan(&field, &fieldType, &null, &key, &defaultValue, &extra); err == nil {
			tableFields = append(tableFields, field.String)
		}
	}

	log.Printf("📋 [findFieldName] Found %d columns in %s", len(tableFields), tableName)

	// Method 0: Hardcoded mapping (sama dengan PHP Data_kemiskinan_model) - cek dulu kolom ada di tabel
	if mapped, ok := kodeVariabelToColumn[kodeVariabel]; ok {
		for _, f := range tableFields {
			if strings.EqualFold(f, mapped) {
				log.Printf("✅ [findFieldName] Found via mapping: %s -> %s", kodeVariabel, f)
				return f, true
			}
		}
		// Mapping ada tapi kolom tidak ada di tabel (e.g. table in different DB or no permission) - use mapping anyway so filter is applied
		log.Printf("⚠️ [findFieldName] Mapped column %s for %s not in table list - using mapping anyway (table: %s)", mapped, kodeVariabel, tableName)
		return mapped, true
	}

	// Method 1: Exact match (case-insensitive)
	kodeVariabelLower := strings.ToLower(kodeVariabel)
	for _, field := range tableFields {
		if strings.EqualFold(field, kodeVariabel) {
			log.Printf("✅ [findFieldName] Found exact match: %s -> %s", kodeVariabel, field)
			return field, true
		}
	}

	// Method 2: Prefix match with underscore (e.g., r505 -> r505_xxx)
	matches := []string{}
	for _, field := range tableFields {
		fieldLower := strings.ToLower(field)
		if strings.HasPrefix(fieldLower, kodeVariabelLower+"_") {
			matches = append(matches, field)
		}
	}
	if len(matches) > 0 {
		log.Printf("✅ [findFieldName] Found prefix match: %s -> %s (found %d matches: %v)", kodeVariabel, matches[0], len(matches), matches)
		return matches[0], true
	}

	// Method 3: Starts with match (e.g., r505 -> r505xxx)
	for _, field := range tableFields {
		fieldLower := strings.ToLower(field)
		if strings.HasPrefix(fieldLower, kodeVariabelLower) && len(field) > len(kodeVariabel) {
			nextChar := field[len(kodeVariabel) : len(kodeVariabel)+1]
			if nextChar == "_" || (nextChar >= "0" && nextChar <= "9") || (nextChar >= "a" && nextChar <= "z") || (nextChar >= "A" && nextChar <= "Z") {
				log.Printf("✅ [findFieldName] Found starts-with match: %s -> %s", kodeVariabel, field)
				return field, true
			}
		}
	}

	log.Printf("❌ [findFieldName] Field NOT FOUND for kode_variabel: %s in table %s", kodeVariabel, tableName)

	// Log some sample fields that start with similar pattern for debugging
	sampleFields := []string{}
	for _, field := range tableFields {
		if len(sampleFields) < 20 {
			// Show fields that might be related
			if strings.Contains(strings.ToLower(field), strings.ToLower(kodeVariabel)) ||
				strings.HasPrefix(strings.ToLower(field), "r") {
				sampleFields = append(sampleFields, field)
			}
		}
	}
	if len(sampleFields) > 0 {
		log.Printf("💡 [findFieldName] Sample related fields: %v", sampleFields)
	}

	return "", false
}

// FilterResult contains information about filter application
type FilterResult struct {
	FiltersApplied int
	FieldsNotFound int
	Error          error
}

// mysqlPermissionDeniedMessage returns a user-friendly message for MySQL error 1142 (SELECT/table access denied), or "" if not that error.
func mysqlPermissionDeniedMessage(err error) string {
	var mysqlErr *mysql.MySQLError
	if !errors.As(err, &mysqlErr) || mysqlErr.Number != 1142 {
		return ""
	}
	return "Database permission denied: user needs SELECT on table pronangkis_data_potensi_sasaran. " +
		"Ask DBA to run: GRANT SELECT ON ugdk.pronangkis_data_potensi_sasaran TO 'ugdkdata'@'trust-ugdk.banyuwangikab.go.id'; FLUSH PRIVILEGES;"
}

// applyProgramFilters applies program filters to the query
func applyProgramFilters(db *sql.DB, baseQuery *strings.Builder, countQuery *strings.Builder, args *[]interface{}, filterData FilterData, logic string, tableName string) FilterResult {
	// Use alias 'pds' for pronangkis_data_potensi_sasaran table (qualified or not)
	tableAlias := tableName
	if tableName == "pronangkis_data_potensi_sasaran" || tableName == "ugdk.pronangkis_data_potensi_sasaran" {
		tableAlias = "pds"
		log.Printf("📝 [applyProgramFilters] Using alias 'pds' for table %s", tableName)
	}
	if len(filterData) == 0 {
		log.Printf("⚠️ [applyProgramFilters] filterData is EMPTY - NO FILTERS WILL BE APPLIED!")
		return FilterResult{FiltersApplied: 0, FieldsNotFound: 0, Error: nil}
	}

	log.Printf("🔧 [applyProgramFilters] Starting - logic: %s, filter count: %d", logic, len(filterData))
	log.Printf("📊 [applyProgramFilters] Filter data:")
	for kode, jawabanList := range filterData {
		log.Printf("   - %s: %v (%d values)", kode, jawabanList, len(jawabanList))
	}

	// Store original query to check if it changed
	originalBaseQuery := baseQuery.String()
	originalCountQuery := countQuery.String()
	originalArgsCount := len(*args)

	log.Printf("📝 [applyProgramFilters] Query BEFORE filter:")
	log.Printf("   Base: %s", originalBaseQuery)
	log.Printf("   Count: %s", originalCountQuery)
	log.Printf("   Args count: %d", originalArgsCount)

	// Get table fields once (cache for performance)
	fieldCache := make(map[string]string)
	filtersApplied := 0
	fieldsNotFound := 0

	if logic == "or" {
		// OR logic: (field1 IN (...) OR field2 IN (...))
		baseQuery.WriteString(" AND (")
		countQuery.WriteString(" AND (")

		first := true
		for kodeVariabel, namaJawabanList := range filterData {
			if len(namaJawabanList) == 0 {
				log.Printf("⚠️ [applyProgramFilters] Skipping %s: empty nama_jawaban_list", kodeVariabel)
				continue
			}

			// Find field name
			fieldName, found := fieldCache[kodeVariabel]
			if !found {
				var ok bool
				fieldName, ok = findFieldName(db, tableName, kodeVariabel)
				if !ok {
					log.Printf("❌ [applyProgramFilters] Field NOT FOUND for kode_variabel: %s - SKIPPING FILTER", kodeVariabel)
					fieldsNotFound++
					continue
				}
				fieldCache[kodeVariabel] = fieldName
			}

			if !first {
				baseQuery.WriteString(" OR ")
				countQuery.WriteString(" OR ")
			}
			first = false

			// Build IN clause
			placeholders := make([]string, len(namaJawabanList))
			for i := range namaJawabanList {
				placeholders[i] = "?"
				*args = append(*args, namaJawabanList[i])
			}

			filterClause := fmt.Sprintf("%s.%s IN (%s)", tableAlias, fieldName, strings.Join(placeholders, ","))
			baseQuery.WriteString(filterClause)
			countQuery.WriteString(filterClause)

			log.Printf("✅ [applyProgramFilters] Applied filter: %s.%s IN (%v)", tableAlias, fieldName, namaJawabanList)
			filtersApplied++
		}

		if filtersApplied > 0 {
			baseQuery.WriteString(")")
			countQuery.WriteString(")")
			log.Printf("✅ [applyProgramFilters] Applied %d OR filters successfully", filtersApplied)
		} else {
			// Remove the opening parenthesis if no filters were applied
			baseQueryStr := baseQuery.String()
			countQueryStr := countQuery.String()
			if strings.HasSuffix(baseQueryStr, " AND (") {
				baseQuery.Reset()
				baseQuery.WriteString(strings.TrimSuffix(baseQueryStr, " AND ("))
				countQuery.Reset()
				countQuery.WriteString(strings.TrimSuffix(countQueryStr, " AND ("))
			}
			log.Printf("❌ [applyProgramFilters] NO FILTERS APPLIED - All %d fields were not found!", fieldsNotFound)
		}
	} else {
		// AND logic: field1 IN (...) AND field2 IN (...)
		for kodeVariabel, namaJawabanList := range filterData {
			if len(namaJawabanList) == 0 {
				log.Printf("⚠️ [applyProgramFilters] Skipping %s: empty nama_jawaban_list", kodeVariabel)
				continue
			}

			// Find field name
			fieldName, found := fieldCache[kodeVariabel]
			if !found {
				var ok bool
				fieldName, ok = findFieldName(db, tableName, kodeVariabel)
				if !ok {
					log.Printf("❌ [applyProgramFilters] Field NOT FOUND for kode_variabel: %s - SKIPPING FILTER", kodeVariabel)
					fieldsNotFound++
					continue
				}
				fieldCache[kodeVariabel] = fieldName
			}

			// Build IN clause
			placeholders := make([]string, len(namaJawabanList))
			for i := range namaJawabanList {
				placeholders[i] = "?"
				*args = append(*args, namaJawabanList[i])
			}

			filterClause := fmt.Sprintf(" AND %s.%s IN (%s)", tableAlias, fieldName, strings.Join(placeholders, ","))
			baseQuery.WriteString(filterClause)
			countQuery.WriteString(filterClause)

			log.Printf("✅ [applyProgramFilters] Applied filter: %s.%s IN (%v)", tableAlias, fieldName, namaJawabanList)
			filtersApplied++
		}

		if filtersApplied > 0 {
			log.Printf("✅ [applyProgramFilters] Applied %d AND filters successfully", filtersApplied)
		} else {
			log.Printf("❌ [applyProgramFilters] NO FILTERS APPLIED - All %d fields were not found!", fieldsNotFound)
		}
	}

	// Verify that query actually changed
	newBaseQuery := baseQuery.String()
	newCountQuery := countQuery.String()
	newArgsCount := len(*args)

	log.Printf("📝 [applyProgramFilters] Query AFTER filter:")
	log.Printf("   Base: %s", newBaseQuery)
	log.Printf("   Count: %s", newCountQuery)
	log.Printf("   Args count: %d", newArgsCount)

	if originalBaseQuery == newBaseQuery && originalCountQuery == newCountQuery {
		log.Printf("❌ [applyProgramFilters] CRITICAL: Query did NOT change! Filters were not applied!")
		log.Printf("   Original base query: %s", originalBaseQuery)
		log.Printf("   New base query: %s", newBaseQuery)
		log.Printf("   Filters applied: %d, Fields not found: %d", filtersApplied, fieldsNotFound)
		if fieldsNotFound > 0 {
			log.Printf("   ⚠️ All fields were not found - check findFieldName logs above")
		}
		return FilterResult{FiltersApplied: filtersApplied, FieldsNotFound: fieldsNotFound, Error: fmt.Errorf("filters were not applied - query unchanged")}
	} else {
		log.Printf("✅ [applyProgramFilters] Query UPDATED successfully")
		log.Printf("   Base query changed: %d -> %d chars", len(originalBaseQuery), len(newBaseQuery))
		log.Printf("   Count query changed: %d -> %d chars", len(originalCountQuery), len(newCountQuery))
		log.Printf("   Args count changed: %d -> %d", originalArgsCount, newArgsCount)
		log.Printf("   Filters applied: %d", filtersApplied)
	}

	return FilterResult{FiltersApplied: filtersApplied, FieldsNotFound: fieldsNotFound, Error: nil}
}

func handleUsers(w http.ResponseWriter, r *http.Request) {
	// DB user (e.g. ugdkdata) must have SELECT on ugdk.pronangkis_data_potensi_sasaran when using program filter.
	// If you see "SELECT command denied" for that table, run: GRANT SELECT ON ugdk.pronangkis_data_potensi_sasaran TO 'ugdkdata'@'%'; FLUSH PRIVILEGES;
	db, err := sql.Open("mysql", "ugdkdata:teamugdk3510!@#$@tcp(103.202.227.150:3306)/db_sosial")
	if err != nil {
		log.Println("❌ Database connection error:", err)
		http.Error(w, "Database connection error", http.StatusInternalServerError)
		return
	}
	defer db.Close()

	// Test connection
	if err := db.Ping(); err != nil {
		log.Printf("❌ Database ping failed: %v", err)
		http.Error(w, "Database connection failed", http.StatusInternalServerError)
		return
	}

	// --- Ambil parameter (dari GET atau POST; PHP kirim filter_data pakai POST)
	if err := r.ParseForm(); err != nil {
		log.Printf("⚠️ [handleUsers] ParseForm error: %v", err)
	}
	form := r.Form
	if form == nil {
		form = r.URL.Query()
	}
	getParam := func(key string) string {
		if form != nil && len(form[key]) > 0 {
			return form[key][0]
		}
		return r.URL.Query().Get(key)
	}
	queryUnit := getParam("kec")
	queryDeskel := getParam("kel")
	queryName := getParam("name")
	queryNik := getParam("nik")
	queryDesil := getParam("desil")
	queryProgramID := getParam("program_id")
	queryLogic := getParam("indikator_logic")
	queryFilterData := getParam("filter_data")
	pageStr := getParam("page")
	perPageStr := getParam("per_page")

	log.Printf("📥 [handleUsers] Request received (method: %s)", r.Method)
	log.Printf("   - program_id: %s", queryProgramID)
	log.Printf("   - filter_data present: %v", queryFilterData != "")
	log.Printf("   - indikator_logic: %s", queryLogic)
	log.Printf("   - page: %s, per_page: %s", pageStr, perPageStr)
	log.Printf("   - name: %s, nik: %s, desil: %s, kec: %s, kel: %s", queryName, queryNik, queryDesil, queryUnit, queryDeskel)

	// --- Default nilai pagination
	page := 1
	perPage := 10

	if p, err := strconv.Atoi(pageStr); err == nil && p > 0 {
		page = p
	}
	if pp, err := strconv.Atoi(perPageStr); err == nil && pp > 0 {
		perPage = pp
	}

	// Default logic to "and"
	if queryLogic == "" {
		queryLogic = "and"
	}

	offset := (page - 1) * perPage

	// --- Build query
	// Check if we need to join with pronangkis_data_potensi_sasaran for indicator columns
	// If program_id is provided, we MUST use pronangkis_data_potensi_sasaran for filtering
	usePotensiSasaran := false
	if queryProgramID != "" {
		// Always use pronangkis_data_potensi_sasaran when program_id is provided
		// because filter data comes from this table and we need to join to apply filters
		usePotensiSasaran = true
		log.Printf("✅ [handleUsers] program_id provided - Will use pronangkis_data_potensi_sasaran for indicator filtering")

		// Optional: Verify table exists (but don't fail if check fails)
		tableCheckQuery := "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = 'db_sosial' AND table_name = 'pronangkis_data_potensi_sasaran'"
		var tableExists int
		err := db.QueryRow(tableCheckQuery).Scan(&tableExists)
		if err == nil && tableExists > 0 {
			log.Printf("✅ [handleUsers] Table pronangkis_data_potensi_sasaran exists in db_sosial")
		} else {
			log.Printf("⚠️ [handleUsers] Could not verify table existence, but will proceed with join")
		}
	}

	baseQuery := strings.Builder{}
	countQuery := strings.Builder{}

	if usePotensiSasaran {
		// Use pronangkis_data_potensi_sasaran which has indicator columns
		baseQuery.WriteString(`SELECT 
			master_dtsen.id as id_sasaran,
			master_dtsen.NIK,
			master_dtsen.nama_lengkap,
			master_dtsen.alamat,
			master_dtsen.NO_KEC,
			v_unor_smart.NAMA_KEC,
			master_dtsen.NO_KEL,
			v_unor_smart.NAMA_KEL,
			master_dtsen.NO_KK,
			master_dtsen.rt,master_dtsen.rw,
			master_dtsen.PBI_JK,master_dtsen.BANSOS_PKH,
			master_dtsen.BANSOS_SEMBAKO,master_dtsen.desil_nasional
			FROM master_dtsen 
			INNER JOIN pronangkis_data_potensi_sasaran pds ON master_dtsen.NIK = pds.NIK
			left JOIN v_unor_smart 
				ON v_unor_smart.NO_KEC = master_dtsen.NO_KEC 
				AND v_unor_smart.NO_KEL = master_dtsen.NO_KEL
			WHERE 1=1`)

		countQuery.WriteString(`SELECT COUNT(DISTINCT master_dtsen.id) 
			FROM master_dtsen 
			INNER JOIN pronangkis_data_potensi_sasaran pds ON master_dtsen.NIK = pds.NIK
			WHERE 1=1`)
	} else {
		// Use master_dtsen only (no indicator columns)
		baseQuery.WriteString(`SELECT 
			master_dtsen.id as id_sasaran,
			master_dtsen.NIK,
			master_dtsen.nama_lengkap,
			master_dtsen.alamat,
			master_dtsen.NO_KEC,
			v_unor_smart.NAMA_KEC,
			master_dtsen.NO_KEL,
			v_unor_smart.NAMA_KEL,
			master_dtsen.NO_KK,
			master_dtsen.rt,master_dtsen.rw,
			master_dtsen.PBI_JK,master_dtsen.BANSOS_PKH,
			master_dtsen.BANSOS_SEMBAKO,master_dtsen.desil_nasional
			FROM master_dtsen 
			left JOIN v_unor_smart 
				ON v_unor_smart.NO_KEC = master_dtsen.NO_KEC 
				AND v_unor_smart.NO_KEL = master_dtsen.NO_KEL
			WHERE 1=1`)

		countQuery.WriteString(`SELECT COUNT(*) 
			FROM master_dtsen 
			WHERE 1=1`)
	}

	args := []interface{}{}

	if queryName != "" {
		baseQuery.WriteString(" AND master_dtsen.nama_lengkap LIKE ?")
		countQuery.WriteString(" AND master_dtsen.nama_lengkap LIKE ?")
		args = append(args, "%"+queryName+"%")
	}
	if queryDeskel != "" {
		baseQuery.WriteString(" AND master_dtsen.NO_KEL = ?")
		countQuery.WriteString(" AND master_dtsen.NO_KEL = ?")
		args = append(args, queryDeskel)
	}
	if queryUnit != "" {
		baseQuery.WriteString(" AND master_dtsen.NO_KEC = ?")
		countQuery.WriteString(" AND master_dtsen.NO_KEC = ?")
		args = append(args, queryUnit)
	}
	if queryNik != "" {
		baseQuery.WriteString(" AND master_dtsen.NIK = ?")
		countQuery.WriteString(" AND master_dtsen.NIK = ?")
		args = append(args, queryNik)
	}

	if queryDesil != "" {
		baseQuery.WriteString(" AND master_dtsen.desil_nasional = ?")
		countQuery.WriteString(" AND master_dtsen.desil_nasional = ?")
		args = append(args, queryDesil)
	}

	// --- Apply program filter if program_id is provided
	filterApplied := false
	var filterDataForDebug FilterData
	filterResultForDebug := FilterResult{FiltersApplied: 0, FieldsNotFound: 0, Error: nil}
	var programIDForDebug string
	var filterDataFound bool = false
	var filterDataError error = nil
	var databaseUsedForDebug string = ""
	if queryProgramID != "" {
		programIDForDebug = queryProgramID
		programID, err := strconv.Atoi(queryProgramID)
		if err == nil && programID > 0 {
			log.Printf("🔍 [handleUsers] Processing program filter for program_id: %d", programID)
			var filterData FilterData
			// Prioritaskan filter_data dari request (PHP kirim dari ugdk) agar filter jalan meski Go tidak akses ugdk
			if queryFilterData != "" {
				rawFilter := queryFilterData
				if decoded, err := url.QueryUnescape(rawFilter); err == nil && decoded != rawFilter {
					rawFilter = decoded
				}
				if err := json.Unmarshal([]byte(rawFilter), &filterData); err == nil && len(filterData) > 0 {
					databaseUsedForDebug = "php"
					filterDataFound = true
					filterDataForDebug = filterData
					log.Printf("✅ [handleUsers] Using filter_data from request (PHP/ugdk): %d kode_variabel entries", len(filterData))
					for kode, jawabanList := range filterData {
						log.Printf("   - %s: %v (%d values)", kode, jawabanList, len(jawabanList))
					}
				} else {
					if err != nil {
						log.Printf("⚠️ [handleUsers] Invalid filter_data JSON from request: %v", err)
					}
					filterData = nil
				}
			}
			if len(filterData) == 0 {
				filterDataResult := getIndikatorFilterDataByProgramWithInfo(db, programID)
				filterData = filterDataResult.FilterData
				filterDataError = filterDataResult.ConnectionError
				databaseUsedForDebug = filterDataResult.DatabaseUsed
				log.Printf("📊 [handleUsers] Filter data from Go/ugdk: %d kode_variabel entries (database: %s)", len(filterData), databaseUsedForDebug)
				if filterDataError != nil {
					log.Printf("❌ [handleUsers] Error connecting to database: %v", filterDataError)
				}
			}

			if len(filterData) > 0 {
				filterDataFound = true
				filterDataForDebug = filterData // Store for debug
				log.Printf("📋 [handleUsers] Filter data details:")
				for kode, jawabanList := range filterData {
					log.Printf("   - %s: %v (%d values)", kode, jawabanList, len(jawabanList))
				}

				// CRITICAL: If filter data is found, we MUST use pronangkis_data_potensi_sasaran
				// Rebuild query if needed to include join with pronangkis_data_potensi_sasaran
				if !usePotensiSasaran {
					log.Printf("⚠️ [handleUsers] Filter data found but usePotensiSasaran is false - rebuilding query with join")
					usePotensiSasaran = true

					// Rebuild base query with join
					baseQuery.Reset()
					baseQuery.WriteString(`SELECT 
						master_dtsen.id as id_sasaran,
						master_dtsen.NIK,
						master_dtsen.nama_lengkap,
						master_dtsen.alamat,
						master_dtsen.NO_KEC,
						v_unor_smart.NAMA_KEC,
						master_dtsen.NO_KEL,
						v_unor_smart.NAMA_KEL,
						master_dtsen.NO_KK,
						master_dtsen.rt,master_dtsen.rw,
						master_dtsen.PBI_JK,master_dtsen.BANSOS_PKH,
						master_dtsen.BANSOS_SEMBAKO,master_dtsen.desil_nasional
						FROM master_dtsen 
						INNER JOIN pronangkis_data_potensi_sasaran pds ON master_dtsen.NIK = pds.NIK
						left JOIN v_unor_smart 
							ON v_unor_smart.NO_KEC = master_dtsen.NO_KEC 
							AND v_unor_smart.NO_KEL = master_dtsen.NO_KEL
						WHERE 1=1`)

					// Rebuild count query with join
					countQuery.Reset()
					countQuery.WriteString(`SELECT COUNT(DISTINCT master_dtsen.id) 
						FROM master_dtsen 
						INNER JOIN pronangkis_data_potensi_sasaran pds ON master_dtsen.NIK = pds.NIK
						WHERE 1=1`)

					// Rebuild args in the same order
					args = []interface{}{}

					// Re-apply other filters that were already added (in same order as before)
					if queryName != "" {
						baseQuery.WriteString(" AND master_dtsen.nama_lengkap LIKE ?")
						countQuery.WriteString(" AND master_dtsen.nama_lengkap LIKE ?")
						args = append(args, "%"+queryName+"%")
					}
					if queryDeskel != "" {
						baseQuery.WriteString(" AND master_dtsen.NO_KEL = ?")
						countQuery.WriteString(" AND master_dtsen.NO_KEL = ?")
						args = append(args, queryDeskel)
					}
					if queryUnit != "" {
						baseQuery.WriteString(" AND master_dtsen.NO_KEC = ?")
						countQuery.WriteString(" AND master_dtsen.NO_KEC = ?")
						args = append(args, queryUnit)
					}
					if queryNik != "" {
						baseQuery.WriteString(" AND master_dtsen.NIK = ?")
						countQuery.WriteString(" AND master_dtsen.NIK = ?")
						args = append(args, queryNik)
					}
					if queryDesil != "" {
						baseQuery.WriteString(" AND master_dtsen.desil_nasional = ?")
						countQuery.WriteString(" AND master_dtsen.desil_nasional = ?")
						args = append(args, queryDesil)
					}

					log.Printf("✅ [handleUsers] Query rebuilt with pronangkis_data_potensi_sasaran join")
					log.Printf("📝 [handleUsers] Args rebuilt: %d args", len(args))
				}

				// Store query before filter
				queryBeforeFilter := baseQuery.String()
				countQueryBeforeFilter := countQuery.String()
				argsBeforeFilter := len(args)

				// Gunakan tabel ugdk.pronangkis_data_potensi_sasaran jika filter data dari ugdk atau dari PHP (kolom indikator ada di sana)
				filterTableName := "pronangkis_data_potensi_sasaran"
				if databaseUsedForDebug == "ugdk" || databaseUsedForDebug == "php" {
					filterTableName = "ugdk.pronangkis_data_potensi_sasaran"
					baseQueryStr := baseQuery.String()
					countQueryStr := countQuery.String()
					baseQueryStr = strings.Replace(baseQueryStr, "INNER JOIN pronangkis_data_potensi_sasaran pds ", "INNER JOIN ugdk.pronangkis_data_potensi_sasaran pds ", 1)
					countQueryStr = strings.Replace(countQueryStr, "INNER JOIN pronangkis_data_potensi_sasaran pds ", "INNER JOIN ugdk.pronangkis_data_potensi_sasaran pds ", 1)
					baseQuery.Reset()
					baseQuery.WriteString(baseQueryStr)
					countQuery.Reset()
					countQuery.WriteString(countQueryStr)
					log.Printf("📊 [handleUsers] Using ugdk.pronangkis_data_potensi_sasaran for indicator filtering (filter data from %s)", databaseUsedForDebug)
				} else {
					log.Printf("📊 [handleUsers] Using pronangkis_data_potensi_sasaran table for indicator filtering")
				}

				filterResultForDebug = applyProgramFilters(db, &baseQuery, &countQuery, &args, filterData, queryLogic, filterTableName)
				if filterResultForDebug.Error != nil {
					log.Printf("❌ [handleUsers] Error applying program filters: %v", filterResultForDebug.Error)
				} else {
					// Log query after filter
					queryAfterFilter := baseQuery.String()
					countQueryAfterFilter := countQuery.String()
					argsAfterFilter := len(args)

					if queryBeforeFilter != queryAfterFilter {
						filterApplied = true
						log.Printf("✅ [handleUsers] Query UPDATED with filters")
						log.Printf("📝 [handleUsers] Base query before: %s", queryBeforeFilter)
						log.Printf("📝 [handleUsers] Base query after: %s", queryAfterFilter)
						log.Printf("📝 [handleUsers] Count query before: %s", countQueryBeforeFilter)
						log.Printf("📝 [handleUsers] Count query after: %s", countQueryAfterFilter)
						log.Printf("📝 [handleUsers] Args count: %d -> %d", argsBeforeFilter, argsAfterFilter)
					} else {
						log.Printf("❌ [handleUsers] CRITICAL: Query NOT CHANGED - filters were NOT applied!")
						log.Printf("   This means applyProgramFilters did not modify the query!")
						log.Printf("   Check applyProgramFilters logs above for details.")
					}
				}
			} else {
				filterDataFound = false
				log.Printf("❌ [handleUsers] NO FILTER DATA - program_id %d has no indikator configured.", programID)
				log.Printf("   Please check:")
				log.Printf("   1. Does pronangkis_potensi_sasaran_indikator_trx have data for id_bantuan = %d?", programID)
				log.Printf("   2. Do those rows have matching data in data_jawaban_form_regsosek?")
				log.Printf("   3. Are kode_variabel and nama_jawaban not NULL/empty?")
				log.Printf("⚠️ [handleUsers] WARNING: program_id %d was provided but no filter data found!", programID)
				log.Printf("⚠️ [handleUsers] This might indicate:")
				log.Printf("   - Program %d has no indicators configured in pronangkis_potensi_sasaran_indikator_trx", programID)
				log.Printf("   - OR there's a data mismatch between tables")
				// Program dipilih tapi tidak ada indikator → datatable harus kosong (filter penting: program + kecamatan + desa/kel)
			}
		} else {
			log.Printf("❌ [handleUsers] Invalid program_id: %s, error: %v", queryProgramID, err)
		}
	} else {
		log.Printf("ℹ️ [handleUsers] No program_id provided - returning all data")
	}

	// Jika program bantuan dipilih tetapi tidak ada indikator yang dikonfigurasi → kembalikan data kosong
	if queryProgramID != "" && !filterDataFound {
		log.Printf("ℹ️ [handleUsers] Program %s dipilih tetapi tidak ada indikator dikonfigurasi - mengembalikan data kosong", queryProgramID)
		dbUsed := databaseUsedForDebug
		if dbUsed == "" {
			dbUsed = "none"
		}
		resp := DataTablesResponse{
			Status:     true,
			Message:    "Tidak ada indikator yang dikonfigurasi untuk program ini",
			Data:       []UserResponse{},
			TotalRows:  0,
			Page:       page,
			PerPage:    perPage,
			TotalPages: 0,
			Debug: &DebugInfo{
				ProgramID:         programIDForDebug,
				IndikatorLogic:    queryLogic,
				FilterDataFound:   false,
				FilterApplied:     false,
				FiltersApplied:    0,
				FilterDataCount:   0,
				UsePotensiSasaran: usePotensiSasaran,
				DatabaseUsed:      dbUsed,
				ConnectionStatus:  "No filter data (program has no indikator or PHP/Go could not load it)",
			},
		}
		w.Header().Set("Content-Type", "application/json")
		w.Header().Set("Cache-Control", "no-cache, no-store, must-revalidate")
		w.Header().Set("Pragma", "no-cache")
		json.NewEncoder(w).Encode(resp)
		return
	}

	log.Printf("📊 [handleUsers] Filter applied status: %v", filterApplied)

	// Log final queries for debugging
	log.Printf("📝 [handleUsers] Final count query: %s", countQuery.String())
	log.Printf("📝 [handleUsers] Final data query: %s", baseQuery.String())
	log.Printf("📝 [handleUsers] Query args count: %d", len(args))
	if len(args) > 0 && len(args) <= 20 {
		log.Printf("📝 [handleUsers] Query args: %v", args)
	} else if len(args) > 20 {
		log.Printf("📝 [handleUsers] Query args (first 20): %v", args[:20])
	}

	// --- Hitung total data
	var totalRows int
	log.Printf("🔍 [handleUsers] Executing count query...")
	log.Printf("   Query: %s", countQuery.String())
	log.Printf("   Args count: %d", len(args))

	err = db.QueryRow(countQuery.String(), args...).Scan(&totalRows)
	if err != nil {
		log.Printf("❌ [handleUsers] Count query error: %v", err)
		log.Printf("❌ [handleUsers] Failed query: %s", countQuery.String())
		log.Printf("❌ [handleUsers] Query args count: %d", len(args))
		if len(args) > 0 && len(args) <= 20 {
			log.Printf("❌ [handleUsers] Query args: %v", args)
		} else if len(args) > 20 {
			log.Printf("❌ [handleUsers] Query args (first 20): %v", args[:20])
		}
		log.Printf("❌ [handleUsers] Error type: %T", err)
		log.Printf("❌ [handleUsers] Error details: %+v", err)

		// Return JSON with clear message for MySQL permission denied (1142) so frontend can show it
		if msg := mysqlPermissionDeniedMessage(err); msg != "" {
			w.Header().Set("Content-Type", "application/json")
			w.WriteHeader(http.StatusForbidden)
			json.NewEncoder(w).Encode(DataTablesResponse{
				Status:  false,
				Message: msg,
				Data:    []UserResponse{},
			})
			return
		}
		http.Error(w, fmt.Sprintf("Count error: %v", err), http.StatusInternalServerError)
		return
	}

	log.Printf("📊 [handleUsers] Total rows after filter: %d", totalRows)

	// Warn if filter was requested but total_rows is still very high
	if queryProgramID != "" {
		programID, _ := strconv.Atoi(queryProgramID)
		if programID > 0 && totalRows > 500000 {
			log.Printf("❌ [handleUsers] ⚠️ WARNING: program_id filter was requested (%d) but total_rows is very high (%d)", programID, totalRows)
			log.Printf("   This indicates the filter is NOT working correctly!")
			log.Printf("   Please check:")
			log.Printf("   1. Is filter data found? (check getIndikatorFilterDataByProgram logs)")
			log.Printf("   2. Are fields found? (check findFieldName logs)")
			log.Printf("   3. Are filters applied? (check applyProgramFilters logs)")
		} else if programID > 0 {
			log.Printf("✅ [handleUsers] Filter appears to be working - total_rows reduced to: %d", totalRows)
		}
	}

	// ✅ Kalau tidak ada data, langsung balikin JSON kosong (dengan debug agar Connection Status tidak "(not set)")
	if totalRows == 0 {
		log.Printf("ℹ️ [handleUsers] No data found after filter")
		var debugInfo *DebugInfo
		if queryProgramID != "" {
			connStatus := "No filter data"
			if filterDataError != nil {
				connStatus = "Error: " + filterDataError.Error()
			} else if databaseUsedForDebug != "" {
				connStatus = "Success (" + databaseUsedForDebug + ")"
			}
			debugInfo = &DebugInfo{
				ProgramID:         programIDForDebug,
				IndikatorLogic:    queryLogic,
				FilterDataFound:   filterDataFound,
				FilterDataCount:   len(filterDataForDebug),
				DatabaseUsed:      databaseUsedForDebug,
				ConnectionStatus:  connStatus,
				UsePotensiSasaran: usePotensiSasaran,
				FiltersApplied:    filterResultForDebug.FiltersApplied,
				FieldsNotFound:    filterResultForDebug.FieldsNotFound,
			}
			if filterDataError != nil {
				debugInfo.FilterDataError = filterDataError.Error()
			}
		}
		resp := DataTablesResponse{
			Status:     true,
			Message:    "No data found",
			Data:       []UserResponse{},
			TotalRows:  0,
			Page:       page,
			PerPage:    perPage,
			TotalPages: 0,
			Debug:      debugInfo,
		}
		w.Header().Set("Content-Type", "application/json")
		if queryProgramID != "" {
			w.Header().Set("Cache-Control", "no-cache, no-store, must-revalidate")
			w.Header().Set("Pragma", "no-cache")
		}
		json.NewEncoder(w).Encode(resp)
		return
	}

	// Save query before adding LIMIT/OFFSET for debug
	dataQueryForDebug := baseQuery.String()
	countQueryForDebug := countQuery.String()
	argsForDebug := make([]interface{}, len(args))
	copy(argsForDebug, args)

	// --- Tambahkan limit & offset
	baseQuery.WriteString(" LIMIT ? OFFSET ?")
	args = append(args, perPage, offset)

	// --- Eksekusi query
	rows, err := db.Query(baseQuery.String(), args...)
	if err != nil {
		log.Printf("❌ [handleUsers] Select query error: %v", err)
		log.Printf("❌ [handleUsers] Failed query: %s", baseQuery.String())
		log.Printf("❌ [handleUsers] Query args: %v", args)
		if msg := mysqlPermissionDeniedMessage(err); msg != "" {
			w.Header().Set("Content-Type", "application/json")
			w.WriteHeader(http.StatusForbidden)
			json.NewEncoder(w).Encode(DataTablesResponse{
				Status:  false,
				Message: msg,
				Data:    []UserResponse{},
			})
			return
		}
		http.Error(w, "Query error", http.StatusInternalServerError)
		return
	}
	defer rows.Close()

	var users []UserResponse
	for rows.Next() {
		var user User
		err := rows.Scan(&user.Is_Sasaran, &user.ID, &user.Name, &user.Unit, &user.Kec, &user.NamaKec, &user.Kel, &user.NamaKel, &user.NoKK, &user.NoRT, &user.NoRW, &user.PbiJK, &user.BansosPKH, &user.BansosSembako, &user.DesilNasional)
		if err != nil {
			log.Println("❌ Scan error:", err)
			continue // ✅ lanjutkan loop, jangan hentikan service
		}
		users = append(users, UserResponse{
			Is_Sasaran:    user.Is_Sasaran.String,
			ID:            user.ID.String,
			Name:          user.Name.String,
			Unit:          user.Unit.String,
			Kec:           user.Kec.String,
			NamaKec:       user.NamaKec.String,
			Kel:           user.Kel.String,
			NamaKel:       user.NamaKel.String,
			NoKK:          user.NoKK.String,
			NoRT:          user.NoRT.String,
			NoRW:          user.NoRW.String,
			PbiJK:         user.PbiJK.String,
			BansosPKH:     user.BansosPKH.String,
			BansosSembako: user.BansosSembako.String,
			DesilNasional: user.DesilNasional.String,
		})
	}

	log.Printf("✅ [handleUsers] Returning %d rows (page %d, per_page %d, total: %d)", len(users), page, perPage, totalRows)

	// --- Kembalikan sebagai JSON
	totalPages := (totalRows + perPage - 1) / perPage

	// Prepare debug info
	var debugInfo *DebugInfo
	if queryProgramID != "" || filterApplied {
		debugInfo = &DebugInfo{
			Query:             dataQueryForDebug,
			CountQuery:        countQueryForDebug,
			Args:              argsForDebug,
			FilterApplied:     filterApplied,
			UsePotensiSasaran: usePotensiSasaran,
			ProgramID:         programIDForDebug,
			IndikatorLogic:    queryLogic,
		}

		// Add filter data if available
		if len(filterDataForDebug) > 0 {
			filterDataMap := make(map[string]interface{})
			for kode, jawabanList := range filterDataForDebug {
				filterDataMap[kode] = jawabanList
			}
			debugInfo.FilterData = filterDataMap
		}

		// Add filter result info
		debugInfo.FiltersApplied = filterResultForDebug.FiltersApplied
		debugInfo.FieldsNotFound = filterResultForDebug.FieldsNotFound
		debugInfo.FilterDataFound = filterDataFound
		debugInfo.FilterDataCount = len(filterDataForDebug)
		if filterDataError != nil {
			debugInfo.FilterDataError = filterDataError.Error()
		}
		debugInfo.DatabaseUsed = databaseUsedForDebug
		if filterDataError != nil {
			debugInfo.ConnectionStatus = "Error: " + filterDataError.Error()
		} else if databaseUsedForDebug != "" {
			debugInfo.ConnectionStatus = "Success (" + databaseUsedForDebug + ")"
		} else {
			debugInfo.ConnectionStatus = "No filter data"
		}
	}

	resp := DataTablesResponse{
		Status:     true,
		Message:    "Data retrieved successfully",
		Data:       users,
		TotalRows:  totalRows,
		Page:       page,
		PerPage:    perPage,
		TotalPages: totalPages,
		Debug:      debugInfo,
	}

	w.Header().Set("Content-Type", "application/json")
	if queryProgramID != "" {
		w.Header().Set("Cache-Control", "no-cache, no-store, must-revalidate")
		w.Header().Set("Pragma", "no-cache")
	}
	json.NewEncoder(w).Encode(resp)
}

// checkAPIKey checks if the API key is valid
func checkAPIKey(r *http.Request, validKey string) bool {
	apiKey := r.Header.Get("X-API-KEY")
	return apiKey == validKey
}

// CORS middleware
func corsMiddleware(next http.HandlerFunc) http.HandlerFunc {
	return func(w http.ResponseWriter, r *http.Request) {
		w.Header().Set("Access-Control-Allow-Origin", "*")
		w.Header().Set("Access-Control-Allow-Methods", "GET, POST, OPTIONS")
		w.Header().Set("Access-Control-Allow-Headers", "Content-Type, X-API-KEY")

		if r.Method == "OPTIONS" {
			w.WriteHeader(http.StatusOK)
			return
		}

		next(w, r)
	}
}

// API key middleware
func apiKeyMiddleware(validKey string, next http.HandlerFunc) http.HandlerFunc {
	return func(w http.ResponseWriter, r *http.Request) {
		if !checkAPIKey(r, validKey) {
			log.Printf("❌ [API Key] Invalid API key")
			http.Error(w, "Invalid API key", http.StatusUnauthorized)
			return
		}

		next(w, r)
	}
}

func main() {
	// API Key
	apiKey := "875h4wbfyusgbyufg78ws4y52y59245huifhgiufg"

	// Setup routes
	http.HandleFunc("/getSasaran", corsMiddleware(apiKeyMiddleware(apiKey, handleUsers)))

	// Start server
	port := ":8080"
	log.Printf("🚀 Server starting on port %s", port)
	log.Fatal(http.ListenAndServe(port, nil))
}
