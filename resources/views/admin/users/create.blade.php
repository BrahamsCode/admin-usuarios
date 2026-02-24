<x-material-layout title="Nuevo Usuario">

  <div class="row justify-content-center">
    <div class="col-lg-7">
      <div class="card">
        <div class="card-header pb-0 d-flex align-items-center gap-3">
          <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary mb-0 px-2 py-1 d-flex align-items-center gap-1">
            <i class="material-icons-round" style="font-size:1rem">arrow_back</i>
            Volver
          </a>
          <h6 class="mb-0">Crear Nuevo Usuario</h6>
        </div>
        <div class="card-body">
          <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label-custom">Nombre completo</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="form-control form-control-custom {{ $errors->has('name') ? 'is-invalid' : '' }}"
                       autofocus>
                @error('name')
                  <div class="text-danger text-xs mt-1">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label-custom">Rol</label>
                <select name="role" class="form-select form-select-custom">
                  <option value="user"  {{ old('role') === 'user'  ? 'selected' : '' }}>Usuario</option>
                  <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrador</option>
                </select>
                @error('role')
                  <div class="text-danger text-xs mt-1">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-12">
                <label class="form-label-custom">Correo electrónico</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="form-control form-control-custom {{ $errors->has('email') ? 'is-invalid' : '' }}">
                @error('email')
                  <div class="text-danger text-xs mt-1">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label-custom">Contraseña</label>
                <input type="password" name="password"
                       class="form-control form-control-custom {{ $errors->has('password') ? 'is-invalid' : '' }}">
                @error('password')
                  <div class="text-danger text-xs mt-1">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label-custom">Confirmar contraseña</label>
                <input type="password" name="password_confirmation"
                       class="form-control form-control-custom">
              </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
              <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary mb-0">Cancelar</a>
              <button type="submit" class="btn bg-gradient-primary mb-0 d-flex align-items-center gap-1">
                <i class="material-icons-round" style="font-size:1.1rem">save</i>
                Crear Usuario
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

</x-material-layout>
