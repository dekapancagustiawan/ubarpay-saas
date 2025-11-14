<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Laporan Pembelian</title>
        <style>
            body { font-family: sans-serif; font-size: 12px; }
            h3 { text-align: center; margin-bottom: 20px; }
            table { width: 100%; border-collapse: collapse; }
            th, td { border: 1px solid #000; padding: 6px; text-align: left; }
            th { background: #f2f2f2; }
        </style>
    </head>
    <body>
        <h3>Laporan Pembelian Produk</h3>
        <p>Periode: {{ $dari }} s/d {{ $sampai }}</p>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th>Supplier</th>
                    <th>Jumlah</th>
                    <th>Harga Beli</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaksi as $i => $data)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $data->created_at->format('d/m/Y') }}</td>
                    <td>{{ $data->obat->nama ?? '-' }}</td>
                    <td>{{ $data->stok->supplier->nama ?? '-' }}</td>
                    <td>{{ $data->jumlah }}</td>
                    <td>Rp {{ number_format($data->harga_satuan,0,',','.') }}</td>
                    <td>Rp {{ number_format($data->total_harga,0,',','.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </body>
</html>