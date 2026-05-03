@extends('layouts.app')
@section('title', 'Menu')

@section('nav')
<div class="row align-items-center">
    <div class="col">
        <!-- Page pre-title -->
        <div class="page-pretitle">
            Layanan
        </div>
        <h2 class="page-title">
            Menu
        </h2>
    </div>
    <!-- Page title actions -->
    <div class="col-auto ms-auto d-print-none">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 mt-1 mb-0">
                <li class="breadcrumb-item"><a href="{{ url('#') }}"><i data-feather="home" class="breadcrumb-item-icon"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Menu</li>
            </ol>
        </nav>
    </div>
</div>
@endsection

@section('content')
<div class="container">
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Daftar Menu</h3>
            <a href="{{ route('menus.create') }}" class="btn btn-primary">+ Tambah Menu</a>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            
            <div class="table-responsive">
                <table class="table table-striped table-bordered nowrap" id="datatable" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Route</th>
                            <th>Parent</th>
                            <th>Order</th>
                            <th>Icon</th>
                            <th width="180">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($menu as $menuItem)
                            <tr>
                                <td>{{ $menuItem->title }}</td>
                                <td>{{ $menuItem->route }}</td>
                                <td>{{ $menuItem->parent?->title ?? '-' }}</td>
                                <td>{{ $menuItem->order }}</td>
                                <td>
                                    @if($menuItem->icon)
                                        <i data-feather="{{ $menuItem->icon }}" width="16" height="16"></i>
                                    @endif
                                    <span class="ms-1">{{ $menuItem->icon }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('menus.edit', $menuItem->id) }}" class="btn btn-warning btn-sm p-2">
                                        <i data-feather="edit-3" width="16" height="16" class=""></i>
                                    </a>
                                    <form action="{{ route('menus.destroy', $menuItem->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-sm p-2 btn-delete" data-confirm="Yakin hapus menu ini?">
                                            <i data-feather="trash" width="16" height="16"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection