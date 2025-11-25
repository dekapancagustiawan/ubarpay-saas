<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background: #e6f2ff; }
    </style>
</head>
<body>
    <h3>Laporan Penjualan</h3>
    <p>Periode: {{ $dari }} s/d {{ $sampai }}</p>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Produk</th>
                <th>Customer</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Total</th>
            </tr>
        </thead>
        {{-- <tbody>
            @foreach ($transaksi as $t)
                <tr>
                    <td>{{ $t->created_at->format('d/m/Y') }}</td>
                    <td>{{ $t->obat->nama ?? '-' }}</td>
                    <td>{{ $t->customer->nama ?? '-' }}</td>
                    <td>{{ $t->jumlah }}</td>
                    <td>Rp {{ number_format($t->harga_satuan, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody> --}}
        <tbody>
            @foreach($transaksi as $key => $items)
                @php
                    $first = $items->first();
                    $totalTransaksi = $items->sum('total_harga');
                    [$userId, $time] = explode('|', $key);
                @endphp

                <tr>
                    <td colspan="6" style="background:#f0f0f0;"><strong>
                        Transaksi: {{ \Carbon\Carbon::parse($time)->format('d/m/Y H:i') }}
                        — Customer: {{ $first->customer->nama ?? '-' }}
                        — Total: Rp {{ number_format($totalTransaksi,0,',','.') }}
                    </strong></td>
                </tr>

                @foreach($items as $it)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($time)->format('d/m/Y') }}</td>
                        <td>{{ $it->obat->nama }}</td>
                        <td>{{ $first->customer->nama ?? '-' }}</td>
                        <td>{{ $it->jumlah }}</td>
                        <td>Rp {{ number_format($it->harga_satuan,0,',','.') }}</td>
                        <td>Rp {{ number_format($it->total_harga,0,',','.') }}</td>
                    </tr>
                @endforeach
            @endforeach
            </tbody>
    </table>
</body>
</html>
