<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard Sistem Pakar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar shadow-sm navbar-expand-lg bg-light">
        <div class="container-fluid">
          {{-- <a class="navbar-brand ms-2" style="width: 280px;" href="#">Dashboard</a> --}}
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            </ul>
            {{auth()->user()->role}}
            <a href="/logout">
              <img style="width: 30px;" src="https://static.vecteezy.com/system/resources/previews/008/302/515/original/eps10-brown-user-icon-or-logo-in-simple-flat-trendy-modern-style-isolated-on-white-background-free-vector.jpg" alt="">
            </a>
            
          </div>
        </div>
      </nav>
      <div class="d-flex sidebar flex-column flex-shrink-0 p-3 bg-light" style="width: 280px; height: 100vh; position: fixed; top:0;">
        <!-- Logo Section -->
        <div class="sidebar-header text-center mb-4">
          <img src="{{ asset('images/logo1.jpeg') }}" alt="Logo" 
              class="img-fluid mb-2" style="max-width: 100px; border-radius: 50%;">
        </div>
        <ul class="nav nav-pills flex-column mb-auto">
          <li class="nav-item">
            <h5 class="mb-4 text-center">Dashboard</h5>
          </li>
          <li class="nav-item">
            <a href="/dashboard/home" 
              class="nav-link {{ Request::is('dashboard/home') ? '' : 'link-dark' }} {{ auth()->user()->role != 'superadmin' ? 'd-none' : '' }}"
              style="{{ Request::is('dashboard/home') ? 'background-color:#6C5B7B; color:white; border-radius:8px;' : '' }}">
              <i class="bi bi-archive-fill" style="font-size: 1.2rem; background-color:#ffffff ; color:#6C5B7B"></i>
              Home
            </a>
          </li>

          <li class="nav-item">
            <a href="/dashboard/penyakit" 
              class="nav-link {{ Request::is('dashboard/penyakit') ? '' : 'link-dark' }}"
              style="{{ Request::is('dashboard/penyakit') ? 'background-color:#6C5B7B; color:white; border-radius:8px;' : '' }}">
              <i class="bi bi-building-fill-add" style="font-size: 1.2rem; background-color:#ffffff ; color:#6C5B7B"></i>
              Penyakit
            </a>
          </li>

          <li class="nav-item">
            <a href="/dashboard/gejala" 
              class="nav-link {{ Request::is('dashboard/gejala') ? '' : 'link-dark' }}"
              style="{{ Request::is('dashboard/gejala') ? 'background-color:#6C5B7B; color:white; border-radius:8px;' : '' }}">
              <i class="bi bi-clipboard2-pulse-fill" style="font-size: 1.2rem; background-color:#ffffff ; color:#6C5B7B"></i>
              Gejala
            </a>
          </li>

          <li class="nav-item">
            <a href="/dashboard/obat" 
              class="nav-link {{ Request::is('dashboard/obat') ? '' : 'link-dark' }}"
              style="{{ Request::is('dashboard/obat') ? 'background-color:#6C5B7B; color:white; border-radius:8px;' : '' }}">
              <i class="bi bi-capsule" style="font-size: 1.2rem; background-color:#ffffff ; color:#6C5B7B"></i>
              Obat
            </a>
          </li>

          <li class="nav-item">
            <a href="/dashboard/aturan" 
              class="nav-link {{ Request::is('dashboard/aturan') ? '' : 'link-dark' }}"
              style="{{ Request::is('dashboard/aturan') ? 'background-color:#6C5B7B; color:white; border-radius:8px;' : '' }}">
              <i class="bi bi-file-medical-fill" style="font-size: 1.2rem; background-color:#ffffff ; color:#6C5B7B"></i>
              Aturan
            </a>
          </li>

          <li class="nav-item">
            <a href="/dashboard/obat-penyakit" 
              class="nav-link {{ Request::is('dashboard/obat-penyakit') ? '' : 'link-dark' }}"
              style="{{ Request::is('dashboard/obat-penyakit') ? 'background-color:#6C5B7B; color:white; border-radius:8px;' : '' }}">
              <i class="bi bi-capsule-pill" style="font-size: 1.2rem; background-color:#ffffff ; color:#6C5B7B"></i>
              Obat Penyakit
            </a>
          </li>

          <li class="nav-item">
            <a href="/dashboard/report" 
              class="nav-link {{ Request::is('dashboard/report') ? '' : 'link-dark' }}"
              style="{{ Request::is('dashboard/report') ? 'background-color:#6C5B7B; color:white; border-radius:8px;' : '' }}">
              <i class="bi bi-bar-chart-fill" style="font-size: 1.2rem; background-color:#ffffff ; color:#6C5B7B"></i>
              Data Report
            </a>
          </li>

          <li class="nav-item">
            <a href="/dashboard/user" 
              class="nav-link {{ Request::is('dashboard/user') ? '' : 'link-dark' }} {{ auth()->user()->role != 'superadmin' ? 'd-none' : '' }}"
              style="{{ Request::is('dashboard/user') ? 'background-color:#6C5B7B; color:white; border-radius:8px;' : '' }}">
              <i class="bi bi-person-circle" style="font-size: 1.2rem; background-color:#ffffff ; color:#6C5B7B"></i>
              Data User
            </a>
          </li>

          <li class="nav-item">
            <a href="/dashboard/admin" 
              class="nav-link {{ Request::is('dashboard/admin') ? '' : 'link-dark' }} {{ auth()->user()->role != 'superadmin' ? 'd-none' : '' }}"
              style="{{ Request::is('dashboard/admin') ? 'background-color:#6C5B7B; color:white; border-radius:8px;' : '' }}">
              <i class="bi bi-person-badge-fill" style="font-size: 1.2rem; background-color:#ffffff ; color:#6C5B7B ;"></i>
              Data Admin
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('dashboard.contact.index') }}" 
              class="nav-link {{ Request::is('dashboard/contact') ? '' : 'link-dark' }} {{ auth()->user()->role != 'superadmin' ? 'd-none' : '' }}"
              style="{{ Request::is('dashboard/contact') ? 'background-color:#6C5B7B; color:white; border-radius:8px;' : '' }}">
                <i class="bi bi-envelope-fill" style="font-size: 1.2rem; background-color:#ffffff ; color:#6C5B7B ;"></i>
                Ulasan 
            </a>
          </li>

        </ul>
      </div>

    <div class="content">
        <div class="container">
            @yield('content')
        </div>
    </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.3.4/axios.min.js" integrity="sha512-LUKzDoJKOLqnxGWWIBM4lzRBlxcva2ZTztO8bTcWPmDSpkErWx0bSP4pdsjNH8kiHAUPaT06UXcb+vOEZH+HpQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  @stack('script')
  <script>
    document.querySelector('.navbar-toggler').addEventListener('click',function(){
      document.querySelector('.sidebar').classList.toggle('open-navbar')
    })
  </script>
</body>
</html>