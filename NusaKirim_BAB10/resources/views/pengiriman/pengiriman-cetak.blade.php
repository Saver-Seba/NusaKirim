<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengiriman – NusaKirim</title>
    <style>
        body  { font-family: sans-serif; font-size: 12px; margin: 20px; }
        h2    { text-align: center; margin-bottom: 4px; color: #0B3C5D; }
        p.sub { text-align: center; color: #555; margin: 0 0 16px; }
        .table-data { border-collapse: collapse; width: 100%; }
        .table-data th {
            background: #0B3C5D; color: #fff;
            padding: 8px 10px; text-align: left;
        }
        .table-data td { padding: 6px 10px; border-bottom: 1px solid #ddd; }
        .table-data tr:nth-child(even) td { background: #f5f8fb; }
    </style>
</head>
<body>
    <h2>Laporan Data Pengiriman</h2>
    <p class="sub">NusaKirim – Website Pengiriman dan Distribusi Barang</p>
    <table class="table-data">
        <thead>
            <tr>
                <th>No</th><th>No. Resi</th><th>Pengirim</th>
                <th>Tujuan</th><th>Jalur</th><th>Status</th><th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengiriman as $data)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $data->no_resi }}</td>
                    <td>{{ $data->pengirim }}</td>
                    <td>{{ $data->tujuan }}</td>
                    <td>{{ $data->jalur->nama_jalur ?? '-' }}</td>
                    <td>{{ $data->status }}</td>
                    <td>{{ \Carbon\Carbon::parse($data->tanggal)->format('d M Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" align="center">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
