# Dokumentasi Sistem Auto-Filter Data Berdasarkan SKPD dan Role

## Overview
Sistem ini memungkinkan aplikasi untuk secara otomatis memfilter data berdasarkan SKPD (Satuan Kerja Perangkat Daerah) dan role user. Setiap user hanya akan melihat data sesuai dengan SKPD mereka, kecuali admin yang bisa mengakses semua data dengan filter opsional.

## Fitur Utama

1. **Auto-Filter berdasarkan SKPD**: Data otomatis terfilter sesuai SKPD user
2. **Admin Override**: Admin bisa akses semua data atau filter manual
3. **Auto-Set SKPD ID**: Saat insert data, skpd_id otomatis terisi
4. **Role-based Access**: Filter berdasarkan role user (admin, bappeda, user biasa)

## Cara Penggunaan

### 1. Menggunakan Helper Functions

#### a. Di Model (CI_Model biasa)

```php
<?php
class Dpa_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper('data_filter');
    }

    public function get_all()
    {
        // Apply filter otomatis
        apply_skpd_filter($this->db, 'dpa_pd', 'skpd_id', true);
        return $this->db->get('dpa_pd')->result();
    }

    public function create($data)
    {
        // Auto-set skpd_id
        $data = auto_set_skpd_id($data, 'skpd_id', true);
        return $this->db->insert('dpa_pd', $data);
    }
}
```

#### b. Di Controller

```php
<?php
class Dpa extends MY_Controller
{
    public function index()
    {
        $this->load->helper('data_filter');
        
        // Cek role
        if (is_admin_role()) {
            // Admin bisa akses semua
        }
        
        // Get SKPD ID user
        $skpd_id = get_user_skpd_id();
        $role = get_user_role();
        
        // Load data dengan filter
        $this->load->model('perencanaan/Dpa_model', 'dpa_model');
        $data['dpa_list'] = $this->dpa_model->get_all();
    }
}
```

### 2. Menggunakan MY_Model (Auto-Filter Built-in)

Jika model extend dari `MY_Model`, bisa enable auto-filter:

```php
<?php
class Rkpd_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'rkpd';
        $this->primary_key = 'id';
        
        // Enable auto SKPD filter
        $this->enable_skpd_filter('skpd_id', true);
    }
    
    // Method get_all() dan get() akan otomatis terfilter
    // Method insert() akan auto-set skpd_id
}
```

### 3. Helper Functions Available

#### `get_user_skpd_id()`
Mendapatkan SKPD ID dari user yang sedang login.

```php
$skpd_id = get_user_skpd_id();
```

#### `get_user_role()`
Mendapatkan role dari user yang sedang login.

```php
$role = get_user_role(); // 'admin', 'user', 'bappeda', dll
```

#### `is_admin_role()`
Cek apakah user adalah admin.

```php
if (is_admin_role()) {
    // Admin logic
}
```

#### `apply_skpd_filter($db, $table_name, $skpd_field, $allow_admin_override)`
Apply filter SKPD pada query builder.

```php
apply_skpd_filter($this->db, 'dpa_pd', 'skpd_id', true);
```

#### `auto_set_skpd_id($data, $skpd_field, $allow_admin_override)`
Auto-set skpd_id pada data sebelum insert/update.

```php
$data = auto_set_skpd_id($data, 'skpd_id', true);
```

#### `get_skpd_filter_where($table_name, $skpd_field, $allow_admin_override)`
Mendapatkan kondisi WHERE untuk filter SKPD.

```php
$where = get_skpd_filter_where('dpa_pd', 'skpd_id', true);
if ($where) {
    $this->db->where($where);
}
```

## Konfigurasi

### 1. Pastikan User Table Memiliki Field `skpd_id`

```sql
ALTER TABLE users ADD COLUMN skpd_id INT NULL;
ALTER TABLE users ADD FOREIGN KEY (skpd_id) REFERENCES skpd(id);
```

### 2. Set SKPD ID di Session Saat Login

Sudah otomatis dilakukan di `MY_Controller` dan `Auth` controller.

### 3. Role yang Dianggap Admin

Default admin roles: `['admin', 'administrator', 'super_admin', 'bappeda']`

Bisa diubah di helper function `is_admin_role()`.

## Contoh Implementasi

### Model dengan Auto-Filter

```php
<?php
class Program_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'program';
        $this->primary_key = 'id';
        
        // Enable auto filter
        $this->enable_skpd_filter('skpd_id', true);
    }
    
    // get_all() dan get() sudah otomatis terfilter
    // insert() sudah otomatis set skpd_id
}
```

### Controller dengan Filter Manual

```php
<?php
class Program extends MY_Controller
{
    public function index()
    {
        $this->load->helper('data_filter');
        $this->load->model('perencanaan/Program_model', 'program_model');
        
        // Admin bisa filter manual via GET parameter
        if (is_admin_role() && $this->input->get('skpd_id')) {
            $this->program_model->where('skpd_id', $this->input->get('skpd_id'));
        }
        
        $data['programs'] = $this->program_model->get_all();
        // ...
    }
}
```

## Admin Filter Manual

Admin bisa filter data manual dengan menambahkan parameter `skpd_id` di URL:

```
/perencanaan/dpa?skpd_id=5
```

## Catatan Penting

1. **Field SKPD**: Pastikan semua tabel yang perlu di-filter memiliki field `skpd_id` (atau field lain sesuai konfigurasi)
2. **Session**: SKPD ID disimpan di session saat login
3. **Admin Override**: Admin bisa bypass filter dengan mengatur `allow_admin_override = true`
4. **Performance**: Filter diterapkan di level query, jadi performa tetap optimal

## Troubleshooting

### Data tidak terfilter
- Pastikan helper `data_filter` sudah di-load
- Pastikan `skpd_id` sudah di-set di session
- Cek apakah `auto_skpd_filter` sudah di-enable

### Admin tidak bisa akses semua data
- Pastikan role user adalah 'admin', 'administrator', 'super_admin', atau 'bappeda'
- Cek `allow_admin_override` parameter

### skpd_id tidak auto-set saat insert
- Pastikan menggunakan `auto_set_skpd_id()` atau enable auto-filter di MY_Model
- Pastikan user sudah login dan memiliki skpd_id
