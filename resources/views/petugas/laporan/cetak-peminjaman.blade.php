<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan Peminjaman</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>LAPORAN PEMINJAMAN ALAT</h2>
    <p>Dicetak pada: {{ now()->format('d-m-Y H:i:s') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Alat</th>
                <th>Jumlah</th>
                <th>Tgl. Peminjaman</th>
                <th>Tgl. Pengembalian Rencana</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjamans as $key => $p)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $p->user->name }}</td>
                    <td>{{ $p->alat->nama }}</td>
                    <td>{{ $p->jumlah }}</td>
                    <td>{{ $p->tanggal_peminjaman->format('d-m-Y') }}</td>
                    <td>{{ $p->tanggal_pengembalian_rencana->format('d-m-Y') }}</td>
                    <td>{{ ucfirst($p->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        window.print();
    </script>
</body>
</html>
