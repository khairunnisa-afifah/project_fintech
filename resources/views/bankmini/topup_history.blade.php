@extends('layouts.app')
@section('title', 'Riwayat Topup - Bank Mini')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Riwayat Semua Permintaan Topup</h2>
                <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Filter Laporan</h5>
            <form action="{{ route('laporan.index') }}" method="GET">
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
                <div>
                    <a href="{{ route('bankmini.dashboard') }}" class="btn btn-outline-secondary me-2">
                        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                    </a>
                    <a href="{{ route('bankmini.topup.pending') }}" class="btn btn-outline-warning">
                        <i class="fas fa-clock"></i> Topup Pending
                    </a>
                </div>
            </div>

            @if($allRequests->count() > 0)
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama Siswa</th>
                                        <th>Email</th>
                                        <th>Jumlah</th>
                                        <th>Status</th>
                                        <th>Tanggal Permintaan</th>
                                        <th>Tanggal Diproses</th>
                                        <th>Diproses Oleh</th>
                                        <th>Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($allRequests as $request)
                                        <tr>
                                            <td>#{{ $request->id }}</td>
                                            <td>{{ $request->user->name }}</td>
                                            <td>{{ $request->user->email }}</td>
                                            <td><strong>Rp {{ number_format($request->amount, 0, ',', '.') }}</strong></td>
                                            <td>
                                                @if($request->status === 'pending')
                                                    <span class="badge bg-warning">Pending</span>
                                                @elseif($request->status === 'approved')
                                                    <span class="badge bg-success">Disetujui</span>
                                                @elseif($request->status === 'rejected')
                                                    <span class="badge bg-danger">Ditolak</span>
                                                @endif
                                            </td>
                                            <td>{{ $request->created_at->format('d/m/Y H:i') }}</td>
                                            <td>
                                                @if($request->approved_at)
                                                    {{ $request->approved_at->format('d/m/Y H:i') }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                @if($request->approver)
                                                    {{ $request->approver->name }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>{{ $request->notes ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada permintaan topup</h5>
                    <p class="text-muted">Sistem siap menerima permintaan topup dari siswa</p>
                    <a href="{{ route('bankmini.topup.pending') }}" class="btn btn-primary">Lihat Topup Pending</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
