@extends('layouts.app')
@section('title', 'Dashboard Siswa')

<style>
.btn-outline-info:hover {
    color: white !important;
    background-color: #17a2b8 !important;
    border-color: #17a2b8 !important;
}
</style>

@section('content')
<div class="text-center mb-4">
  <h2>Dashboard Siswa</h2>
</div>
<div class="row g-4 justify-content-center">
  <div class="col-md-3">
    <div class="card shadow-sm h-100">
      <div class="card-body text-center">
        <h5 class="card-title">Lakukan Transaksi</h5>
        <a href="/index.php" class="btn btn-outline-primary">Transaksi</a>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm h-100">
      <div class="card-body text-center">
      <h5 class="card-title">Saldo Anda</h5>
      <h3 class="text-success">Rp {{ number_format(auth()->user()->wallet->balance ?? 0, 0, ',', '.') }}</h3>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm h-100">
      <div class="card-body text-center">
        <h5 class="card-title">Topup Saldo</h5>
        <a href="{{ route('topup.create') }}" class="btn btn-outline-warning">Topup</a>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm h-100">
      <div class="card-body text-center">
        <h5 class="card-title">Withdrawal</h5>
        <a href="{{ route('withdrawal.create') }}" class="btn btn-outline-danger">Withdrawal</a>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm h-100">
      <div class="card-body text-center">
        <h5 class="card-title">Riwayat Transaksi</h5>
        <a href="/reports" class="btn btn-outline-info">Riwayat</a>
      </div>
    </div>
  </div>
</div>

<!-- Recent Topup Requests -->
<div class="row mt-4">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">Permintaan Topup Terbaru</h5>
      </div>
      <div class="card-body">
        @php
          $recentTopups = \App\Models\TopupRequest::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        @endphp
        
        @if($recentTopups->count() > 0)
          <div class="table-responsive">
            <table class="table table-sm">
              <thead>
                <tr>
                  <th>Tanggal</th>
                  <th>Jumlah</th>
                  <th>Status</th>
                  <th>Catatan</th>
                </tr>
              </thead>
              <tbody>
                @foreach($recentTopups as $topup)
                  <tr>
                    <td>{{ $topup->created_at->format('d/m/Y H:i') }}</td>
                    <td>Rp {{ number_format($topup->amount, 0, ',', '.') }}</td>
                    <td>
                      @if($topup->status == 'pending')
                        <span class="badge bg-warning">Menunggu</span>
                      @elseif($topup->status == 'approved')
                        <span class="badge bg-success">Disetujui</span>
                      @else
                        <span class="badge bg-danger">Ditolak</span>
                      @endif
                    </td>
                    <td>{{ $topup->notes ?? '-' }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          <div class="text-center mt-3">
            <a href="{{ route('topup.index') }}" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
          </div>
        @else
          <div class="text-center py-3">
            <p class="text-muted mb-0">Belum ada permintaan topup</p>
            <a href="{{ route('topup.create') }}" class="btn btn-primary btn-sm mt-2">Buat Permintaan Topup</a>
          </div>
        @endif
      </div>
    </div>
  </div>
  
  <!-- Recent Withdrawal Requests -->
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">Permintaan Withdrawal Terbaru</h5>
      </div>
      <div class="card-body">
        @php
          $recentWithdrawals = \App\Models\WithdrawalRequest::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        @endphp
        
        @if($recentWithdrawals->count() > 0)
          <div class="table-responsive">
            <table class="table table-sm">
              <thead>
                <tr>
                  <th>Tanggal</th>
                  <th>Jumlah</th>
                  <th>Status</th>
                  <th>Catatan</th>
                </tr>
              </thead>
              <tbody>
                @foreach($recentWithdrawals as $withdrawal)
                  <tr>
                    <td>{{ $withdrawal->created_at->format('d/m/Y H:i') }}</td>
                    <td>Rp {{ number_format($withdrawal->amount, 0, ',', '.') }}</td>
                    <td>
                      @if($withdrawal->status == 'pending')
                        <span class="badge bg-warning">Menunggu</span>
                      @elseif($withdrawal->status == 'approved')
                        <span class="badge bg-success">Disetujui</span>
                      @else
                        <span class="badge bg-danger">Ditolak</span>
                      @endif
                    </td>
                    <td>{{ $withdrawal->notes ?? '-' }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          <div class="text-center mt-3">
            <a href="{{ route('withdrawal.index') }}" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
          </div>
        @else
          <div class="text-center py-3">
            <p class="text-muted mb-0">Belum ada permintaan withdrawal</p>
            <a href="{{ route('withdrawal.create') }}" class="btn btn-primary btn-sm mt-2">Buat Permintaan Withdrawal</a>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
