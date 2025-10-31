@extends('layouts.app')
@section('title', 'Pending Withdrawal Requests')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Permintaan Withdrawal Pending</h2>
                <a href="{{ route('bank.withdrawal.history') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-history"></i> Riwayat Semua Withdrawal
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($pendingRequests->count() > 0)
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama Pengguna</th>
                                        <th>Role</th>
                                        <th>Email</th>
                                        <th>Jumlah</th>
                                        <th>Saldo Saat Ini</th>
                                        <th>Tanggal Permintaan</th>
                                        <th>Catatan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingRequests as $request)
                                        <tr>
                                            <td>#{{ $request->id }}</td>
                                            <td>{{ $request->user->name }}</td>
                                            <td>
                                                @if($request->user->role === 'siswa')
                                                    <span class="badge bg-primary">Siswa</span>
                                                @elseif($request->user->role === 'toko')
                                                    <span class="badge bg-success">Kantin</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ ucfirst($request->user->role) }}</span>
                                                @endif
                                            </td>
                                            <td>{{ $request->user->email }}</td>
                                            <td><strong>Rp {{ number_format($request->amount, 0, ',', '.') }}</strong></td>
                                            <td>
                                                @php
                                                    $wallet = \App\Models\Wallet::where('user_id', $request->user_id)->first();
                                                    $balance = $wallet ? $wallet->balance : 0;
                                                @endphp
                                                <span class="{{ $balance >= $request->amount ? 'text-success' : 'text-danger' }}">
                                                    Rp {{ number_format($balance, 0, ',', '.') }}
                                                </span>
                                            </td>
                                            <td>{{ $request->created_at->format('d/m/Y H:i') }}</td>
                                            <td>{{ $request->notes ?? '-' }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <button type="button" 
                                                            class="btn btn-success btn-sm" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#approveModal{{ $request->id }}">
                                                        <i class="fas fa-check"></i> Setujui
                                                    </button>
                                                    <button type="button" 
                                                            class="btn btn-danger btn-sm" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#rejectModal{{ $request->id }}">
                                                        <i class="fas fa-times"></i> Tolak
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Approve Modals -->
                @foreach($pendingRequests as $request)
                    <div class="modal fade" id="approveModal{{ $request->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Setujui Withdrawal</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p>Apakah Anda yakin ingin menyetujui permintaan withdrawal ini?</p>
                                    <ul>
                                        <li><strong>Pengguna:</strong> {{ $request->user->name }} ({{ ucfirst($request->user->role) }})</li>
                                        <li><strong>Jumlah:</strong> Rp {{ number_format($request->amount, 0, ',', '.') }}</li>
                                        <li><strong>Tanggal:</strong> {{ $request->created_at->format('d/m/Y H:i') }}</li>
                                    </ul>
                                    <p class="text-success"><i class="fas fa-info-circle"></i> Saldo akan otomatis dikurangi dari wallet pengguna.</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <form action="{{ route('bank.withdrawal.approve', $request->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-check"></i> Setujui
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Reject Modal -->
                    <div class="modal fade" id="rejectModal{{ $request->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Tolak Withdrawal</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('bank.withdrawal.reject', $request->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-body">
                                        <p>Apakah Anda yakin ingin menolak permintaan withdrawal ini?</p>
                                        <ul>
                                            <li><strong>Pengguna:</strong> {{ $request->user->name }} ({{ ucfirst($request->user->role) }})</li>
                                            <li><strong>Jumlah:</strong> Rp {{ number_format($request->amount, 0, ',', '.') }}</li>
                                            <li><strong>Tanggal:</strong> {{ $request->created_at->format('d/m/Y H:i') }}</li>
                                        </ul>
                                        <div class="mb-3">
                                            <label for="notes" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                            <textarea class="form-control" id="notes" name="notes" rows="3" required placeholder="Berikan alasan penolakan..."></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-danger">
                                            <i class="fas fa-times"></i> Tolak
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="text-center py-5">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h5 class="text-success">Tidak ada permintaan withdrawal pending</h5>
                    <p class="text-muted">Semua permintaan withdrawal telah diproses</p>
                    <a href="{{ route('bank.withdrawal.history') }}" class="btn btn-primary">Lihat Riwayat</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection 