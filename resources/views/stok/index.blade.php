@extends('layouts.app')

@section('content')
<div class="container">
    <h4>📦 Riwayat Stok</h4>
    <a href="{{ route('stok.masuk') }}" class="btn btn-success btn-sm">+ Stok Masuk</a>
    <a href="{{ route('stok.keluar') }}" class="btn btn-danger btn-sm">- Stok Keluar</a>
    <hr>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Obat</th>
                <th>Tipe</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($logs as $log)
            <tr>
                <td>{{ $log->obat->nama }}</td>
                <td>
                    <span class="badge {{ $log->tipe == 'masuk' ? 'bg-success' : 'bg-danger' }}">
                        {{ ucfirst($log->tipe) }}
                    </span>
                </td>
                <td>{{ $log->jumlah }}</td>
                <td>{{ $log->keterangan }}</td>
                <td>{{ $log->created_at->format('d M Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $logs->links() }}
</div>
@endsection
