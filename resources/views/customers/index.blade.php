@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-3">Daftar Customer</h4>
    <a href="{{ route('customers.create') }}" class="btn btn-primary mb-3">+ Tambah Customer</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th><th>Nama</th><th>No. Telp</th><th>Email</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($customers as $c)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $c->nama }}</td>
                <td>{{ $c->no_telp }}</td>
                <td>{{ $c->email }}</td>
                <td>
                    <a href="{{ route('customers.edit', $c->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('customers.destroy', $c->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus customer ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

  {{ $customers->links() }}
</div>
@endsection
