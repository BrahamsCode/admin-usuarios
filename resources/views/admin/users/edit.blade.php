<x-material-layout title="Editar Usuario">

  <div class="row justify-content-center">
    <div class="col-lg-7">
      <div class="card">
        <div class="gap-3 pb-0 card-header d-flex align-items-center">
          <a href="{{ route('admin.users.index') }}" class="gap-1 px-2 py-1 mb-0 btn btn-sm btn-outline-secondary d-flex align-items-center">
            <i class="material-icons-round" style="font-size:1rem">arrow_back</i>
            Volver
          </a>
          <div>
            <h6 class="mb-0">Editar Usuario</h6>
            <p class="mb-0 text-sm text-secondary">{{ $user->email }}</p>
          </div>
        </div>
        <div class="card-body">
          <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label-custom">Nombre completo</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="form-control form-control-custom {{ $errors->has('name') ? 'is-invalid' : '' }}"
                       autofocus>
                @error('name')
                  <div class="mt-1 text-xs text-danger">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label-custom">Rol</label>
                <select name="role" class="form-select form-select-custom">
                  <option value="user"  {{ old('role', $user->role) === 'user'  ? 'selected' : '' }}>Usuario</option>
                  <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrador</option>
                </select>
                @error('role')
                  <div class="mt-1 text-xs text-danger">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-12">
                <label class="form-label-custom">Correo electrónico</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="form-control form-control-custom {{ $errors->has('email') ? 'is-invalid' : '' }}">
                @error('email')
                  <div class="mt-1 text-xs text-danger">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <hr class="my-4 horizontal dark">
            <p class="gap-1 mb-3 text-sm text-secondary d-flex align-items-center">
              <i class="material-icons-round" style="font-size:1.1rem">lock</i>
              Deja los campos de contraseña vacíos para no modificarla.
            </p>

            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label-custom">Nueva contraseña</label>
                <input type="password" name="password"
                       class="form-control form-control-custom {{ $errors->has('password') ? 'is-invalid' : '' }}">
                @error('password')
                  <div class="mt-1 text-xs text-danger">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label-custom">Confirmar contraseña</label>
                <input type="password" name="password_confirmation"
                       class="form-control form-control-custom">
              </div>
            </div>

            <div class="gap-2 mt-4 d-flex justify-content-end">
              <a href="{{ route('admin.users.index') }}" class="mb-0 btn btn-outline-secondary">Cancelar</a>
              <button type="submit" class="gap-1 mb-0 btn bg-gradient-success d-flex align-items-center">
                <i class="material-icons-round" style="font-size:1.1rem">save</i>
                Guardar Cambios
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

</x-material-layout>
