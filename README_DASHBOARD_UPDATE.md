# Update Dashboard Kantin, Bank Mini, dan Siswa - Konsistensi Tombol

## Deskripsi
Update dashboard kantin, bank mini, dan siswa untuk membuat semua tombol konsisten dengan model tombol withdrawal menggunakan format `btn-outline-*` dan menambahkan CSS custom untuk hover effect.

## Perubahan yang Dibuat

### **Dashboard Kantin (`resources/views/toko/dashboard.blade.php`)**

#### **Sebelum:**
```html
<div class="col-md-3">
  <div class="card shadow-sm h-100">
    <div class="card-body text-center">
      <h5 class="card-title">Kelola Produk</h5>
      <a href="{{ route('toko.products.index') }}" class="btn btn-primary">Produk</a>
    </div>        
  </div>
</div>
<div class="col-md-3">
  <div class="card shadow-sm h-100">
    <div class="card-body text-center">
      <h5 class="card-title">Riwayat Penjualan</h5>
      <a href="{{ route('toko.sales_history') }}" class="btn btn-info">Transaksi</a>
    </div>
  </div>
</div>
```

#### **Sesudah:**
```html
<div class="col-md-3">
  <div class="card shadow-sm h-100">
    <div class="card-body text-center">
      <h5 class="card-title">Kelola Produk</h5>
      <a href="{{ route('toko.products.index') }}" class="btn btn-outline-primary">Kelola Produk</a>
    </div>        
  </div>
</div>
<div class="col-md-3">
  <div class="card shadow-sm h-100">
    <div class="card-body text-center">
      <h5 class="card-title">Riwayat Produk</h5>
      <a href="{{ route('toko.sales_history') }}" class="btn btn-outline-info">Riwayat Produk</a>
    </div>
  </div>
</div>
```

### **Dashboard Bank Mini (`resources/views/bankmini/dashboard.blade.php`)**

#### **Sebelum:**
```html
<div class="col-md-6">
  <div class="card shadow-sm h-100">
    <div class="card-body text-center">
      <h5 class="card-title">Riwayat Transaksi</h5>
      <a href="{{ route('bankmini.transactions.history') }}" class="btn btn-info">Riwayat</a>
    </div>
  </div>
</div>

<!-- Tombol di tabel -->
<button class="btn btn-success btn-sm">Topup</button>
<button class="btn btn-danger btn-sm">Withdrawal</button>

<!-- Tombol di modal -->
<button class="btn btn-secondary">Batal</button>
<button class="btn btn-primary">Kirim</button>
```

#### **Sesudah:**
```html
<style>
.btn-outline-info:hover {
    color: white !important;
    background-color: #17a2b8 !important;
    border-color: #17a2b8 !important;
}
</style>

<div class="col-md-6">
  <div class="card shadow-sm h-100">
    <div class="card-body text-center">
      <h5 class="card-title">Riwayat Transaksi</h5>
      <a href="{{ route('bankmini.transactions.history') }}" class="btn btn-outline-info">Riwayat Transaksi</a>
    </div>
  </div>
</div>

<!-- Tombol di tabel -->
<button class="btn btn-outline-success btn-sm">Topup</button>
<button class="btn btn-outline-danger btn-sm">Withdrawal</button>

<!-- Tombol di modal -->
<button class="btn btn-outline-secondary">Batal</button>
<button class="btn btn-outline-primary">Kirim</button>
```

### **Dashboard Siswa (`resources/views/siswa/dashboard.blade.php`)**

#### **Sebelum:**
```html
<div class="col-md-3">
  <div class="card shadow-sm h-100">
    <div class="card-body text-center">
      <h5 class="card-title">Riwayat Transaksi</h5>
      <a href="/reports" class="btn btn-outline-info">Riwayat</a>
    </div>
  </div>
</div>
```

#### **Sesudah:**
```html
<style>
.btn-outline-info:hover {
    color: white !important;
    background-color: #17a2b8 !important;
    border-color: #17a2b8 !important;
}
</style>

<div class="col-md-3">
  <div class="card shadow-sm h-100">
    <div class="card-body text-center">
      <h5 class="card-title">Riwayat Transaksi</h5>
      <a href="/reports" class="btn btn-outline-info">Riwayat</a>
    </div>
  </div>
</div>
```

## Perubahan Detail

### **Dashboard Kantin:**
1. **Tombol "Kelola Produk":**
   - **Sebelum:** `btn btn-primary` dengan teks "Produk"
   - **Sesudah:** `btn btn-outline-primary` dengan teks "Kelola Produk"

2. **Tombol "Riwayat Produk":**
   - **Sebelum:** `btn btn-info` dengan teks "Transaksi"
   - **Sesudah:** `btn btn-outline-info` dengan teks "Riwayat Produk"

3. **Judul Card:**
   - **Sebelum:** "Riwayat Penjualan"
   - **Sesudah:** "Riwayat Produk"

