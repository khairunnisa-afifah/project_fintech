@extends('layouts.app')
@section('title', 'Riwayat Transaksi')
@section('content')

<h3 class="mb-4">Riwayat Topup & Withdrawal</h3>
<div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Filter Laporan</h5>
            <form action="{{ route('reports.index') }}" method="GET">
                <div class="row">
                    <div class="col-md-5">
                        <label for="start_date">Dari Tanggal</label>
                        {{-- request('start_date') digunakan untuk tetap menampilkan tanggal yang sudah dipilih --}}
                        <input type="date" name="start_date" id="start_date" class="form-control" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-5">
                        <label for="end_date">Sampai Tanggal</label>
                        <input type="date" name="end_date" id="end_date" class="form-control" value="{{ request('end_date') }}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-info w-100">Filter</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

 <div class="mb-3">
        {{-- Tombol Unduh PDF yang akan kita buat dinamis --}}
        <a href="{{ route('laporan.download') }}?{{ request()->getQueryString() }}" class="btn btn-primary" id="btn-download-pdf">
            <i class="fas fa-download"></i> Unduh PDF
        </a>

        {{-- Tombol Cetak --}}
        <button onclick="window.print()" class="btn btn-secondary">
            <i class="fas fa-print"></i> Cetak
        </button>
    </div>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>Nama</th>
      <th>Jenis</th>
      <th>Nominal</th>
      <th>Status</th>
      <th>Waktu</th>
    </tr>
  </thead>
  <tbody>
    @foreach($reports as $report)
    <tr>
      <td>{{ $report->user->name }}</td>
      <td>{{ ucfirst($report->type) }}</td>
      <td>Rp {{ number_format($report->amount, 0, ',', '.') }}</td>
      <td>{{ ucfirst($report->status) }}</td>
      <td>{{ $report->created_at->format('d/m/Y H:i') }}</td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection
