<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'EatWell+')</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

  <style>


    :root {
      --primary-color: #0d6efd;
      --secondary-color: #6c757d;
      --accent-color: #20c997;
      --background-color: #e6f4f1;
      --card-color: #ffffff;
      --text-color: #2c3e50;
      --text-light: #7f8c8d;
      --border-color: #cfe3df;
      --success-color: #198754;
      --warning-color: #ffc107;
      --danger-color: #dc3545;
    }

    body {
      background: var(--background-color);
      color: var(--text-color);
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    body::before {
      content: none;
    }

    .navbar {
      background: white !important;
      border-bottom: 1px solid var(--border-color);
      box-shadow: 0 1px 6px rgba(0, 0, 0, 0.05);
    }

    .navbar-brand {
      font-weight: 600;
      font-size: 1.5rem;
      color: var(--primary-color) !important;
    }

    .navbar-brand i {
      margin-right: 8px;
      color: var(--accent-color);
    }

    .nav-link {
      color: var(--text-color) !important;
      font-weight: 500;
      transition: all 0.3s ease;
      border-radius: 6px;
      margin: 0 2px;
      padding: 8px 16px !important;
    }

    .nav-link:hover {
      background-color: var(--accent-color);
      color: white !important;
    }

    .btn-search {
      background-color: var(--accent-color);
      border: none;
      color: white;
      border-radius: 6px;
      padding: 8px 16px;
      transition: all 0.3s ease;
      font-weight: 500;
    }

    .btn-search:hover {
      background-color: #17a589;
    }

    .form-control {
      border: 1px solid var(--border-color);
      border-radius: 6px;
      background-color: white;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      border-color: var(--accent-color);
      box-shadow: 0 0 0 2px rgba(32, 201, 151, 0.2);
      background-color: white;
    }

    .containercontent {
      background: linear-gradient(135deg, #ffffff 0%, #f0fbf9 100%);
      margin-top: 6vh;
      margin-bottom: 40px;
      border-radius: 12px;
      padding: 40px;
      box-shadow: 0 8px 20px rgba(32, 201, 151, 0.1);
      flex: 1;
      animation: fadeIn 0.5s ease;
    }

    .btn {
      border-radius: 6px;
      font-weight: 500;
      transition: all 0.3s ease;
      padding: 10px 20px;
      border: none;
    }

    .btn-primary {
      background-color: var(--accent-color);
      color: white;
    }

    .btn-primary:hover {
      background-color: #17a589;
      box-shadow: 0 2px 8px rgba(32, 201, 151, 0.3);
    }

    .btn-secondary {
      background-color: var(--text-light);
      color: white;
    }

    .btn-secondary:hover {
      background-color: #6c757d;
    }

    .card {
      background: white;
      border: 1px solid var(--border-color);
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
      transition: transform 0.3s;
    }

    .card:hover {
      transform: scale(1.02);
    }

    .table {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
      border: 1px solid var(--border-color);
    }

    .table thead {
      background-color: var(--primary-color);
      color: white;
    }

    .table th, .table td {
      padding: 12px 16px;
      border-color: var(--border-color);
    }

    .table tbody tr:hover {
      background-color: #f8f9fa;
    }

    footer {
      background-color: white;
      color: var(--text-light);
      font-size: 0.9rem;
      padding: 20px 0;
      text-align: center;
      border-top: 1px solid var(--border-color);
      margin-top: auto;
    }

    .footer-content {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 4px;
    }

    .footer-content i {
      color: var(--accent-color);
    }

    .alert {
      border-radius: 6px;
      font-weight: 500;
      border: none;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .alert-success {
      background-color: var(--success-color);
      color: white;
    }

    .alert-danger {
      background-color: var(--danger-color);
      color: white;
    }

    .alert-warning {
      background-color: var(--warning-color);
      color: white;
    }

    .alert-info {
      background-color: var(--accent-color);
      color: white;
    }

    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-track {
      background: #f1f1f1;
    }

    ::-webkit-scrollbar-thumb {
      background-color: var(--accent-color);
      border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background-color: #17a589;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    @media print {

  /* Sembunyikan semua elemen yang tidak perlu dicetak */
  .navbar,
  footer,
  .card, /* Ini akan menyembunyikan card filter */
  .btn,  /* Ini akan menyembunyikan semua tombol (Unduh PDF & Cetak) */
  .sidebar /* Tambahkan selector lain jika ada (misal: sidebar) */
  {
    display: none !important;
  }

  /* Reset body untuk memaksimalkan area cetak */
  body {
    background: #ffffff !important; /* Hapus background agar hemat tinta */
    color: #000000 !important;      /* Pastikan teks berwarna hitam */
    font-size: 12pt;                /* Ukuran font yang ideal untuk cetak */
  }

  /* Atur container utama agar memenuhi halaman cetak */
  /* Saya menggunakan .containercontent sesuai dengan CSS Anda */
  .containercontent {
    width: 100% !important;
    margin: 0 !important;
    padding: 0 !important;
    box-shadow: none !important;      /* Hapus bayangan */
    background: none !important;      /* Hapus background gradient */
    border-radius: 0 !important;
    animation: none !important;       /* Hapus animasi */
  }

  /* Pastikan judul laporan tetap terlihat */
  h3 {
    text-align: center;
    margin-bottom: 20px !important;
  }

  /* Atur ulang style tabel agar ramah cetak */
  .table {
    box-shadow: none !important;
    border: 1px solid #000 !important; /* Beri border hitam solid */
  }

  .table th, .table td {
    border-color: #000 !important; /* Border cell juga hitam */
  }

  .table thead {
    /* Opsi 1: Hapus background berwarna (hemat tinta) */
    background-color: #ffffff !important;
    color: #000000 !important;

    /* Opsi 2: Jadikan Grayscale (jika ingin tetap ada shading) */
    /* background-color: #dddddd !important; */
    /* color: #000000 !important; */
  }

  /* Pastikan link (jika ada) tidak berwarna biru dan bergaris bawah */
  a {
    text-decoration: none;
    color: inherit;
  }
}

  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light mb-4">
  <div class="container">
    <a class="navbar-brand me-4" href="/">
      <i class="fas fa-leaf"></i>EatWell+
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="/">
            <i class="fas fa-home"></i>Beranda
          </a>
        </li>
        @if(auth()->check())
        <li class="nav-item">
          @php
          $dashboard = match(auth()->user()->role) {
            'administrator' => '/admin/dashboard',
            'toko' => '/toko/dashboard',
            'siswa' => '/siswa/dashboard',
            'bankmini' => '/bankmini/dashboard',
            'bank' => '/bank/dashboard',
            default => '/'
          };
          @endphp
          <a class="nav-link" href="{{ $dashboard }}">
            <i class="fas fa-tachometer-alt"></i>Dashboard
          </a>
        </li>
        @endif
      </ul>

      <form class="d-flex me-3" method="GET" action="/">
        <input class="form-control me-2" type="search" name="q" placeholder="🔍 Cari makanan sehat..." value="{{ request('q') }}">
        <button class="btn-search" type="submit">
          <i class="fas fa-search"></i>
        </button>
      </form>

      <ul class="navbar-nav">
        @if(auth()->check())
        <li class="nav-item">
          <form action="/logout" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="nav-link btn btn-link" style="color:inherit;text-decoration:none;">
              <i class="fas fa-sign-out-alt"></i>Keluar
            </button>
          </form>
        </li>
        @else
        <li class="nav-item">
          <a class="nav-link" href="/login">
            <i class="fas fa-sign-in-alt"></i>Masuk
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/register">
            <i class="fas fa-user-plus"></i>Daftar
          </a>
        </li>
        @endif
      </ul>
    </div>
  </div>
</nav>

<div class="container containercontent">
  @if(request()->path() !== '/')
  <button class="btn btn-secondary mb-3" onclick="history.back()">
    <i class="fas fa-arrow-left"></i> Kembali
  </button>
  @endif
  @yield('content')
</div>

<footer>
  <div class="container">
    <div class="footer-content">
      <i class="fas fa-heart"></i>
      <p class="mb-0">&copy; {{ date('Y') }} EatWell+ <br> Oleh Khairunnisa Afifah</p>
      <i class="fas fa-heart"></i>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
