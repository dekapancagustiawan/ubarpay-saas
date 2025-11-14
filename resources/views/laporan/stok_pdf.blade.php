<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Laporan Stok</title>
        <style>
            body { font-family: sans-serif; font-size: 12px; }
            h3 { text-align: center; margin-bottom: 20px; }
            table { width: 100%; border-collapse: collapse; }
            th, td { border: 1px solid #000; padding: 6px; text-align: left; }
            th { background: #f2f2f2; }
        </style>
    </head>
    <body>
        <h3>Laporan Stok Produk</h3>
        <p>Tanggal: {{ now()->format('d M Y') }}</p>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Batch</th>
                    <th>Jumlah</th>
                    <th>Kadaluarsa</th>
                    <th>Supplier</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($stok as $i => $data)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $data->obat->nama }}</td>
                    <td>{{ $data->batch }}</td>
                    <td>{{ $data->jumlah }}</td>
                    <td>{{ \Carbon\Carbon::parse($data->tanggal_kadaluarsa)->format('d M Y') }}</td>
                    <td>{{ $data->supplier->nama ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </body>
</html>