### **Dashboard Bank Mini:**
1. **Tombol "Riwayat Transaksi":**
   - **Sebelum:** `btn btn-info` dengan teks "Riwayat"
   - **Sesudah:** `btn btn-outline-info` dengan teks "Riwayat Transaksi"
   - **CSS Custom:** Hover effect dengan teks putih

2. **Tombol di Tabel:**
   - **Topup:** `btn btn-success btn-sm` → `btn btn-outline-success btn-sm`
   - **Withdrawal:** `btn btn-danger btn-sm` → `btn btn-outline-danger btn-sm`

3. **Tombol di Modal:**
   - **Batal:** `btn btn-secondary` → `btn btn-outline-secondary`
   - **Kirim:** `btn btn-primary` → `btn btn-outline-primary`

### **Dashboard Siswa:**
1. **Tombol "Riwayat Transaksi":**
   - **Sebelum:** `btn btn-outline-info` dengan teks "Riwayat"
   - **Sesudah:** `btn btn-outline-info` dengan teks "Riwayat" (tidak berubah)
   - **CSS Custom:** Hover effect dengan teks putih ditambahkan

## CSS Custom untuk Hover Effect

```css
.btn-outline-info:hover {
    color: white !important;
    background-color: #17a2b8 !important;
    border-color: #17a2b8 !important;
}
```

**Efek yang Dihasilkan:**
- Saat cursor mengarah ke tombol "Riwayat Transaksi"
- Teks berubah menjadi putih
- Background berubah menjadi biru info
- Border berubah menjadi biru info
- Konsisten dengan efek hover tombol withdrawal

## Konsistensi dengan Tombol Lain

### **Dashboard Kantin:**
| Tombol | Class | Warna | Hover Effect |
|--------|-------|-------|--------------|
| **Kelola Produk** | `btn-outline-primary` | Biru | Default Bootstrap |
| **Riwayat Produk** | `btn-outline-info` | Biru Muda | Default Bootstrap |
| **Withdrawal** | `btn-outline-danger` | Merah | Default Bootstrap |

### **Dashboard Bank Mini:**
| Tombol | Class | Warna | Hover Effect |
|--------|-------|-------|--------------|
| **Riwayat Transaksi** | `btn-outline-info` | Biru Muda | **Custom: Teks Putih** |
| **Topup** | `btn-outline-success` | Hijau | Default Bootstrap |
| **Withdrawal** | `btn-outline-danger` | Merah | Default Bootstrap |
| **Batal** | `btn-outline-secondary` | Abu-abu | Default Bootstrap |
| **Kirim** | `btn-outline-primary` | Biru | Default Bootstrap |

### **Dashboard Siswa:**
| Tombol | Class | Warna | Hover Effect |
|--------|-------|-------|--------------|
| **Transaksi** | `btn-outline-primary` | Biru | Default Bootstrap |
| **Topup** | `btn-outline-warning` | Kuning | Default Bootstrap |
| **Withdrawal** | `btn-outline-danger` | Merah | Default Bootstrap |
| **Riwayat Transaksi** | `btn-outline-info` | Biru Muda | **Custom: Teks Putih** |

## Keuntungan Perubahan

1. **Konsistensi Visual:** Semua tombol menggunakan format `btn-outline-*`
2. **Kemudahan Penggunaan:** Teks tombol lebih deskriptif
3. **User Experience:** Interface yang lebih rapi dan profesional
4. **Maintainability:** Lebih mudah untuk maintenance ke depannya
5. **Branding:** Konsistensi visual di seluruh aplikasi
6. **Hover Effect:** Tombol "Riwayat Transaksi" memiliki efek hover khusus

## Dashboard Sekarang

### **Dashboard Kantin:**
1. **Saldo Anda** - Menampilkan saldo wallet
2. **Kelola Produk** - Link ke halaman manajemen produk
3. **Riwayat Produk** - Link ke halaman riwayat penjualan
4. **Withdrawal** - Link ke halaman permintaan withdrawal

### **Dashboard Bank Mini:**
1. **Riwayat Transaksi** - Link ke halaman riwayat transaksi (dengan hover effect khusus)
2. **Tabel Siswa dan Toko** - Daftar pengguna dengan tombol aksi
3. **Modal Transaksi** - Form untuk topup dan withdrawal

### **Dashboard Siswa:**
1. **Transaksi** - Link ke halaman transaksi
2. **Saldo Anda** - Menampilkan saldo wallet
3. **Topup Saldo** - Link ke halaman permintaan topup
4. **Withdrawal** - Link ke halaman permintaan withdrawal
5. **Riwayat Transaksi** - Link ke halaman riwayat transaksi (dengan hover effect khusus)

## Catatan

- Semua tombol menggunakan format `btn-outline-*` untuk konsistensi
- Teks tombol dibuat lebih deskriptif dan jelas
- Layout tetap responsif dan user-friendly
- Tidak ada perubahan pada fungsionalitas, hanya tampilan visual
- Konsistensi visual di seluruh aplikasi
- Tombol "Riwayat Transaksi" memiliki hover effect khusus dengan teks putih di semua dashboard 