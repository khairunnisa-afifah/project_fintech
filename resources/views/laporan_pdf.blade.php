<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Transaksi</title>
    {{-- Tambahkan style CSS inline untuk PDF --}}
    <style>
        body {
            font-family: sans-serif;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #dddddd;
            padding: 8px;
            text-align: left;
        }
        .table th {
            background-color: #f2f2f2;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <h2 style="text-align: center;">Riwayat Transaksi</h2>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Pengguna</th>
                <th>Tipe</th>
                <th>Jumlah</th>
                <th>Status</th>
                <th>Keterangan</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reports as $report)
            <tr>
                <td>{{ $report->id }}</td>
                <td>{{ $report->user->name ?? 'Tidak Diketahui' }}</td>
                <td>{{ ucfirst($report->type) }}</td>
                <td>Rp {{ number_format($report->amount, 0, ',', '.') }}</td>
                <td>{{ ucfirst($report->status) }}</td>
                <td>{{ $report->description }}</td>
                <td>{{ $report->created_at->format('d-m-Y H:i') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada transaksi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
