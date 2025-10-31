@extends('layouts.app')
@section('title', 'Riwayat Withdrawal')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Riwayat Permintaan Withdrawal</h2>
                <a href="{{ route('withdrawal.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Buat Permintaan Withdrawal
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($withdrawalRequests->count() > 0)
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Jumlah</th>
                                        <th>Status</th>
                                        <th>Catatan</th>
                                        <th>Disetujui Oleh</th>
                                        <th>Tanggal Disetujui</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($withdrawalRequests as $request)
                                        <tr>
                                            <td>{{ $request->created_at->format('d/m/Y H:i') }}</td>
                                            <td>Rp {{ number_format($request->amount, 0, ',', '.') }}</td>
                                            <td>
                                                @if($request->status == 'pending')
                                                    <span class="badge bg-warning">Menunggu</span>
                                                @elseif($request->status == 'approved')
                                                    <span class="badge bg-success">Disetujui</span>
                                                @else
                                                    <span class="badge bg-danger">Ditolak</span>
                                                @endif
                                            </td>
                                            <td>{{ $request->notes ?? '-' }}</td>
                                            <td>{{ $request->approver->name ?? '-' }}</td>
                                            <td>{{ $request->approved_at ? $request->approved_at->format('d/m/Y H:i') : '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-money-bill-wave fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada permintaan withdrawal</h5>
                    <p class="text-muted">Mulai dengan membuat permintaan withdrawal pertama Anda</p>
                    <a href="{{ route('withdrawal.create') }}" class="btn btn-primary">Buat Permintaan Withdrawal</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection 