@extends('layouts.app')

@section('title', 'Company Profile')

@section('content')
<div class="container-xl">
    <div class="row row-cards">
        <div class="col-12">
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">Pengaturan Profil Apotek</h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('company-profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nama Apotek</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $profile->name ?? 'Apotek UbarPay') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea name="description" class="form-control" rows="4">{{ old('description', $profile->description) }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Alamat</label>
                                    <input type="text" name="address" class="form-control" value="{{ old('address', $profile->address) }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Telepon / WhatsApp</label>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $profile->phone) }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email', $profile->email) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Logo</label>
                                    <input type="file" name="logo" class="form-control" accept="image/*">
                                    @if($profile->logo)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/images/' . $profile->logo) }}" alt="Logo" class="img-thumbnail" width="100">
                                        </div>
                                    @endif
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Hero Image (Gambar Latar Landing Page)</label>
                                    <input type="file" name="hero_image" class="form-control" accept="image/*">
                                    @if($profile->hero_image)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/images/' . $profile->hero_image) }}" alt="Hero Image" class="img-thumbnail" width="150">
                                        </div>
                                    @endif
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Google Maps Embed (URL src iframe)</label>
                                    <textarea name="map_embed" class="form-control" rows="4" placeholder="Masukkan URL src iframe dari Google Maps">{{ old('map_embed', $profile->map_embed) }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-end mt-3">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Gallery Section -->
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">Galeri Apotek</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('company-profile.gallery.store') }}" enctype="multipart/form-data" class="mb-4">
                        @csrf
                        <div class="row align-items-end">
                            <div class="col-md-5">
                                <label class="form-label">Gambar Galeri</label>
                                <input type="file" name="image" class="form-control" accept="image/*" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label">Keterangan (Opsional)</label>
                                <input type="text" name="caption" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">Tambah</button>
                            </div>
                        </div>
                    </form>

                    <div class="row row-cols-2 row-cols-md-4 g-3">
                        @foreach($galleries as $gallery)
                            <div class="col">
                                <div class="card h-100">
                                    <img src="{{ asset('storage/images/gallery/' . $gallery->image) }}" class="card-img-top" alt="Gallery">
                                    <div class="card-body p-2 text-center">
                                        <p class="small mb-2">{{ $gallery->caption ?? '-' }}</p>
                                        <form action="{{ route('company-profile.gallery.destroy', $gallery->id) }}" method="POST" id="delete-gallery-{{ $gallery->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <a href="#" class="btn btn-danger btn-sm btn-delete" data-confirm="Hapus gambar ini?">Hapus</a>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Testimony Section -->
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">Testimoni Pelanggan</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('company-profile.testimony.store') }}" enctype="multipart/form-data" class="mb-4">
                        @csrf
                        <div class="row align-items-start">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Nama Pelanggan</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Foto/Avatar (Opsional)</label>
                                    <input type="file" name="avatar" class="form-control" accept="image/*">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Testimoni</label>
                                    <textarea name="content" class="form-control" rows="4" required></textarea>
                                </div>
                            </div>
                            <div class="col-md-2 mt-4">
                                <button type="submit" class="btn btn-primary w-100">Tambah</button>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Pelanggan</th>
                                    <th>Testimoni</th>
                                    <th class="w-1">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($testimonies as $testimony)
                                <tr>
                                    <td>
                                        <div class="d-flex py-1 align-items-center">
                                            @if($testimony->avatar)
                                                <span class="avatar me-2" style="background-image: url({{ asset('storage/images/avatar/' . $testimony->avatar) }})"></span>
                                            @else
                                                <span class="avatar me-2">{{ substr($testimony->name, 0, 2) }}</span>
                                            @endif
                                            <div class="flex-fill">
                                                <div class="font-weight-medium">{{ $testimony->name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $testimony->content }}</td>
                                    <td>
                                        <form action="{{ route('company-profile.testimony.destroy', $testimony->id) }}" method="POST" id="delete-testimony-{{ $testimony->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <a href="#" class="btn btn-danger btn-sm btn-delete" data-confirm="Hapus testimoni ini?">Hapus</a>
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
    </div>
</div>
@endsection

@section('script')
<script>
    $(document).ready(function() {
        $('.btn-delete').on('click', function(e) {
            e.preventDefault();
            var form = $(this).closest('form');
            var message = $(this).data('confirm') || 'Apakah Anda yakin ingin menghapus data ini?';
            
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.value) {
                    form.submit();
                }
            });
        });
    });
</script>
@endsection
