<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Laporan Laba - Rugi</title>
        <style>
            body { font-family: sans-serif; font-size: 12px; }
            h3 { text-align: center; margin-bottom: 20px; }
            table { width: 100%; border-collapse: collapse; margin-top: 10px; }
            th, td { padding: 6px; }
            th { text-align: left; }
        </style>
    </head>
    <body>
        <h3>Laporan Laba - Rugi</h3>
        <p>Periode: {{ $dari }} s/d {{ $sampai }}</p>

        <table>
            <tr>
                <th>Total Penjualan</th>
                <td>Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Total Pembelian</th>
                <td>Rp {{ number_format($totalPembelian, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Laba Bersih</th>
                <td><strong>Rp {{ number_format($labaBersih, 0, ',', '.') }}</strong></td>
            </tr>
        </table>

        <br><br>
        <small><i>Dicetak pada {{ now()->format('d M Y H:i') }}</i></small>
    </body>
</html>
