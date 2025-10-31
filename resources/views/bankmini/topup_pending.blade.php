@extends('layouts.app')
@section('title', 'Topup Pending - Bank Mini')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Permintaan Topup Pending</h2>
                <div>
                    <a href="{{ route('bankmini.dashboard') }}" class="btn btn-outline-secondary me-2">
                        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                    </a>
                    <a href="{{ route('bankmini.topup.history') }}" class="btn btn-outline-info">
                        <i class="fas fa-history"></i> Riwayat Semua Topup
                    </a>
                </div>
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
                                        <th>Nama Siswa</th>
                                        <th>Email</th>
                                        <th>Jumlah</th>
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
                                            <td>{{ $request->user->email }}</td>
                                            <td><strong>Rp {{ number_format($request->amount, 0, ',', '.') }}</strong></td>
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
                                    <h5 class="modal-title">Setujui Topup</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p>Apakah Anda yakin ingin menyetujui permintaan topup ini?</p>
                                    <ul>
                                        <li><strong>Siswa:</strong> {{ $request->user->name }}</li>
                                        <li><strong>Jumlah:</strong> Rp {{ number_format($request->amount, 0, ',', '.') }}</li>
                                        <li><strong>Tanggal:</strong> {{ $request->created_at->format('d/m/Y H:i') }}</li>
                                    </ul>
                                    <p class="text-success"><i class="fas fa-info-circle"></i> Saldo akan otomatis ditambahkan ke wallet siswa.</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <form action="{{ route('bankmini.topup.approve', $request->id) }}" method="POST" style="display: inline;">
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
                                    <h5 class="modal-title">Tolak Topup</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('bankmini.topup.reject', $request->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-body">
                                        <p>Apakah Anda yakin ingin menolak permintaan topup ini?</p>
                                        <ul>
                                            <li><strong>Siswa:</strong> {{ $request->user->name }}</li>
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
                    <h5 class="text-success">Tidak ada permintaan topup pending</h5>
                    <p class="text-muted">Semua permintaan topup telah diproses</p>
                    <a href="{{ route('bankmini.topup.history') }}" class="btn btn-primary">Lihat Riwayat</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
