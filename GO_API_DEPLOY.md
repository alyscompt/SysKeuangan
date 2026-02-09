# Deploy API Go (getSasaran) dengan Air + systemd

## Masalah: Filter tidak jalan saat pakai `systemctl restart air`

Jika **`go run main.go`** jalan normal (filter berfungsi) tapi setelah **`sudo systemctl restart air`** filter tidak jalan, penyebab umum:

1. **WorkingDirectory salah** – Service Air jalan dari folder yang tidak berisi `main.go` / `.air.toml`, sehingga binary yang di-build/jalankan bukan dari kode terbaru atau path salah.
2. **Binary lama** – Air memakai binary hasil build sebelumnya (cache) yang belum berisi logika filter terbaru.

## Solusi

### 1. Pastikan WorkingDirectory di systemd benar

File service systemd **harus** set `WorkingDirectory` ke **root proyek** (folder yang berisi `main.go` dan `.air.toml`).

Contoh salah (filter tidak jalan):

```ini
[Service]
ExecStart=/usr/local/bin/air
# WorkingDirectory tidak diset → proses jalan dari / atau home
```

Contoh benar:

```ini
[Service]
WorkingDirectory=/var/www/ugdk
ExecStart=/usr/local/bin/air
```

Ganti `/var/www/ugdk` dengan path sebenarnya di server (mis. `/home/ubuntu/ugdk`).

Gunakan contoh lengkap di **`air.service.example`**:

```bash
# Edit path di air.service.example (WorkingDirectory=...)
sudo cp air.service.example /etc/systemd/system/air.service
sudo systemctl daemon-reload
sudo systemctl restart air
```

### 2. Pakai .air.toml di repo

Di repo sudah ada **`.air.toml`** yang:

- Build dari direktori saat ini: `go build -o ./tmp/main .`
- Hanya memantau file `.go` (tidak rebuild saat ubah PHP/asset).
- Menulis binary ke `./tmp/main`.

Pastikan Anda menjalankan `air` **dari root proyek** (sama dengan WorkingDirectory di systemd).

### 3. Paksa rebuild setelah update kode

Setelah `git pull` atau ubah kode Go:

```bash
cd /path/to/ugdk
touch main.go
sudo systemctl restart air
```

Atau hapus binary lama lalu restart:

```bash
rm -f ./tmp/main
sudo systemctl restart air
```

### 4. Cek service dan log

```bash
# Status
sudo systemctl status air

# Log (untuk debug filter / query)
journalctl -u air -f
```

Pastikan di log terlihat proses build dari folder yang benar dan tidak ada error saat start.

## Ringkasan

| Penyebab              | Tindakan |
|-----------------------|----------|
| WorkingDirectory salah | Set `WorkingDirectory=/path/ke/ugdk` di unit systemd |
| Binary lama           | `touch main.go` lalu `systemctl restart air`, atau hapus `./tmp/main` |
| Tidak pakai .air.toml | Pakai `.air.toml` dari repo dan jalankan `air` dari root proyek |

Setelah WorkingDirectory benar dan binary selalu di-build dari kode terbaru, perilaku filter saat jalan lewat `systemctl restart air` akan sama dengan saat Anda jalankan **`go run main.go`** manual.
