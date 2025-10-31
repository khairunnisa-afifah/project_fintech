@extends('layouts.app')
@section('title', 'Dashboard Bank Mini')

<style>
.btn-outline-info:hover {
    color: white !important;
    background-color: #17a2b8 !important;
    border-color: #17a2b8 !important;
}
</style>

@section('content')
<div class="text-center mb-4">
  <h2>Dashboard Bank Mini</h2>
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
                  <a href="{{ route('bankmini.topup.pending') }}" class="btn btn-warning btn-sm">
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
          <a href="{{ route('bankmini.topup.pending') }}" class="btn btn-outline-warning">
            <i class="fas fa-list"></i> Lihat Semua ({{ $pendingTopups->count() }})
          </a>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
@endif

<div class="row g-4 justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm h-100">
      <div class="card-body text-center">
        <h5 class="card-title">Riwayat Transaksi</h5>
        <a href="{{ route('bankmini.transactions.history') }}" class="btn btn-outline-info">Riwayat Transaksi</a>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card shadow-sm h-100">
      <div class="card-body text-center">
        <h5 class="card-title">Kelola Topup</h5>
        <a href="{{ route('bankmini.topup.pending') }}" class="btn btn-outline-warning">Topup Pending</a>
        <a href="{{ route('bankmini.topup.history') }}" class="btn btn-outline-secondary">Riwayat Topup</a>
      </div>
    </div>
  </div>
</div>

<div class="mt-5">
  <h4>Daftar Siswa dan Toko</h4>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Nama</th>
        <th>Role</th>
        <th>Saldo</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach($users as $user)
      <tr>
        <td>{{ $user->name }}</td>
        <td>{{ ucfirst($user->role) }}</td>
        <td>Rp {{ number_format($user->wallet->balance ?? 0, 0, ',', '.') }}</td>
        <td>
          @if($user->role === 'siswa')
            <button class="btn btn-outline-success btn-sm" onclick="showTopupModal({{ $user->id }})">Topup</button>
            <button class="btn btn-outline-danger btn-sm" onclick="showWithdrawalModal({{ $user->id }})">Withdrawal</button>
          @elseif($user->role === 'toko')
            <button class="btn btn-outline-danger btn-sm" onclick="showWithdrawalModal({{ $user->id }})">Withdrawal</button>
          @endif
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>


<!-- Modal Template -->
<div class="modal fade" id="transactionModal" tabindex="-1" aria-labelledby="transactionModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="transactionForm" method="POST" action="">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="transactionModalLabel">Transaksi</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="user_id" id="modalUserId">
          <input type="hidden" name="type" id="modalTransactionType">
          <div class="mb-3">
            <label for="amount" class="form-label">Nominal</label>
            <input type="number" class="form-control" id="amount" name="amount" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-outline-primary">Kirim</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  function showTopupModal(userId) {
    document.getElementById('transactionForm').action = '/transactions/topup';
    document.getElementById('modalUserId').value = userId;
    document.getElementById('modalTransactionType').value = 'topup';
    document.getElementById('transactionModalLabel').innerText = 'Topup Saldo';
    new bootstrap.Modal(document.getElementById('transactionModal')).show();
  }

  function showWithdrawalModal(userId) {
    document.getElementById('transactionForm').action = '/transactions/withdrawal';
    document.getElementById('modalUserId').value = userId;
    document.getElementById('modalTransactionType').value = 'withdrawal';
    document.getElementById('transactionModalLabel').innerText = 'Withdrawal Saldo';
    new bootstrap.Modal(document.getElementById('transactionModal')).show();
  }
</script>
@endsection
