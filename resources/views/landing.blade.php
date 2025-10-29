@extends('layouts.landing')

@section('content')
    <header class="bg-wave" id="home">
          <div class="container hero py-4 position-relative">
              <div class="row">
                  <div class="col-md-5 py-md-5 text-center text-md-start mb-3">
                      <h1 class="mt-md-3 mb-3 display-5 font-weight-bold" style="color: #00bf63;">Plusplus Pharmacy</h1>
                      <p class="lh-lg" style="font-size: large;">Kelola Apotek Jadi Mudah,Pelayanan Apotek Maksimal, Bisnis Apotek Makin Tumbuh.</p>
                      <a href="{{ route('login') }}" title="" class="btn btn-primary mt-3 py-md-3 px-md-4 rounded-pill">
                          Mulai Sekarang
                          <i data-feather="arrow-right" width="16" height="16" class="ms-2"></i>
                      </a>
                      <a href="#service" title="" class="btn btn-outline-primary mt-3 ms-2 py-md-3 px-md-4 rounded-pill">Agendakan Demo</a>
                  </div>
                  <div class="col-md-5 ms-auto">
                      <img src="{{ url('assets/img/landing/rbac-hero.png') }}" alt="" class="img-fluid">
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
                            <p class="text-muted">Plusplus Pharmacy adalah mitra bisnis Anda. Hubungi kami kapanpun Anda merasa kesulitan. Membuatnya mudah adalah keahlian kami.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="mobile" class="py-4">
        <div class="container">
            <div class="card bg-pattern-overlay" style="border-radius: 30px;">
                <div class="card-body p-0">
                    <div class="row">
                        <div class="col-md-7 p-5">
                            <h2 class="mb-3 display-6 font-weight-bold text-white">Unduh Aplikasi Plusplus Pharmacy</h2>
                            <p class="text-white">Aplikasi Plusplus Pharmacy tersedia untuk perangkat Android dan iOS, dirancang untuk memudahkan kelola/monitor bisnismu di bidang kesehatan dalam satu genggaman.</p>
                            <p class="text-white">Unduh aplikasinya sekarang dengan menekan tombol di bawah ini.</p>
                            <a href="">
                                <img src="{{ url('assets/img/web-gplay.png') }}" alt="" style="height: 60px;">
                            </a>
                            <a href="">
                                <img src="{{ url('assets/img/web-appstore.png') }}" alt="" style="height: 60px;">
                            </a>
                        </div>
                        <div class="col-md-5">
                            <img src="{{ url('assets/img/mobile-illustration.png') }}" alt="" class="w-100">
                        </div>
                    </div>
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
                        Telpon : (022) 6667777 / (022) 6667777 <br>
                        Email : admin@plusplusphamarcy.com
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
                                Plusplus Phamarcy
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