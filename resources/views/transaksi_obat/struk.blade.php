<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Struk Penjualan</title>
        <style>
            body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
            .header { text-align: center; margin-bottom: 10px; }
            .table { width: 100%; border-collapse: collapse; margin-top: 10px; }
            .table, th, td { border: 1px solid #000; padding: 4px; }
            .right { text-align: right; }
        </style>
    </head>
    <body>
        <div class="header">
            <h3>💊 Apotek Sehat Selalu</h3>
            <p>Tanggal: {{ $tanggal }}</p>
        </div>

        @if($transaksi->first()->customer)
            <p><strong>Customer:</strong> {{ $transaksi->first()->customer->nama }}<br>
                <strong>Alamat:</strong> {{ $transaksi->first()->customer->alamat }}</p>
        @endif

        <table class="table">
            <thead>
                <tr>
                    <th>#</th><th>Nama Obat</th><th>Jumlah</th><th>Meotde Pembayaran</th><th>Harga Satuan</th><th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi as $t)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $t->obat->nama }}</td>
                    <td>{{ $t->jumlah }}</td>
                    <td>{{ $t->metodePembayaran->nama }}</td>
                    <td class="right">Rp {{ number_format($t->harga_satuan, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                </tr>
                @endforeach
                <tr>
                    <td colspan="5" class="right"><strong>Total</strong></td>
                    <td class="right"><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>

        <p style="text-align:center; margin-top:15px;">Terima kasih telah berbelanja di Apotek Sehat Selalu 💚</p>
    </body>
</html>
