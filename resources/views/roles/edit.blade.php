@extends('layouts.app')

@section('title', 'Edit Role')

@section('content')
<h3>Edit Role</h3>

<form method="POST" action="{{ route('roles.update', $role) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama Role</label>
        <input type="text" name="name" class="form-control" value="{{ $role->name }}" required>
    </div>

    <div class="mb-3">
        <label>Hak Akses Menu</label>
        <div class="border p-3 rounded bg-light">
            @foreach($getmenu as $menu)
                <div class="mb-2">
                    <label>
                        <input type="checkbox" name="menus[]" value="{{ $menu->id }}"
                               {{ in_array($menu->id, $roleMenus) ? 'checked' : '' }}>
                        <strong>{{ $menu->title }}</strong>
                    </label>

                    @if($menu->children->count())
                        <div class="ms-4">
                            @foreach($menu->children as $child)
                                <label class="d-block">
                                    <input type="checkbox" name="menus[]" value="{{ $child->id }}"
                                           {{ in_array($child->id, $roleMenus) ? 'checked' : '' }}>
                                    {{ $child->title }}
                                </label>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('roles.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
