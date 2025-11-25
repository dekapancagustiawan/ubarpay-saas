<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Struk Penjualan</title>

        <style>
            body {
                font-family: DejaVu Sans, sans-serif;
                font-size: 10px;
                margin: 0;
                padding: 0 5px;
            }

            .center { text-align:center; }
            .header { margin-bottom: 5px; }
            .title { font-size: 14px; font-weight: bold; }

            .logo {
                width: 60px;
                margin-bottom: 5px;
            }

            table { width: 100%; border-collapse: collapse; }
            td { padding: 2px 0; }

            .right { text-align: right; }
            .bold  { font-weight: bold; }
            .line  { border-top: 1px dashed #000; margin: 5px 0; }
            .footer-text { font-size: 9px; line-height: 12px; }
        </style>
    </head>
    <body>

        <!-- HEADER -->
        <div class="center header">

            <!-- LOGO -->
            <img src="{{ public_path('assets/img/brand/apotek-favicon.png') }}" class="logo" alt="Logo">

            <div class="title">{{ $apotek['nama'] }}</div>
            <div>{{ $tanggal }}</div>
        </div>

        <!-- CUSTOMER -->
        @if($transaksi->first()->customer)
            <div>
                Customer: {{ $transaksi->first()->customer->nama }}<br>
                Alamat : {{ $transaksi->first()->customer->alamat }}
            </div>
        @endif

        <div class="line"></div>

        <table>
            @foreach($transaksi as $t)
                <tr>
                    <td colspan="2">
                        {{ $t->obat->nama }} ({{ $t->jumlah }}x)
                    </td>
                    <td class="right">
                        Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                    </td>
                </tr>

                @if($t->diskon_nominal || $t->diskon_persen)
                <tr>
                    <td colspan="3" style="font-size:9px; color:#444;">
                        Diskon:
                        @if($t->diskon_nominal)
                            -Rp {{ number_format($t->diskon_nominal * $t->jumlah, 0, ',', '.') }}
                        @else
                            {{ $t->diskon_persen }}%
                        @endif
                    </td>
                </tr>
                @endif

                <tr>
                    <td colspan="3" style="font-size:9px; color:#444;">
                        Metode: {{ $t->metodePembayaran->nama }}
                    </td>
                </tr>
            @endforeach
            </table>

            <div class="line"></div>

            <table>
                <tr>
                    <td>Total</td>
                    <td class="right">Rp {{ number_format($total, 0, ',', '.') }}</td>
                </tr>

                @if($diskon_item > 0)
                <tr>
                    <td>Diskon Item</td>
                    <td class="right">-Rp {{ number_format($diskon_item, 0, ',', '.') }}</td>
                </tr>
                @endif

                @if($diskon_total > 0)
                <tr>
                    <td>Diskon Transaksi</td>
                    <td class="right">-Rp {{ number_format($diskon_total, 0, ',', '.') }}</td>
                </tr>
                @endif

                <tr>
                    <td class="bold">Grand Total</td>
                    <td class="right bold">Rp {{ number_format($grand_total, 0, ',', '.') }}</td>
                </tr>
            </table>

            <div class="line"></div>

        <!-- FOOTER (ALAMAT + KONTAK) -->
        <div class="center footer-text">
            {{ $apotek['nama'] }}<br>
            {{ $apotek['alamat'] }}<br>
            Telp: {{ $apotek['telp'] }}
        </div>

        <div class="line"></div>

        <!-- THANKS -->
        <p class="center" style="margin-top:5px;">
            Terima kasih telah berbelanja 💚
        </p>

    </body>
</html>
