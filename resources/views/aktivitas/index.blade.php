@extends('layouts.app')
@section('title', 'Aktivitas')

@section('nav')
<div class="row align-items-center">
    <div class="col">
        <!-- Page pre-title -->
        <div class="page-pretitle">
            Ubarpay
        </div>
        <h2 class="page-title">
            Aktivitas
        </h2>
    </div>
    <!-- Page title actions -->
    <div class="col-auto ms-auto d-print-none">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 mt-1 mb-0">
                <li class="breadcrumb-item"><a href="{{ url('#') }}"><i data-feather="home" class="breadcrumb-item-icon"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Aktivitas</li>
            </ol>
        </nav>
    </div>
</div>
@endsection

@section('content')
<div class="container">
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Log Aktivitas</h4>
        </div>
    
        <div class="card-body">
            @if($data->count() == 0)
                <div class="alert alert-info">
                    Belum ada aktivitas.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-striped table-bordered nowrap" id="datatable" style="width:100%">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>User</th>
                                <th>Aksi</th>
                                @if ($user->role_id == 1)
                                <th>Akses</th>
                                <th>User Agent</th>
                                @endif
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $item)
                                <tr>
                                    <td>{{ $loop->iteration + ($data->currentPage() - 1) * $data->perPage() }}</td>
                                    <td>
                                        {{ $item->user->name ?? '-' }}
                                        <br>
                                        <small class="text-muted">{{ $item->user->email ?? '' }}</small>
                                    </td>
                                    <td>
                                        {{ $item->description }}
                                        @if ($user->role_id != 1)
                                        {{ $item->url }}
                                        @endif
                                    </td>
                                    @if ($user->role_id == 1)
                                    <td>
                                        <small>Url : {{ $item->url }}</small>
                                        <br>
                                        <small class="text-muted">
                                            Route : {{ $item->route ?? '' }} <br>
                                            IP : {{ $item->ip ?? '' }}</
                                        </small>
                                    </td>
                                    <td>
                                        <small>{{ Str::limit($item->user_agent, 50) }}</small>
                                    </td>
                                    @endif
                                    <td>{{ $item->created_at->format('d M Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
    
        </div>
    </div>
</div>
@endsection
