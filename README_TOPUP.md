# Fitur Topup Siswa dengan Approval Bank

## Deskripsi
Fitur ini memungkinkan siswa untuk melakukan permintaan topup saldo yang harus disetujui oleh bank sebelum saldo ditambahkan ke wallet siswa.

## Fitur yang Tersedia

### Untuk Siswa:
1. **Dashboard Siswa** - Menampilkan saldo dan tombol topup
2. **Buat Permintaan Topup** - Form untuk mengajukan permintaan topup
3. **Riwayat Topup** - Melihat semua permintaan topup yang telah dibuat
4. **Status Tracking** - Melihat status permintaan (pending/approved/rejected)

### Untuk Bank:
1. **Pending Requests** - Melihat dan memproses permintaan topup yang pending
2. **Approve/Reject** - Menyetujui atau menolak permintaan topup
3. **History** - Melihat riwayat semua permintaan topup
4. **Statistics** - Statistik permintaan topup

## Struktur Database

### Tabel: `topup_requests`
- `id` - Primary key
- `user_id` - Foreign key ke users (siswa yang mengajukan)
- `amount` - Jumlah topup yang diminta
- `status` - Status permintaan (pending/approved/rejected)
- `notes` - Catatan dari siswa atau bank
- `approved_by` - Foreign key ke users (bank yang menyetujui/menolak)
- `approved_at` - Waktu approval/rejection
- `created_at` - Waktu permintaan dibuat
- `updated_at` - Waktu terakhir diupdate



## Routes

### Routes untuk Siswa:
- `GET /topup` - Halaman riwayat topup
- `GET /topup/create` - Form buat permintaan topup
- `POST /topup` - Submit permintaan topup

### Routes untuk Bank:
- `GET /bank/topup/pending` - Halaman permintaan pending
- `POST /bank/topup/{id}/approve` - Setujui permintaan
- `POST /bank/topup/{id}/reject` - Tolak permintaan
- `GET /bank/topup/history` - Riwayat semua permintaan

## Alur Kerja

1. **Siswa membuat permintaan topup**
   - Siswa login ke dashboard
   - Klik tombol "Topup" di dashboard
   - Isi form dengan jumlah dan catatan
   - Submit permintaan

2. **Bank memproses permintaan**
   - Bank login dan akses menu "Bank"
   - Pilih "Permintaan Topup Pending"
   - Lihat daftar permintaan yang pending
   - Klik "Setujui" atau "Tolak"

3. **Sistem memproses approval**
   - Jika disetujui: saldo otomatis ditambahkan ke wallet siswa
   - Jika ditolak: permintaan ditandai sebagai rejected dengan alasan

## Validasi

### Validasi Input Siswa:
- Jumlah minimal: Rp 10.000
- Jumlah maksimal: Rp 10.000.000
- Catatan maksimal: 500 karakter

### Validasi Bank:
- Hanya bisa memproses permintaan dengan status 'pending'
- Wajib memberikan alasan jika menolak permintaan

## Keamanan

1. **Authentication** - Semua route memerlukan login
2. **Authorization** - Hanya siswa yang bisa membuat permintaan, hanya bank yang bisa approve/reject
3. **Database Transaction** - Menggunakan transaction untuk memastikan konsistensi data
4. **Input Validation** - Validasi input untuk mencegah data tidak valid

## Cara Menjalankan

1. **Jalankan Migration:**
   ```bash
   php artisan migrate
   ```

2. **Jalankan Seeder (opsional untuk testing):**
   ```bash
   php artisan db:seed --class=TopupRequestSeeder
   ```

3. **Akses Fitur:**
   - Login sebagai siswa untuk membuat permintaan topup
   - Login sebagai bank untuk memproses permintaan

## Testing

Untuk testing fitur ini:

1. **Buat akun siswa** (jika belum ada)
2. **Login sebagai siswa** dan buat permintaan topup
3. **Login sebagai bank** dan proses permintaan
4. **Cek saldo siswa** setelah approval

## Catatan Penting

- Saldo hanya ditambahkan setelah bank menyetujui permintaan
- Semua aktivitas topup tercatat dengan lengkap untuk audit trail
- Sistem mendukung multiple bank users untuk redundancy
- Interface responsif dan user-friendly untuk mobile dan desktop 