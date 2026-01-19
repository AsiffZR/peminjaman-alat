<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan Pengembalian</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>LAPORAN PENGEMBALIAN ALAT</h2>
    <p>Dicetak pada: {{ now()->format('d-m-Y H:i:s') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Alat</th>
                <th>Dikembalikan</th>
                <th>Tanggal Pengembalian</th>
                <th>Kondisi</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengembalians as $key => $p)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $p->peminjaman->user->name }}</td>
                    <td>{{ $p->peminjaman->alat->nama }}</td>
                    <td>{{ $p->jumlah_dikembalikan }}/{{ $p->peminjaman->jumlah }}</td>
                    <td>{{ $p->tanggal_pengembalian->format('d-m-Y') }}</td>
                    <td>{{ ucfirst($p->kondisi_alat) }}</td>
                    <td>Rp {{ number_format($p->denda, 0, ',', '.') }}</td>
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
