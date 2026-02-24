<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="icon" type="image/png" href="{{ asset('material-dashboard/img/favicon.png') }}">
  <title>{{ $title ?? config('app.name') }} — Admin</title>

  {{-- Fonts --}}
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />
  {{-- Nucleo Icons --}}
  <link href="{{ asset('material-dashboard/css/nucleo-icons.css') }}" rel="stylesheet" />
  <link href="{{ asset('material-dashboard/css/nucleo-svg.css') }}" rel="stylesheet" />
  {{-- Font Awesome --}}
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  {{-- Material Icons --}}
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
  {{-- Material Dashboard CSS --}}
  <link id="pagestyle" href="{{ asset('material-dashboard/css/material-dashboard.min.css') }}" rel="stylesheet" />
  <style>
    .sidenav { font-family: 'Inter', sans-serif; }
    .nav-link-text { font-size: .875rem; }
    .badge-role-admin { background: linear-gradient(195deg, #7928CA, #FF0080); }
    .badge-role-user  { background: linear-gradient(195deg, #17ad37, #98ec2d); }
    .alert-success { background: linear-gradient(195deg,#2dce89,#2dcecc); color:#fff; border:none; }
    .alert-danger  { background: linear-gradient(195deg,#f5365c,#f56036); color:#fff; border:none; }
    .table > :not(caption) > * > * { padding: .75rem 1.5rem; }
  </style>
  @stack('styles')
</head>

<body class="g-sidenav-show bg-gray-200">

  {{-- SIDEBAR --}}
  <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 bg-gradient-dark" id="sidenav-main">
    <div class="sidenav-header">
      <i class="fas fa-times p-3 cursor-pointer text-white opacity-5 position-absolute end-0 top-0 d-none d-xl-none" id="iconSidenav"></i>
      <a class="navbar-brand m-0 d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
        <i class="material-icons opacity-10 text-white" style="font-size:1.6rem">manage_accounts</i>
        <span class="ms-1 font-weight-bold text-white" style="font-size:1rem">{{ config('app.name') }}</span>
      </a>
    </div>
    <hr class="horizontal light mt-0 mb-2">

    <div class="collapse navbar-collapse w-auto max-height-vh-100" id="sidenav-collapse-main">
      <ul class="navbar-nav">

        {{-- Dashboard --}}
        <li class="nav-item">
          <a class="nav-link text-white {{ request()->routeIs('dashboard') ? 'active bg-gradient-primary' : '' }}"
             href="{{ route('dashboard') }}">
            <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
              <i class="material-icons opacity-10">dashboard</i>
            </div>
            <span class="nav-link-text ms-1">Dashboard</span>
          </a>
        </li>

        @if (Auth::user()->isAdmin())
        {{-- Usuarios --}}
        <li class="nav-item">
          <a class="nav-link text-white {{ request()->routeIs('admin.*') ? 'active bg-gradient-primary' : '' }}"
             href="{{ route('admin.users.index') }}">
            <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
              <i class="material-icons opacity-10">group</i>
            </div>
            <span class="nav-link-text ms-1">Usuarios</span>
          </a>
        </li>

        {{-- Nuevo Usuario --}}
        <li class="nav-item">
          <a class="nav-link text-white {{ request()->routeIs('admin.users.create') ? 'active bg-gradient-primary' : '' }}"
             href="{{ route('admin.users.create') }}">
            <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
              <i class="material-icons opacity-10">person_add</i>
            </div>
            <span class="nav-link-text ms-1">Nuevo Usuario</span>
          </a>
        </li>
        @endif

        <hr class="horizontal light my-2">

        {{-- Perfil --}}
        <li class="nav-item">
          <a class="nav-link text-white {{ request()->routeIs('profile.*') ? 'active bg-gradient-primary' : '' }}"
             href="{{ route('profile.edit') }}">
            <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
              <i class="material-icons opacity-10">person</i>
            </div>
            <span class="nav-link-text ms-1">Mi Perfil</span>
          </a>
        </li>

        {{-- Cerrar Sesión --}}
        <li class="nav-item">
          <a class="nav-link text-white" href="{{ route('logout') }}"
             onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();">
            <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
              <i class="material-icons opacity-10">logout</i>
            </div>
            <span class="nav-link-text ms-1">Cerrar Sesión</span>
          </a>
          <form id="logout-form-sidebar" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
          </form>
        </li>

      </ul>
    </div>

    {{-- Footer sidebar --}}
    <div class="sidenav-footer position-absolute w-100 bottom-0">
      <div class="mx-3 pb-3">
        <div class="d-flex align-items-center gap-2 text-white opacity-6" style="font-size:.78rem">
          <i class="material-icons" style="font-size:1rem">verified_user</i>
          <span>{{ Auth::user()->name }}</span>
        </div>
        <div class="text-white opacity-4" style="font-size:.72rem; padding-left:1.4rem">
          {{ Auth::user()->email }}
        </div>
      </div>
    </div>
  </aside>

  {{-- MAIN CONTENT --}}
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">

    {{-- TOP NAVBAR --}}
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" navbar-scroll="true">
      <div class="container-fluid py-1 px-3">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
            <li class="breadcrumb-item text-sm">
              <a class="opacity-5 text-dark" href="{{ route('dashboard') }}">Admin</a>
            </li>
            <li class="breadcrumb-item text-sm text-dark active">{{ $title ?? 'Dashboard' }}</li>
          </ol>
          <h6 class="font-weight-bolder mb-0">{{ $title ?? 'Dashboard' }}</h6>
        </nav>

        {{-- Toggler mobile --}}
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
          <div class="ms-md-auto pe-md-3 d-flex align-items-center"></div>
          <ul class="navbar-nav justify-content-end">
            <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                <div class="sidenav-toggler-inner">
                  <i class="sidenav-toggler-line"></i>
                  <i class="sidenav-toggler-line"></i>
                  <i class="sidenav-toggler-line"></i>
                </div>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    {{-- PAGE CONTENT --}}
    <div class="container-fluid py-4">

      {{-- Alertas globales --}}
      @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
          <i class="material-icons me-2 align-middle" style="font-size:1.1rem">check_circle</i>
          {{ session('success') }}
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
      @endif
      @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
          <i class="material-icons me-2 align-middle" style="font-size:1.1rem">error</i>
          {{ session('error') }}
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
      @endif

      {{ $slot }}

      {{-- Footer --}}
      <footer class="footer pt-3">
        <div class="container-fluid">
          <div class="row align-items-center justify-content-lg-between">
            <div class="col-lg-6 mb-lg-0 mb-4">
              <div class="copyright text-center text-sm text-muted text-lg-start">
                © {{ date('Y') }} — Admin de Usuarios
              </div>
            </div>
            <div class="col-lg-6">
              <ul class="nav nav-footer justify-content-center justify-content-lg-end">
                <li class="nav-item">
                  <span class="nav-link text-muted text-sm pe-0">
                    Powered by <a href="https://www.creative-tim.com" class="text-muted font-weight-bold" target="_blank">Creative Tim</a>
                  </span>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </footer>
    </div>
  </main>

  {{-- JS --}}
  <script src="{{ asset('material-dashboard/js/core/popper.min.js') }}"></script>
  <script src="{{ asset('material-dashboard/js/core/bootstrap.min.js') }}"></script>
  <script src="{{ asset('material-dashboard/js/plugins/perfect-scrollbar.min.js') }}"></script>
  <script src="{{ asset('material-dashboard/js/plugins/smooth-scrollbar.min.js') }}"></script>
  <script src="{{ asset('material-dashboard/js/material-dashboard.min.js') }}"></script>
  @stack('scripts')
</body>
</html>
