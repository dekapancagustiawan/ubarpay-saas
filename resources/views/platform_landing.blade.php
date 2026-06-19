@extends('layouts.landing')

@section('title', 'UbarPay Platform')

@section('content')
    <header class="bg-wave" id="home">
          <div class="container hero py-4 position-relative">
              <div class="row align-items-center">
                  <div class="col-md-6 py-md-5 text-center text-md-start mb-3">
                      <h1 class="mt-md-3 mb-3 display-4 font-weight-bold" style="color: #00bf63;">Selamat Datang di UbarPay</h1>
                      <p class="lh-lg text-secondary" style="font-size: 1.2rem;">
                          Kelola Apotek Jadi Mudah, Pelayanan Apotek Maksimal, Bisnis Apotek Makin Tumbuh.
                          Satu platform cerdas untuk semua kebutuhan manajemen apotek Anda.
                      </p>
                      <div class="mt-4">
                          <a href="{{ route('login') }}" class="btn btn-success btn-lg rounded-pill shadow-sm px-4 py-2 me-2">
                              <i class="bi bi-box-arrow-in-right me-2"></i> Masuk ke Sistem
                          </a>
                          <a href="{{ route('google.login') }}" class="btn btn-outline-danger btn-lg rounded-pill shadow-sm px-4 py-2">
                              <i class="bi bi-google me-2"></i> Daftar / Masuk dengan Google
                          </a>
                      </div>
                  </div>
                  <div class="col-md-6 text-center">
                      <img src="{{ url('assets/img/landing/rbac-hero.png') }}" alt="Hero UbarPay" class="img-fluid rounded" style="max-height: 400px; object-fit: contain;">
                  </div>
              </div>
          </div>
    </header>

    <section class="py-5 bg-light" id="features">
        <div class="container text-center">
            <h2 class="mb-5 display-6 font-weight-bold section-title">Platform Cerdas Untuk Apotek Modern</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                        <i class="bi bi-shop text-success display-4 mb-3"></i>
                        <h4>Multi Apotek</h4>
                        <p class="text-muted">Kelola banyak cabang apotek dalam satu akun terpusat dengan mudah dan aman.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                        <i class="bi bi-shield-check text-success display-4 mb-3"></i>
                        <h4>Keamanan Data</h4>
                        <p class="text-muted">Infrastruktur cloud yang aman dengan Role Based Access Control untuk menjaga kerahasiaan data.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                        <i class="bi bi-globe text-success display-4 mb-3"></i>
                        <h4>Digital Presence</h4>
                        <p class="text-muted">Setiap apotek otomatis mendapatkan landing page publik untuk menjangkau pelanggan lebih luas.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
