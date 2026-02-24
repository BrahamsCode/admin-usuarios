@props(['title' => config('app.name')])

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="icon" type="image/png" href="{{ asset('material-dashboard/img/favicon.png') }}">
  <title>{{ $title }} — {{ config('app.name') }}</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />
  <link href="{{ asset('material-dashboard/css/nucleo-icons.css') }}" rel="stylesheet" />
  <link href="{{ asset('material-dashboard/css/nucleo-svg.css') }}" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons|Material+Icons+Round" rel="stylesheet">
  <link id="pagestyle" href="{{ asset('material-dashboard/css/material-dashboard.min.css') }}" rel="stylesheet" />
  <style>
    body { font-family: 'Inter', sans-serif; }
    .badge-role-admin { background: linear-gradient(195deg, #7928CA, #FF0080); }
    .badge-role-user  { background: linear-gradient(195deg, #17ad37, #98ec2d); }
    .alert-success { background: linear-gradient(195deg,#2dce89,#2dcecc); color:#fff; border:none; }
    .alert-danger  { background: linear-gradient(195deg,#f5365c,#f56036); color:#fff; border:none; }
    .sidenav .avatar { width:36px; height:36px; font-size:.85rem; }
    .table > :not(caption) > * > * { padding: .75rem 1.25rem; }

    /* Inputs estándar con estilo limpio */
    .form-label-custom {
      font-size: .75rem;
      font-weight: 700;
      color: #7b809a;
      text-transform: uppercase;
      letter-spacing: .05em;
      margin-bottom: .35rem;
    }
    .form-control-custom,
    .form-select-custom {
      border: 1px solid #d2d6da;
      border-radius: .5rem;
      padding: .5rem .75rem;
      font-size: .875rem;
      color: #495057;
      background-color: #fff;
      transition: border-color .2s ease, box-shadow .2s ease;
    }
    .form-control-custom:focus,
    .form-select-custom:focus {
      border-color: #e91e63;
      box-shadow: 0 0 0 2px rgba(233,30,99,.15);
      outline: none;
    }
    .form-control-custom.is-invalid,
    .form-select-custom.is-invalid {
      border-color: #f44335;
    }
  </style>
</head>

<body class="bg-gray-200 g-sidenav-show">

  {{-- SIDEBAR --}}
  <aside class="my-3 border-0 sidenav navbar navbar-vertical navbar-expand-xs border-radius-xl fixed-start ms-3 bg-gradient-dark" id="sidenav-main">
    <div class="sidenav-header">
      <i class="top-0 p-3 text-white cursor-pointer fas fa-times opacity-5 position-absolute end-0 d-none d-xl-none" id="iconSidenav"></i>
      <a class="gap-2 m-0 navbar-brand d-flex align-items-center" href="{{ route('dashboard') }}">
        <i class="text-white material-icons-round opacity-10" style="font-size:2.2rem">admin_panel_settings</i>
        <span class="text-white ms-1 font-weight-bold">{{ config('app.name') }}</span>
      </a>
    </div>
    <hr class="mt-0 mb-2 horizontal light">

    <div class="w-auto collapse navbar-collapse max-height-vh-100" id="sidenav-collapse-main">
      <ul class="navbar-nav">

        <li class="nav-item">
          <a class="nav-link text-white {{ request()->routeIs('dashboard') ? 'active bg-gradient-primary' : '' }}"
             href="{{ route('dashboard') }}">
            <div class="text-center text-white me-2 d-flex align-items-center justify-content-center">
              <i class="material-icons-round opacity-10">dashboard</i>
            </div>
            <span class="nav-link-text ms-1">Dashboard</span>
          </a>
        </li>

        @if (Auth::user()->isAdmin())
        <li class="mt-1 nav-item">
          <h6 class="text-xs text-white ps-4 ms-2 text-uppercase font-weight-bolder opacity-6">Gestión</h6>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white {{ request()->routeIs('admin.users.index') || request()->routeIs('admin.users.edit') ? 'active bg-gradient-primary' : '' }}"
             href="{{ route('admin.users.index') }}">
            <div class="text-center text-white me-2 d-flex align-items-center justify-content-center">
              <i class="material-icons-round opacity-10">group</i>
            </div>
            <span class="nav-link-text ms-1">Usuarios</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white {{ request()->routeIs('admin.users.create') ? 'active bg-gradient-primary' : '' }}"
             href="{{ route('admin.users.create') }}">
            <div class="text-center text-white me-2 d-flex align-items-center justify-content-center">
              <i class="material-icons-round opacity-10">person_add</i>
            </div>
            <span class="nav-link-text ms-1">Nuevo Usuario</span>
          </a>
        </li>
        @endif

        <li class="mt-1 nav-item">
          <h6 class="text-xs text-white ps-4 ms-2 text-uppercase font-weight-bolder opacity-6">Cuenta</h6>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white {{ request()->routeIs('profile.*') ? 'active bg-gradient-primary' : '' }}"
             href="{{ route('profile.edit') }}">
            <div class="text-center text-white me-2 d-flex align-items-center justify-content-center">
              <i class="material-icons-round opacity-10">person</i>
            </div>
            <span class="nav-link-text ms-1">Mi Perfil</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="text-white nav-link" href="{{ route('logout') }}"
             onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <div class="text-center text-white me-2 d-flex align-items-center justify-content-center">
              <i class="material-icons-round opacity-10">logout</i>
            </div>
            <span class="nav-link-text ms-1">Cerrar Sesión</span>
          </a>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        </li>

      </ul>
    </div>

    {{-- Info usuario en footer del sidebar --}}
    <div class="bottom-0 sidenav-footer position-absolute w-100">
      <div class="pb-3 mx-3 text-white">
        <div class="gap-2 d-flex align-items-center opacity-7" style="font-size:.8rem">
          <div class="avatar avatar-sm bg-gradient-primary d-flex align-items-center justify-content-center border-radius-md font-weight-bold" style="width:28px;height:28px;font-size:.75rem;flex-shrink:0">
            {{ strtoupper(substr(Auth::user()->name,0,1)) }}
          </div>
          <div class="overflow-hidden">
            <p class="mb-0 text-sm font-weight-bold text-truncate" style="max-width:140px">{{ Auth::user()->name }}</p>
            <p class="mb-0 text-xs opacity-6 text-truncate" style="max-width:140px">{{ Auth::user()->email }}</p>
          </div>
        </div>
      </div>
    </div>
  </aside>

  {{-- MAIN --}}
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">

    {{-- Navbar superior --}}
    <nav class="px-0 mx-4 shadow-none navbar navbar-main navbar-expand-lg border-radius-xl" id="navbarBlur" navbar-scroll="true">
      <div class="px-3 py-1 container-fluid">
        <nav aria-label="breadcrumb">
          <ol class="px-0 pt-1 pb-0 mb-0 bg-transparent breadcrumb me-sm-6 me-5">
            <li class="text-sm breadcrumb-item">
              <a class="opacity-5 text-dark" href="{{ route('dashboard') }}">Admin</a>
            </li>
            <li class="text-sm breadcrumb-item text-dark active">{{ $title }}</li>
          </ol>
          <h6 class="mb-0 font-weight-bolder">{{ $title }}</h6>
        </nav>
        <div class="mt-2 collapse navbar-collapse mt-sm-0 me-md-0 me-sm-4" id="navbar">
          <div class="ms-md-auto pe-md-3 d-flex align-items-center"></div>
          <ul class="navbar-nav justify-content-end">
            <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
              <a href="javascript:;" class="p-0 nav-link text-body" id="iconNavbarSidenav">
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

    {{-- Contenido de la página --}}
    <div class="py-4 container-fluid">

      @if (session('success'))
        <div class="shadow alert alert-success alert-dismissible fade show" role="alert">
          <i class="align-middle material-icons-round me-2" style="font-size:1.1rem">check_circle</i>
          {{ session('success') }}
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
      @endif
      @if (session('error'))
        <div class="shadow alert alert-danger alert-dismissible fade show" role="alert">
          <i class="align-middle material-icons-round me-2" style="font-size:1.1rem">error</i>
          {{ session('error') }}
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
      @endif

      {{ $slot }}

      <footer class="pt-3 footer">
        <div class="container-fluid">
          <div class="row align-items-center justify-content-lg-between">
            <div class="mb-4 col-lg-6 mb-lg-0">
              <div class="text-sm text-center copyright text-muted text-lg-start">
                © {{ date('Y') }} — Administración de Usuarios
              </div>
            </div>
            <div class="col-lg-6">
              <ul class="nav nav-footer justify-content-center justify-content-lg-end">
                <li class="nav-item">
                  <span class="text-sm nav-link text-muted pe-0">
                    Diseño por <a href="https://www.creative-tim.com" class="text-muted font-weight-bold" target="_blank">Creative Tim</a>
                  </span>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </footer>
    </div>
  </main>

  <script src="{{ asset('material-dashboard/js/core/popper.min.js') }}"></script>
  <script src="{{ asset('material-dashboard/js/core/bootstrap.min.js') }}"></script>
  <script src="{{ asset('material-dashboard/js/plugins/perfect-scrollbar.min.js') }}"></script>
  <script src="{{ asset('material-dashboard/js/plugins/smooth-scrollbar.min.js') }}"></script>
  <script src="{{ asset('material-dashboard/js/material-dashboard.min.js') }}"></script>
</body>
</html>
