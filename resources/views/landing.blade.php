@extends('layouts.landing')

@section('content')
    <header class="bg-wave" id="home">
          <div class="container hero py-4 position-relative">
              <div class="row">
                  <div class="col-md-5 py-md-5 text-center text-md-start mb-3">
                      <h1 class="mt-md-3 mb-3 display-5 font-weight-bold" style="color: #00bf63;">{{ $profile->name ?? 'UbarPay' }}</h1>
                      <p class="lh-lg" style="font-size: large;">{{ $profile->description ?? 'Kelola Apotek Jadi Mudah,Pelayanan Apotek Maksimal, Bisnis Apotek Makin Tumbuh.' }}</p>
                      <a href="{{ route('login') }}" title="" class="btn btn-primary mt-3 py-md-3 px-md-4 rounded-pill">
                          Mulai Sekarang
                          <i data-feather="arrow-right" width="16" height="16" class="ms-2"></i>
                      </a>
                      <a href="#service" title="" class="btn btn-outline-primary mt-3 ms-2 py-md-3 px-md-4 rounded-pill">Agendakan Demo</a>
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
                    <p>Dapatkan bantuan kami jika kalian ingin mengatur peran, izin, dan keamanan sistem dari mana saja dengan menghubungi melalui <b>Tiket Bantuan</b>.</p>
                    <h4>Informasi Kontak </h4>
                    <p>
                        @if(isset($profile) && $profile->address)
                        Alamat: {{ $profile->address }} <br>
                        @endif
                        Telpon : {{ $profile->phone ?? '(022) 6667777 / (022) 6667777' }} <br>
                        Email : {{ $profile->email ?? 'admin@UbarPay.com' }}
                    </p>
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