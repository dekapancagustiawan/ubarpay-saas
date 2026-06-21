@extends('layouts.app')

@section('title', 'Manajemen Paket & Pengaturan QRIS')

@section('nav')
<div class="row align-items-center">
    <div class="col">
        <div class="page-pretitle">Super Admin</div>
        <h2 class="page-title">Manajemen Paket & Pengaturan QRIS</h2>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 mt-1 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i data-feather="home" class="breadcrumb-item-icon"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">Manajemen Paket</li>
            </ol>
        </nav>
    </div>
</div>
@endsection

@section('content')
<div class="container-xl">
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
            <div class="d-flex">
                <div>
                    <i data-feather="check-circle" class="me-2"></i>
                </div>
                <div>
                    {{ session('success') }}
                </div>
            </div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
    @endif

    <div class="row g-4">
        {{-- LEFT COLUMN: Plan List & Plan Creation --}}
        <div class="col-md-7">
            {{-- Plan List Card --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header border-0 pb-0">
                    <h4 class="card-title">Paket Berlangganan Aktif</h4>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Nama Paket</th>
                                    <th>Harga</th>
                                    <th>Durasi (Hari)</th>
                                    <th>Status</th>
                                    <th class="w-1">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($plans as $plan)
                                    <tr>
                                        <td class="fw-bold">{{ $plan->name }}</td>
                                        <td class="text-success fw-bold">Rp {{ number_format($plan->price, 0, ',', '.') }}</td>
                                        <td>{{ $plan->duration_days }} hari</td>
                                        <td>
                                            @if($plan->is_active)
                                                <span class="badge bg-success text-success-fg">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary text-secondary-fg">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn btn-sm btn-outline-indigo btn-edit-plan" 
                                                        data-id="{{ $plan->id }}" 
                                                        data-name="{{ $plan->name }}" 
                                                        data-price="{{ $plan->price }}" 
                                                        data-duration="{{ $plan->duration_days }}" 
                                                        data-active="{{ $plan->is_active ? 1 : 0 }}">
                                                    Edit
                                                </button>
                                                <form action="{{ route('admin.plans.destroy', $plan->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-ghost-danger btn-delete" data-confirm="Apakah Anda yakin ingin menghapus paket {{ $plan->name }}?">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            Tidak ada paket berlangganan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Plan Form Card (Add/Edit) --}}
            <div class="card border-0 shadow-sm" id="planFormCard">
                <div class="card-header border-0 pb-0">
                    <h4 class="card-title" id="formTitle">Tambah Paket Berlangganan Baru</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.plans.store') }}" method="POST" id="planForm">
                        @csrf
                        <input type="hidden" name="_method" id="formMethod" value="POST">

                        <div class="mb-3">
                            <label class="form-label required">Nama Paket</label>
                            <input type="text" name="name" id="planName" class="form-control" placeholder="Contoh: Premium" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Harga (Rupiah)</label>
                                <input type="number" name="price" id="planPrice" class="form-control" placeholder="Contoh: 150000" min="0" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Durasi (Hari)</label>
                                <input type="number" name="duration_days" id="planDuration" class="form-control" placeholder="Contoh: 30" min="1" required>
                            </div>
                        </div>

                        <div class="mb-3 d-none" id="statusField">
                            <label class="form-label required">Status Paket</label>
                            <select name="is_active" id="planActive" class="form-select">
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-indigo" id="btnSubmitForm">Simpan Paket</button>
                            <button type="button" class="btn btn-link link-secondary d-none" id="btnCancelEdit">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN: Global Settings (QRIS & Instructions) --}}
        <div class="col-md-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-0 pb-0">
                    <h4 class="card-title">Pengaturan QRIS & Instruksi</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.settings.qris') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-4 text-center">
                            <label class="form-label text-start fw-bold">QRIS Aktif Saat Ini:</label>
                            <div class="p-3 bg-white border rounded d-inline-block mb-3">
                                @php
                                    $qrisUrl = \Illuminate\Support\Str::contains($qrisImagePath, 'settings') 
                                        ? asset('storage/' . $qrisImagePath) 
                                        : asset($qrisImagePath);
                                @endphp
                                <img src="{{ $qrisUrl }}" alt="QRIS Active" style="max-width:220px; height:auto;" class="img-fluid">
                            </div>
                            
                            <div class="mb-3 text-start">
                                <label class="form-label">Upload QRIS Baru (Image)</label>
                                <input type="file" name="qris_image" class="form-control @error('qris_image') is-invalid @enderror" accept="image/*">
                                @error('qris_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-hint text-muted">Format yang didukung: JPG, JPEG, PNG. Max: 2MB. Kosongkan jika tidak ingin mengubah gambar.</small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label required fw-bold">Petunjuk Pembayaran</label>
                            <textarea name="payment_instructions" rows="8" class="form-control" placeholder="Tulis instruksi lengkap pembayaran..." required>{{ $paymentInstructions }}</textarea>
                            <small class="form-hint text-muted">Teks instruksi transfer yang ditampilkan di halaman billing tenant.</small>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            Simpan Pengaturan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    $(document).ready(function() {
        $('.btn-edit-plan').click(function() {
            var id = $(this).data('id');
            var name = $(this).data('name');
            var price = $(this).data('price');
            var duration = $(this).data('duration');
            var active = $(this).data('active');

            // Set Form Title & Method
            $('#formTitle').text('Edit Paket: ' + name);
            $('#planForm').attr('action', '/admin/plans/' + id);
            $('#formMethod').val('PUT');

            // Fill Fields
            $('#planName').val(name);
            // Format price to remove decimal decimals if integer
            $('#planPrice').val(Math.round(price));
            $('#planDuration').val(duration);
            $('#planActive').val(active);

            // Toggle element visibilities
            $('#statusField').removeClass('d-none');
            $('#btnCancelEdit').removeClass('d-none');
            $('#btnSubmitForm').text('Perbarui Paket');

            // Scroll to Form
            $('html, body').animate({
                scrollTop: $("#planFormCard").offset().top - 20
            }, 300);
        });

        $('#btnCancelEdit').click(function() {
            // Reset Form to Add Mode
            $('#formTitle').text('Tambah Paket Berlangganan Baru');
            $('#planForm').attr('action', '{{ route('admin.plans.store') }}');
            $('#formMethod').val('POST');

            $('#planName').val('');
            $('#planPrice').val('');
            $('#planDuration').val('');
            $('#planActive').val('1');

            $('#statusField').addClass('d-none');
            $('#btnCancelEdit').addClass('d-none');
            $('#btnSubmitForm').text('Simpan Paket');
        });
    });
</script>
@endsection
