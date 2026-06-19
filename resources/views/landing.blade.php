@extends('layouts.landing')

@section('title', $profile->name . ($profile->tagline ? ' | ' . $profile->tagline : ''))
@section('meta_description', Str::limit($profile->description, 150))
@section('seo')
    <link rel="canonical" href="{{ url()->current() }}">
    @if(isset($profile) && $profile->hero_image)
    <meta property="og:image" content="{{ asset('storage/images/'.$profile->hero_image) }}">
    @endif
@endsection

@section('content')
    <header class="bg-wave" id="home">
          <div class="container hero py-4 position-relative">
              <div class="row">
                  <div class="col-md-5 py-md-5 text-center text-md-start mb-3">
                      <h1 class="mt-md-3 mb-3 display-5 font-weight-bold" style="color: #00bf63;">{{ $profile->name ?? 'UbarPay' }}</h1>
                      @if(isset($profile) && $profile->tagline)
                          <h4 class="text-secondary mb-3">{{ $profile->tagline }}</h4>
                      @endif
                      <p class="lh-lg" style="font-size: large;">{{ $profile->description ?? 'Kelola Apotek Jadi Mudah,Pelayanan Apotek Maksimal, Bisnis Apotek Makin Tumbuh.' }}</p>
                      @if(isset($profile) && $profile->whatsapp_number)
                          <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $profile->whatsapp_number) }}" target="_blank" class="btn btn-success btn-lg mt-3 rounded-pill shadow-sm">
                              <i class="bi bi-whatsapp me-2"></i> Hubungi via WhatsApp
                          </a>
                      @endif
                  </div>
                  <div class="col-md-5 ms-auto">
                      @if(isset($profile) && $profile->hero_image)
                          <img src="{{ asset('storage/images/' . $profile->hero_image) }}" alt="Hero" class="img-fluid rounded shadow-sm">
                      @else
                          <img src="{{ url('assets/img/landing/rbac-hero.png') }}" alt="Hero" class="img-fluid">
                      @endif
                  </div>
              </div>
          </div>
    </header>

    <section class="py-4" id="service">
        <div class="container">
            <h2 class="mb-4 display-6 font-weight-bold section-title">Layanan Kami</h2>
            <div class="row justify-content-center">
                <div class="col-md-3 mb-4">
                    <div class="card h-100 mx-3">
                        <div class="card-body text-center py-4 px-4">
                            <img src="{{ url('assets/img/service/mobile.svg') }}" alt="" class="w-50 mb-2">
                            <h3>Akses Kapanpun & Dimanapun</h3>
                            <p class="text-muted">Gunakan perangkat smarphone atau tablet untuk penggunaan harian atau hanya untuk monitor.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card h-100 mx-3">
                        <div class="card-body text-center py-4 px-4">
                            <img src="{{ url('assets/img/service/video.svg') }}" alt="" class="w-50 mb-2">
                            <h3>Sistem Penjualan & Pelayanan Terintegrasi</h3>
                            <p class="text-muted">Layani pelanggan melalui multi-channel: offline, online marketplace, whatsapp, atau web apotek online milik Anda sendiri.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card h-100 mx-3">
                        <div class="card-body text-center py-4 px-4">
                            <img src="{{ url('assets/img/service/backup_data.svg') }}" alt="" class="w-50 mb-2">
                            <h3>Dukungan Perangkat Sangat Luas</h3>
                            <p class="text-muted">Aplikasi web dapat diakses dari perangkat apapun yang Anda punya. Komputer, laptop, tablet, smartphone, dll.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card h-100 mx-3">
                        <div class="card-body text-center py-4 px-4">
                            <img src="{{ url('assets/img/service/ticket.svg') }}" alt="" class="w-50 mb-2">
                            <h3>Tim Support Handal Selalu Siap Mambantu</h3>
                            <p class="text-muted">UbarPay adalah mitra bisnis Anda. Hubungi kami kapanpun Anda merasa kesulitan. Membuatnya mudah adalah keahlian kami.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if(isset($featured_obats) && count($featured_obats) > 0)
    <section class="py-5" id="products">
        <div class="container">
            <h2 class="mb-4 display-6 font-weight-bold section-title text-center">Produk Unggulan</h2>
            <div class="row justify-content-center">
                @foreach($featured_obats as $obat)
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm border-0 rounded-4">
                        <div class="card-body text-center py-4 px-4">
                            <h4 class="mb-2">{{ $obat->nama }}</h4>
                            <p class="text-muted small mb-2">{{ $obat->kategori->nama ?? 'Umum' }}</p>
                            @if($obat->deskripsi)
                                <p class="text-muted small">{{ Str::limit($obat->deskripsi, 60) }}</p>
                            @endif
                            <div class="mt-auto">
                                <h5 class="text-success mb-0">Rp {{ number_format($obat->harga_jual, 0, ',', '.') }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <section class="py-4 bg-light" id="gallery">
        <div class="container">
            <h2 class="mb-4 display-6 font-weight-bold section-title text-center">Galeri Kami</h2>
            <div id="galleryCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @forelse($galleries->chunk(3) as $chunkIndex => $chunk)
                        <div class="carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
                            <div class="row g-2 px-md-5">
                                @foreach($chunk as $gallery)
                                    <div class="col-md-4">
                                        <div class="card h-100 border-0 rounded-4 overflow-hidden shadow-sm" style="transition: transform 0.3s;">
                                            <div class="position-relative">
                                                <img src="{{ asset('storage/images/gallery/' . $gallery->image) }}" class="card-img-top" alt="Gallery" style="height: 180px; object-fit: cover;">
                                                @if($gallery->caption)
                                                    <div class="position-absolute bottom-0 start-0 end-0 p-2 text-white text-center" style="background: rgba(0,0,0,0.5); font-size: 0.75rem; backdrop-filter: blur(2px);">
                                                        {{ $gallery->caption }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div class="carousel-item active text-center text-muted py-4">
                            <p>Belum ada foto galeri.</p>
                        </div>
                    @endforelse
                </div>
                @if($galleries->count() > 3)
                    <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel" data-bs-slide="prev" style="width: 35px; height: 35px; background: #00bf63; border-radius: 50%; top: 50%; transform: translateY(-50%); left: 10px; border: none; opacity: 0.8;">
                        <span class="carousel-control-prev-icon" aria-hidden="true" style="width: 15px;"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel" data-bs-slide="next" style="width: 35px; height: 35px; background: #00bf63; border-radius: 50%; top: 50%; transform: translateY(-50%); right: 10px; border: none; opacity: 0.8;">
                        <span class="carousel-control-next-icon" aria-hidden="true" style="width: 15px;"></span>
                    </button>
                @endif
            </div>
        </div>
    </section>

    <section class="py-5" id="testimony">
        <div class="container">
            <h2 class="mb-4 display-6 font-weight-bold section-title text-center">Testimoni Pelanggan</h2>
            <div id="testimonyCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @forelse($testimonies->chunk(3) as $chunkIndex => $chunk)
                        <div class="carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
                            <div class="row justify-content-center g-2 px-md-5">
                                @foreach($chunk as $testimony)
                                    <div class="col-md-4">
                                        <div class="card h-100 border-0 rounded-4 text-center p-2 shadow-sm">
                                            <div class="card-body py-3">
                                                @if($testimony->avatar)
                                                    <img src="{{ asset('storage/images/avatar/' . $testimony->avatar) }}" alt="{{ $testimony->name }}" class="rounded-circle mb-2 shadow-sm" width="50" height="50" style="object-fit: cover;">
                                                @else
                                                    <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-2 shadow-sm" style="width: 50px; height: 50px; font-size: 1rem;">
                                                        {{ strtoupper(substr($testimony->name, 0, 1)) }}
                                                    </div>
                                                @endif
                                                <h6 class="font-weight-bold mb-1" style="font-size: 0.9rem;">{{ $testimony->name }}</h6>
                                                <p class="text-muted mb-0" style="font-style: italic; font-size: 0.8rem;">"{{ Str::limit($testimony->content, 80) }}"</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div class="carousel-item active text-center text-muted py-4">
                            <p>Belum ada testimoni.</p>
                        </div>
                    @endforelse
                </div>
                @if($testimonies->count() > 3)
                    <button class="carousel-control-prev" type="button" data-bs-target="#testimonyCarousel" data-bs-slide="prev" style="width: 35px; height: 35px; background: #00bf63; border-radius: 50%; top: 50%; transform: translateY(-50%); left: 10px; border: none; opacity: 0.8;">
                        <span class="carousel-control-prev-icon" aria-hidden="true" style="width: 15px;"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#testimonyCarousel" data-bs-slide="next" style="width: 35px; height: 35px; background: #00bf63; border-radius: 50%; top: 50%; transform: translateY(-50%); right: 10px; border: none; opacity: 0.8;">
                        <span class="carousel-control-next-icon" aria-hidden="true" style="width: 15px;"></span>
                    </button>
                @endif
            </div>
        </div>
    </section>

    <section class="py-4 bg-light" id="maps">
        <div class="container">
            <h2 class="mb-4 display-6 font-weight-bold section-title text-center">Lokasi Apotek</h2>
            <div class="card shadow-sm border-0" style="border-radius: 30px; overflow: hidden;">
                <div class="card-body p-0" style="height: 400px;">
                    @if(isset($profile) && $profile->map_embed)
                        <div class="w-100 h-100">
                            {!! preg_replace('/width="[^"]+"/', 'width="100%"', preg_replace('/height="[^"]+"/', 'height="100%"', $profile->map_embed)) !!}
                        </div>
                    @else
                        <div class="d-flex align-items-center justify-content-center h-100 bg-white text-muted">
                            <p>Peta lokasi belum diatur.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="py-4" id="help">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <div class="me-5">
                        <img src="{{ url('assets/img/help-illustration.jpg') }}" alt="" class="w-100">
                    </div>
                </div>
                <div class="col-md-4">
                    <h2 class="mt-5 mb-4 display-6 font-weight-bold section-title">Hubungi Kami</h2>
                    <p>Jangan ragu untuk menghubungi kami melalui kontak di bawah ini.</p>
                    <h4>Informasi Kontak</h4>
                    <p>
                        @if(isset($profile) && $profile->address)
                        <i class="bi bi-geo-alt text-success me-2"></i> {{ $profile->address }} <br>
                        @endif
                        <i class="bi bi-telephone text-success me-2"></i> {{ $profile->phone ?? '(022) 6667777' }} <br>
                        <i class="bi bi-envelope text-success me-2"></i> {{ $profile->email ?? 'admin@UbarPay.com' }}
                    </p>
                    @if(isset($profile) && $profile->operating_hours)
                    <div class="mt-3">
                        <h5 class="mb-2"><i class="bi bi-clock text-success me-2"></i> Jam Operasional</h5>
                        <p class="text-muted">{!! nl2br(e($profile->operating_hours)) !!}</p>
                    </div>
                    @endif
                    <div class="mt-4">
                        @if(isset($profile) && $profile->whatsapp_number)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $profile->whatsapp_number) }}" target="_blank" class="text-success me-3 fs-3"><i class="bi bi-whatsapp"></i></a>
                        @endif
                        @if(isset($profile) && $profile->facebook_url)
                            <a href="{{ $profile->facebook_url }}" target="_blank" class="text-primary me-3 fs-3"><i class="bi bi-facebook"></i></a>
                        @endif
                        @if(isset($profile) && $profile->instagram_url)
                            <a href="{{ $profile->instagram_url }}" target="_blank" class="text-danger fs-3"><i class="bi bi-instagram"></i></a>
                        @endif
                    </div>
                </div>
                <div class="col-md-4">
                    <h2 class="mt-5 mb-4 display-6 font-weight-bold section-title">Tautan Lainnya</h2>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ url('privacy') }}">
                                <i data-feather="chevron-right" width="16" height="16" class="me-2"></i>
                                Kebijakan Privasi
                            </a>
                            <a class="nav-link active" href="#">
                                <i data-feather="chevron-right" width="16" height="16" class="me-2"></i> 
                                UbarPay
                            </a>
                            <a class="nav-link active" href="#">
                                <i data-feather="chevron-right" width="16" height="16" class="me-2"></i> 
                                Portal 
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection