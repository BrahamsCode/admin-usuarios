<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Iniciar Sesión — {{ config('app.name') }}</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />
  <link href="{{ asset('material-dashboard/css/nucleo-icons.css') }}" rel="stylesheet" />
  <link href="{{ asset('material-dashboard/css/nucleo-svg.css') }}" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons|Material+Icons+Round" rel="stylesheet">
  <link href="{{ asset('material-dashboard/css/material-dashboard.min.css') }}" rel="stylesheet" />
  <style>
    body { font-family: 'Inter', sans-serif; min-height: 100vh; }
    .login-bg { background: linear-gradient(195deg, #42424a, #191919); min-height: 100vh; display:flex; align-items:center; justify-content:center; }
    .form-label-custom {
      font-size: .75rem;
      font-weight: 700;
      color: #7b809a;
      text-transform: uppercase;
      letter-spacing: .05em;
      margin-bottom: .35rem;
    }
    .form-control-custom {
      border: 1px solid #d2d6da;
      border-radius: .5rem;
      padding: .5rem .75rem;
      font-size: .875rem;
      color: #495057;
      background-color: #fff;
      transition: border-color .2s ease, box-shadow .2s ease;
    }
    .form-control-custom:focus {
      border-color: #e91e63;
      box-shadow: 0 0 0 2px rgba(233,30,99,.15);
      outline: none;
    }
  </style>
</head>
<body class="bg-gray-200">

  <div class="login-bg">
    <div style="width:100%;max-width:420px;padding:1rem">

      <div class="card card-login shadow-lg">
        <div class="card-header text-center pt-4 pb-2" style="background: linear-gradient(195deg, #42424a, #191919); border-radius: 1rem 1rem 0 0;">
          <div class="mb-3">
            <i class="material-icons-round text-white" style="font-size:3rem">manage_accounts</i>
          </div>
          <h4 class="text-white font-weight-bolder mb-1">{{ config('app.name') }}</h4>
          <p class="text-white opacity-8 text-sm mb-3">Ingresa tus credenciales para continuar</p>
        </div>

        <div class="card-body">
          {{-- Estado de sesión --}}
          @if (session('status'))
            <div class="alert alert-info text-sm mb-3">{{ session('status') }}</div>
          @endif

          <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
              <label class="form-label-custom">Correo electrónico</label>
              <input type="email" name="email" value="{{ old('email') }}"
                     class="form-control form-control-custom" required autofocus autocomplete="username">
              @error('email')
                <div class="text-danger text-xs mt-1">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label class="form-label-custom">Contraseña</label>
              <input type="password" name="password"
                     class="form-control form-control-custom" required autocomplete="current-password">
              @error('password')
                <div class="text-danger text-xs mt-1">{{ $message }}</div>
              @enderror
            </div>

            <div class="form-check form-switch d-flex align-items-center mb-4">
              <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
              <label class="form-check-label mb-0 ms-2 text-sm" for="rememberMe">Recuérdame</label>
            </div>

            <button type="submit" class="btn bg-gradient-dark w-100 mb-3">
              Iniciar Sesión
            </button>

            @if (Route::has('register'))
            <p class="text-sm text-center mb-0">
              ¿No tienes cuenta?
              <a href="{{ route('register') }}" class="text-dark font-weight-bolder">Regístrate</a>
            </p>
            @endif
          </form>
        </div>
      </div>

    </div>
  </div>

  <script src="{{ asset('material-dashboard/js/core/popper.min.js') }}"></script>
  <script src="{{ asset('material-dashboard/js/core/bootstrap.min.js') }}"></script>
  <script src="{{ asset('material-dashboard/js/material-dashboard.min.js') }}"></script>
</body>
</html>
