@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Menu: {{ $menu->title }}</h3>
    <form action="{{ route('menus.update', $menu->id) }}" method="POST" class="mt-3">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Menu</label>
            <input type="text" name="title" class="form-control" value="{{ $menu->title }}" required>
        </div>
        <div class="mb-3">
            <label>Route</label>
            <input type="text" name="route" class="form-control" value="{{ $menu->route }}">
        </div>
        <div class="mb-3">
            <label>Icon (Feather Icon)</label>
            <div class="input-group">
                <span class="input-group-text bg-light" id="icon-preview">
                    <i data-feather="{{ $menu->icon ?: 'help-circle' }}"></i>
                </span>
                <select name="icon" class="form-select select2-icons" id="icon-select">
                    <option value="">-- Tanpa Icon --</option>
                    @php
                        $icons = ['home', 'users', 'user', 'settings', 'package', 'grid', 'layers', 'shopping-cart', 'database', 'file-text', 'map', 'image', 'message-square', 'bar-chart-2', 'box', 'activity', 'clipboard', 'credit-card', 'dollar-sign', 'mail', 'phone', 'bell', 'calendar', 'clock', 'search', 'plus', 'list', 'tag', 'monitor', 'navigation', 'archive', 'check-square', 'x-square', 'plus-square', 'minus-square', 'info', 'help-circle', 'alert-circle', 'alert-triangle', 'lock', 'unlock', 'key', 'eye', 'eye-off'];
                    @endphp
                    @foreach($icons as $icon)
                        <option value="{{ $icon }}" {{ $menu->icon == $icon ? 'selected' : '' }}>{{ $icon }}</option>
                    @endforeach
                </select>
            </div>
            <small class="text-muted">Pilih icon yang sesuai untuk menu ini.</small>
        </div>
        <div class="mb-3">
            <label>Parent Menu</label>
            <select name="parent_id" class="form-select">
                <option value="">-- Tidak Ada (Menu Utama) --</option>
                @foreach ($parents as $parent)
                    <option value="{{ $parent->id }}" {{ $menu->parent_id == $parent->id ? 'selected' : '' }}>
                        {{ $parent->title }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="is_active" class="form-select">
                <option value="true">Aktif</option>
                <option value="false">Tidak Aktif</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Urutan</label>
            <input type="number" name="order" class="form-control" value="{{ $menu->order }}">
        </div>
        <button class="btn btn-success">Update</button>
        <a href="{{ route('menus.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection

@section('script')
<script>
    $(document).ready(function() {
        function formatIcon(icon) {
            if (!icon.id) { return icon.text; }
            var $icon = $(
                '<span><i data-feather="' + icon.element.value + '" style="width: 14px; height: 14px; margin-right: 8px;"></i> ' + icon.text + '</span>'
            );
            return $icon;
        }

        $('.select2-icons').select2({
            templateResult: formatIcon,
            templateSelection: formatIcon,
            escapeMarkup: function(m) { return m; },
            dropdownParent: $('.container')
        }).on('select2:open', function() {
            setTimeout(function() {
                feather.replace();
            }, 0);
        }).on('change', function() {
            var icon = $(this).val() || 'help-circle';
            $('#icon-preview').html('<i data-feather="' + icon + '"></i>');
            feather.replace();
        });

        // Initialize preview
        feather.replace();
    });
</script>
@endsection
