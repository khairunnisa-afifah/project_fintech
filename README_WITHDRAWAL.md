# Fitur Withdrawal Siswa dan Kantin dengan Approval Bank

## Deskripsi
Fitur ini memungkinkan siswa dan kantin untuk melakukan permintaan withdrawal saldo yang harus disetujui oleh bank sebelum saldo dikurangi dari wallet.

## Fitur yang Tersedia

### Untuk Siswa dan Kantin:
1. **Dashboard** - Menampilkan saldo dan tombol withdrawal
2. **Buat Permintaan Withdrawal** - Form untuk mengajukan permintaan withdrawal
3. **Riwayat Withdrawal** - Melihat semua permintaan withdrawal yang telah dibuat
4. **Status Tracking** - Melihat status permintaan (pending/approved/rejected)
5. **Validasi Saldo** - Sistem memastikan saldo mencukupi sebelum withdrawal

### Untuk Bank:
1. **Pending Requests** - Melihat dan memproses permintaan withdrawal yang pending
2. **Approve/Reject** - Menyetujui atau menolak permintaan withdrawal
3. **History** - Melihat riwayat semua permintaan withdrawal
4. **Statistics** - Statistik permintaan withdrawal
5. **Saldo Check** - Melihat saldo pengguna sebelum approval

## Struktur Database

### Tabel: `withdrawal_requests`
- `id` - Primary key
- `user_id` - Foreign key ke users (siswa/kantin yang mengajukan)
- `amount` - Jumlah withdrawal yang diminta
- `status` - Status permintaan (pending/approved/rejected)
- `notes` - Catatan dari pengguna atau bank
- `approved_by` - Foreign key ke users (bank yang menyetujui/menolak)
- `approved_at` - Waktu approval/rejection
- `created_at` - Waktu permintaan dibuat
- `updated_at` - Waktu terakhir diupdate

## Routes

### Routes untuk Siswa dan Kantin:
- `GET /withdrawal` - Halaman riwayat withdrawal
- `GET /withdrawal/create` - Form buat permintaan withdrawal
- `POST /withdrawal` - Submit permintaan withdrawal

### Routes untuk Bank:
- `GET /bank/withdrawal/pending` - Halaman permintaan pending
- `POST /bank/withdrawal/{id}/approve` - Setujui permintaan
- `POST /bank/withdrawal/{id}/reject` - Tolak permintaan
- `GET /bank/withdrawal/history` - Riwayat semua permintaan

## Alur Kerja

1. **Siswa/Kantin membuat permintaan withdrawal**
   - Login ke dashboard
   - Klik tombol "Withdrawal"
   - Isi form dengan jumlah dan catatan
   - Sistem validasi saldo wallet
   - Submit permintaan

2. **Bank memproses permintaan**
   - Bank login dan akses menu "Bank"
   - Pilih "Permintaan Withdrawal Pending"
   - Lihat daftar permintaan yang pending
   - Cek saldo pengguna
   - Klik "Setujui" atau "Tolak"

3. **Sistem memproses approval**
   - Jika disetujui: saldo otomatis dikurangi dari wallet
   - Jika ditolak: permintaan ditandai sebagai rejected dengan alasan

## Validasi

### Validasi Input Siswa/Kantin:
- Jumlah minimal: Rp 10.000
- Jumlah maksimal: Rp 10.000.000
- Catatan maksimal: 500 karakter
- **Saldo wallet harus mencukupi**

### Validasi Bank:
- Hanya bisa memproses permintaan dengan status 'pending'
- Wajib memberikan alasan jika menolak permintaan
- Sistem akan mengecek saldo sebelum approval

## Keamanan

1. **Authentication** - Semua route memerlukan login
2. **Authorization** - Hanya siswa/kantin yang bisa membuat permintaan, hanya bank yang bisa approve/reject
3. **Database Transaction** - Menggunakan transaction untuk memastikan konsistensi data
4. **Input Validation** - Validasi input untuk mencegah data tidak valid
5. **Saldo Validation** - Double check saldo sebelum withdrawal

## Cara Menjalankan

1. **Jalankan Migration:**
   ```bash
   php artisan migrate
   ```

2. **Jalankan Seeder (opsional untuk testing):**
   ```bash
   php artisan db:seed --class=WithdrawalRequestSeeder
   ```

3. **Akses Fitur:**
   - Login sebagai siswa/kantin untuk membuat permintaan withdrawal
   - Login sebagai bank untuk memproses permintaan

## Testing

Untuk testing fitur ini:

1. **Buat akun siswa/kantin** (jika belum ada)
2. **Login sebagai siswa/kantin** dan buat permintaan withdrawal
3. **Login sebagai bank** dan proses permintaan
4. **Cek saldo siswa/kantin** setelah approval

## Perbedaan dengan Topup

| Aspek | Topup | Withdrawal |
|-------|-------|------------|
| **Arah** | Menambah saldo | Mengurangi saldo |
| **Validasi** | Tidak perlu cek saldo | Harus cek saldo mencukupi |
| **Pengguna** | Siswa saja | Siswa dan Kantin |
| **Proses** | Saldo ditambah setelah approval | Saldo dikurangi setelah approval |

## Catatan Penting

- Saldo hanya dikurangi setelah bank menyetujui permintaan
- Sistem akan menolak withdrawal jika saldo tidak mencukupi
- Semua aktivitas withdrawal tercatat dengan lengkap untuk audit trail
- Sistem mendukung multiple bank users untuk redundancy
- Interface responsif dan user-friendly untuk mobile dan desktop 