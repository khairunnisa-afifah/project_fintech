@extends('layouts.app')
@section('title', 'Dashboard Bank')
@section('content')
<div class="container">
    <div class="text-center mb-4">
        <h2>Dashboard Bank</h2>
    </div>

    <!-- Topup Pending Section -->
    @if($pendingTopups->count() > 0)
    <div class="row g-4 justify-content-center mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm border-warning">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="fas fa-clock"></i>
                        Permintaan Topup Pending ({{ $pendingTopups->count() }})
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Nama Siswa</th>
                                    <th>Jumlah</th>
                                    <th>Tanggal</th>
                                    <th>Catatan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingTopups->take(3) as $topup)
                                <tr>
                                    <td>{{ $topup->user->name }}</td>
                                    <td><strong>Rp {{ number_format($topup->amount, 0, ',', '.') }}</strong></td>
                                    <td>{{ $topup->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $topup->notes ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('bank.topup.pending') }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-eye"></i> Lihat Semua
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($pendingTopups->count() > 3)
                    <div class="text-center mt-2">
                        <a href="{{ route('bank.topup.pending') }}" class="btn btn-outline-warning">
                            <i class="fas fa-list"></i> Lihat Semua ({{ $pendingTopups->count() }})
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Withdrawal Pending Section -->
    @if($pendingWithdrawals->count() > 0)
    <div class="row g-4 justify-content-center mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm border-info">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-clock"></i>
                        Permintaan Withdrawal Pending ({{ $pendingWithdrawals->count() }})
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Role</th>
                                    <th>Jumlah</th>
                                    <th>Tanggal</th>
                                    <th>Catatan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingWithdrawals->take(3) as $withdrawal)
                                <tr>
                                    <td>{{ $withdrawal->user->name }}</td>
                                    <td>{{ ucfirst($withdrawal->user->role) }}</td>
                                    <td><strong>Rp {{ number_format($withdrawal->amount, 0, ',', '.') }}</strong></td>
                                    <td>{{ $withdrawal->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $withdrawal->notes ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('bank.withdrawal.pending') }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i> Lihat Semua
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($pendingWithdrawals->count() > 3)
                    <div class="text-center mt-2">
                        <a href="{{ route('bank.withdrawal.pending') }}" class="btn btn-outline-info">
                            <i class="fas fa-list"></i> Lihat Semua ({{ $pendingWithdrawals->count() }})
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Quick Actions -->
    <div class="row g-4 justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Kelola Topup</h5>
                    <a href="{{ route('bank.topup.pending') }}" class="btn btn-outline-warning me-2">Topup Pending</a>
                    <a href="{{ route('bank.topup.history') }}" class="btn btn-outline-secondary">Riwayat Topup</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Kelola Withdrawal</h5>
                    <a href="{{ route('bank.withdrawal.pending') }}" class="btn btn-outline-info me-2">Withdrawal Pending</a>
                    <a href="{{ route('bank.withdrawal.history') }}" class="btn btn-outline-secondary">Riwayat Withdrawal</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
