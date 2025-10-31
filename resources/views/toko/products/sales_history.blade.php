@extends('layouts.app')
@section('title', 'Riwayat Penjualan')
@section('content')
<div class="mb-4">
    <h2>Riwayat Penjualan</h2>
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
</div>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Pembeli</th>
            <th>Produk</th>
            <th>Jumlah</th>
            <th>Total Harga</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @forelse($transactions as $trx)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $trx->buyer->name ?? $trx->buyer->username }}</td>
            <td>{{ $trx->product->name }}</td>
            <td>{{ $trx->quantity }}</td>
            <td>Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
            <td>{{ $trx->created_at->format('d-m-Y H:i') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Belum ada penjualan.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
