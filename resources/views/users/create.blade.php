@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<h3>Tambah User</h3>

<form method="POST" action="{{ route('users.store') }}">
    @csrf

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>

    <!-- PASSWORD -->
    <div class="mb-3">
        <label>Password</label>
        <div class="input-group">
            <input type="password" id="password" name="password" class="form-control" required>
            <span class="input-group-text" onclick="togglePassword('password', 'eye1')">
                <i id="eye1" class="fa fa-eye-slash"></i>
            </span>
        </div>
    </div>

    <!-- CONFIRM PASSWORD -->
    <div class="mb-3">
        <label>Confirm Password</label>
        <div class="input-group">
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
            <span class="input-group-text" onclick="togglePassword('password_confirmation', 'eye2')">
                <i id="eye2" class="fa fa-eye-slash"></i>
            </span>
        </div>

        <small id="passwordHelp" class="text-danger d-none">
            Password tidak sama!
        </small>
    </div>

    <div class="mb-3">
        <label>Role</label>
        <select name="role_id" class="form-select" required>
            <option value="">-- Pilih Role --</option>
            @foreach($roles as $role)
                <option value="{{ $role->id }}">{{ $role->name }}</option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-success" id="btnSubmit">Simpan</button>
    <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a>
</form>

{{-- SCRIPT --}}
<script>
    // Toggle Password
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        } else {
            input.type = "password";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        }
    }

    // Validasi Password Sama
    const pass = document.getElementById('password');
    const conf = document.getElementById('password_confirmation');
    const help = document.getElementById('passwordHelp');
    const btn = document.getElementById('btnSubmit');

    function cekPassword() {
        if (conf.value !== "" && pass.value !== conf.value) {
            help.classList.remove('d-none');
            btn.disabled = true;
        } else {
            help.classList.add('d-none');
            btn.disabled = false;
        }
    }

    pass.addEventListener('input', cekPassword);
    conf.addEventListener('input', cekPassword);
</script>

@endsection
