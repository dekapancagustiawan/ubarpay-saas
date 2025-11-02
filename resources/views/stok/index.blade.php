@extends('layouts.app')

@section('content')
<div class="container">
    <h4>📦 Kartu Stok Obat</h4>
    <a href="{{ route('stok.masuk') }}" class="btn btn-success btn-sm">+ Stok Masuk</a>
    <a href="{{ route('stok.keluar') }}" class="btn btn-danger btn-sm">- Stok Keluar</a>
    <hr>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Obat</th>
                <th>Batch</th>
                <th>Kadaluarsa</th>
                <th>Jumlah</th>
                <th>Harga Beli</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stoks as $stok)
            <tr class="{{ $stok->jumlah <= 5 ? 'table-warning' : '' }}">
                <td>{{ $stok->obat->nama }}</td>
                <td>{{ $stok->batch }}</td>
                <td>{{ $stok->tanggal_kadaluarsa?->format('d M Y') }}</td>
                <td>{{ $stok->jumlah }}</td>
                <td>Rp {{ number_format($stok->harga_beli, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $stoks->links() }}
</div>
    @if(session('print_url'))
        <script>
            // buka tab baru otomatis
            window.open('{{ session('print_url') }}', '_blank');
        </script>
    @endif
@endsection
