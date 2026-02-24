<x-material-layout title="Dashboard">

  {{-- Stats Cards --}}
  <div class="row mb-4">
    @php
      $totalUsers  = \App\Models\User::count();
      $totalAdmins = \App\Models\User::where('role','admin')->count();
      $totalNormal = \App\Models\User::where('role','user')->count();
      $recent      = \App\Models\User::where('created_at','>=', now()->subDays(7))->count();
    @endphp

    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Total Usuarios</p>
                <h5 class="font-weight-bolder mb-0">{{ $totalUsers }}</h5>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                <i class="material-icons opacity-10 text-white">group</i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Administradores</p>
                <h5 class="font-weight-bolder mb-0">{{ $totalAdmins }}</h5>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-danger shadow text-center border-radius-md">
                <i class="material-icons opacity-10 text-white">admin_panel_settings</i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Usuarios Normales</p>
                <h5 class="font-weight-bolder mb-0">{{ $totalNormal }}</h5>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-success shadow text-center border-radius-md">
                <i class="material-icons opacity-10 text-white">person</i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-sm-6">
      <div class="card">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-8">
              <div class="numbers">
                <p class="text-sm mb-0 text-capitalize font-weight-bold">Nuevos (7 días)</p>
                <h5 class="font-weight-bolder mb-0">{{ $recent }}</h5>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="icon icon-shape bg-gradient-warning shadow text-center border-radius-md">
                <i class="material-icons opacity-10 text-white">person_add</i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Últimos usuarios + Bienvenida --}}
  <div class="row">
    <div class="col-lg-8 mb-4">
      <div class="card">
        <div class="card-header pb-0 d-flex justify-content-between align-items-center">
          <h6 class="mb-0">Últimos Usuarios Registrados</h6>
          @if(Auth::user()->isAdmin())
          <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-primary mb-0">
            Ver todos
          </a>
          @endif
        </div>
        <div class="card-body px-0 pt-0 pb-2">
          <div class="table-responsive p-0">
            <table class="table align-items-center mb-0">
              <thead>
                <tr>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Usuario</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Rol</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Registro</th>
                </tr>
              </thead>
              <tbody>
                @foreach(\App\Models\User::latest()->take(5)->get() as $u)
                <tr>
                  <td>
                    <div class="d-flex px-3 py-1">
                      <div class="avatar avatar-sm me-3 bg-gradient-primary d-flex align-items-center justify-content-center border-radius-md text-white font-weight-bold">
                        {{ strtoupper(substr($u->name,0,1)) }}
                      </div>
                      <div class="d-flex flex-column justify-content-center">
                        <h6 class="mb-0 text-sm">{{ $u->name }}</h6>
                        <p class="text-xs text-secondary mb-0">{{ $u->email }}</p>
                      </div>
                    </div>
                  </td>
                  <td>
                    @if($u->role === 'admin')
                      <span class="badge badge-sm badge-role-admin text-white">Admin</span>
                    @else
                      <span class="badge badge-sm badge-role-user text-white">Usuario</span>
                    @endif
                  </td>
                  <td class="align-middle text-center">
                    <span class="text-secondary text-xs font-weight-bold">{{ $u->created_at->format('d/m/Y') }}</span>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4 mb-4">
      <div class="card h-100">
        <div class="card-header pb-0">
          <h6>Mi Cuenta</h6>
        </div>
        <div class="card-body d-flex flex-column">
          <div class="d-flex align-items-center mb-4">
            <div class="avatar avatar-xl bg-gradient-primary d-flex align-items-center justify-content-center border-radius-lg text-white font-weight-bold me-3" style="width:60px;height:60px;font-size:1.5rem">
              {{ strtoupper(substr(Auth::user()->name,0,1)) }}
            </div>
            <div>
              <h6 class="mb-0">{{ Auth::user()->name }}</h6>
              <p class="text-sm text-secondary mb-1">{{ Auth::user()->email }}</p>
              @if(Auth::user()->isAdmin())
                <span class="badge badge-role-admin text-white">Administrador</span>
              @else
                <span class="badge badge-role-user text-white">Usuario</span>
              @endif
            </div>
          </div>

          <div class="mt-auto d-flex flex-column gap-2">
            <a href="{{ route('profile.edit') }}" class="btn bg-gradient-primary btn-sm w-100">
              <i class="material-icons me-1" style="font-size:.9rem;vertical-align:middle">edit</i>
              Editar Perfil
            </a>
            @if(Auth::user()->isAdmin())
            <a href="{{ route('admin.users.create') }}" class="btn bg-gradient-success btn-sm w-100">
              <i class="material-icons me-1" style="font-size:.9rem;vertical-align:middle">person_add</i>
              Nuevo Usuario
            </a>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>

</x-material-layout>
