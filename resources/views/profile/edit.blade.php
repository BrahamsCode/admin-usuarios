<x-material-layout title="Mi Perfil">

  <div class="row">

    {{-- Card lateral: avatar + info --}}
    <div class="col-lg-4 mb-4">
      <div class="card h-100">
        <div class="card-body text-center pt-5">
          <div class="avatar mx-auto mb-3 bg-gradient-primary d-flex align-items-center justify-content-center border-radius-lg text-white font-weight-bold"
               style="width:80px;height:80px;font-size:2rem">
            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
          </div>
          <h5 class="font-weight-bolder mb-0">{{ Auth::user()->name }}</h5>
          <p class="text-sm text-secondary mb-2">{{ Auth::user()->email }}</p>
          @if(Auth::user()->isAdmin())
            <span class="badge badge-role-admin text-white px-3">Administrador</span>
          @else
            <span class="badge badge-role-user text-white px-3">Usuario</span>
          @endif

          <hr class="horizontal dark my-4">

          <div class="text-start px-2">
            <p class="text-sm mb-2 d-flex align-items-center gap-2">
              <i class="material-icons-round text-secondary" style="font-size:1.1rem">calendar_today</i>
              <span class="text-secondary">Miembro desde:</span>
              <span class="font-weight-bold">{{ Auth::user()->created_at->format('d/m/Y') }}</span>
            </p>
            <p class="text-sm mb-0 d-flex align-items-center gap-2">
              <i class="material-icons-round text-secondary" style="font-size:1.1rem">verified_user</i>
              <span class="text-secondary">Email verificado:</span>
              <span class="font-weight-bold">{{ Auth::user()->email_verified_at ? 'Sí' : 'No' }}</span>
            </p>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-8">

      {{-- Card: información personal --}}
      <div class="card mb-4">
        <div class="card-header pb-0 d-flex align-items-center gap-2">
          <i class="material-icons-round text-primary">manage_accounts</i>
          <h6 class="mb-0">Información Personal</h6>
        </div>
        <div class="card-body">
          @if (session('status') === 'profile-updated')
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
              <i class="material-icons-round align-middle me-1" style="font-size:1rem">check_circle</i>
              Perfil actualizado correctamente.
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
          @endif

          <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')

            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label-custom">Nombre</label>
                <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}"
                       class="form-control form-control-custom {{ $errors->has('name') ? 'is-invalid' : '' }}"
                       required autofocus>
                @error('name')
                  <div class="text-danger text-xs mt-1">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label-custom">Correo electrónico</label>
                <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                       class="form-control form-control-custom {{ $errors->has('email') ? 'is-invalid' : '' }}"
                       required>
                @error('email')
                  <div class="text-danger text-xs mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="d-flex justify-content-end mt-4">
              <button type="submit" class="btn bg-gradient-primary mb-0 d-flex align-items-center gap-1">
                <i class="material-icons-round" style="font-size:1.1rem">save</i>
                Guardar Cambios
              </button>
            </div>
          </form>
        </div>
      </div>

      {{-- Card: cambiar contraseña --}}
      <div class="card mb-4">
        <div class="card-header pb-0 d-flex align-items-center gap-2">
          <i class="material-icons-round text-info">lock</i>
          <h6 class="mb-0">Cambiar Contraseña</h6>
        </div>
        <div class="card-body">
          @if (session('status') === 'password-updated')
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
              <i class="material-icons-round align-middle me-1" style="font-size:1rem">check_circle</i>
              Contraseña actualizada correctamente.
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
          @endif

          <form method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('PUT')

            <div class="row g-3">
              <div class="col-12">
                <label class="form-label-custom">Contraseña actual</label>
                <input type="password" name="current_password"
                       class="form-control form-control-custom"
                       autocomplete="current-password">
                @error('current_password', 'updatePassword')
                  <div class="text-danger text-xs mt-1">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label-custom">Nueva contraseña</label>
                <input type="password" name="password"
                       class="form-control form-control-custom"
                       autocomplete="new-password">
                @error('password', 'updatePassword')
                  <div class="text-danger text-xs mt-1">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label-custom">Confirmar contraseña</label>
                <input type="password" name="password_confirmation"
                       class="form-control form-control-custom"
                       autocomplete="new-password">
              </div>
            </div>

            <div class="d-flex justify-content-end mt-4">
              <button type="submit" class="btn bg-gradient-info mb-0 d-flex align-items-center gap-1">
                <i class="material-icons-round" style="font-size:1.1rem">lock_reset</i>
                Actualizar Contraseña
              </button>
            </div>
          </form>
        </div>
      </div>

      {{-- Card: zona de peligro --}}
      <div class="card" style="border: 1px solid rgba(244,67,53,.35);">
        <div class="card-header pb-0 d-flex align-items-center gap-2">
          <i class="material-icons-round text-danger">warning</i>
          <h6 class="mb-0 text-danger">Zona de Peligro</h6>
        </div>
        <div class="card-body">
          <p class="text-sm text-secondary mb-3">
            Una vez que elimines tu cuenta, todos los datos serán borrados permanentemente. Esta acción no se puede deshacer.
          </p>
          <button type="button" class="btn bg-gradient-danger mb-0 d-flex align-items-center gap-1"
                  data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
            <i class="material-icons-round" style="font-size:1.1rem">delete_forever</i>
            Eliminar mi cuenta
          </button>
        </div>
      </div>

    </div>
  </div>

  {{-- Modal confirmación --}}
  <div class="modal fade" id="deleteAccountModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title d-flex align-items-center gap-2">
            <i class="material-icons-round text-danger">warning</i>
            Eliminar Cuenta
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST" action="{{ route('profile.destroy') }}">
          @csrf
          @method('DELETE')
          <div class="modal-body">
            <p class="text-sm text-secondary">
              ¿Estás seguro? Esta acción es <strong>irreversible</strong>.
            </p>
            <label class="form-label-custom mt-2">Ingresa tu contraseña para confirmar</label>
            <input type="password" name="password"
                   class="form-control form-control-custom" required>
            @error('password', 'userDeletion')
              <div class="text-danger text-xs mt-1">{{ $message }}</div>
            @enderror
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary mb-0" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn bg-gradient-danger mb-0">Sí, eliminar cuenta</button>
          </div>
        </form>
      </div>
    </div>
  </div>

</x-material-layout>
