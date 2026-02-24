<x-material-layout title="Administración de Usuarios">

  <div class="row mb-4 align-items-center">
    <div class="col">
      <p class="text-sm text-secondary mb-0">Gestiona todos los usuarios del sistema.</p>
    </div>
    <div class="col-auto">
      <a href="{{ route('admin.users.create') }}" class="btn bg-gradient-primary mb-0 d-flex align-items-center gap-1">
        <i class="material-icons-round" style="font-size:1.1rem">person_add</i>
        Nuevo Usuario
      </a>
    </div>
  </div>

  {{-- Filtros --}}
  <div class="card mb-4">
    <div class="card-body p-3">
      <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-end">
        <div class="col-md-5">
          <label class="form-label-custom">Buscar</label>
          <input type="text" name="search" value="{{ request('search') }}"
                 placeholder="Nombre o correo..."
                 class="form-control form-control-custom">
        </div>
        <div class="col-md-3">
          <label class="form-label-custom">Rol</label>
          <select name="role" class="form-select form-select-custom">
            <option value="">Todos</option>
            <option value="admin" {{ request('role')==='admin' ? 'selected' : '' }}>Admin</option>
            <option value="user"  {{ request('role')==='user'  ? 'selected' : '' }}>Usuario</option>
          </select>
        </div>
        <div class="col-auto d-flex gap-2">
          <button type="submit" class="btn bg-gradient-dark btn-sm mb-0 d-flex align-items-center gap-1">
            <i class="material-icons-round" style="font-size:1rem">search</i>
            Filtrar
          </button>
          <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm mb-0">
            Limpiar
          </a>
        </div>
      </form>
    </div>
  </div>

  {{-- Tabla de usuarios --}}
  <div class="card">
    <div class="card-header pb-0 d-flex justify-content-between align-items-center">
      <h6 class="mb-0">Listado de Usuarios</h6>
      <span class="text-sm text-secondary">{{ $users->total() }} en total</span>
    </div>
    <div class="card-body px-0 pt-0 pb-2">
      <div class="table-responsive p-0">
        <table class="table align-items-center mb-0">
          <thead>
            <tr>
              <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">#</th>
              <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Usuario</th>
              <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Rol</th>
              <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Registro</th>
              <th class="text-secondary opacity-7"></th>
            </tr>
          </thead>
          <tbody>
            @forelse($users as $user)
            <tr>
              <td class="ps-4">
                <p class="text-xs text-secondary mb-0">{{ $user->id }}</p>
              </td>
              <td>
                <div class="d-flex px-3 py-1">
                  <div class="avatar avatar-sm me-3 bg-gradient-primary d-flex align-items-center justify-content-center border-radius-md text-white font-weight-bold" style="font-size:.8rem">
                    {{ strtoupper(substr($user->name,0,1)) }}
                  </div>
                  <div class="d-flex flex-column justify-content-center">
                    <h6 class="mb-0 text-sm">{{ $user->name }}</h6>
                    <p class="text-xs text-secondary mb-0">{{ $user->email }}</p>
                  </div>
                </div>
              </td>
              <td class="align-middle text-center text-sm">
                @if($user->role === 'admin')
                  <span class="badge badge-sm badge-role-admin text-white px-3">Admin</span>
                @else
                  <span class="badge badge-sm badge-role-user text-white px-3">Usuario</span>
                @endif
              </td>
              <td class="align-middle text-center">
                <span class="text-secondary text-xs font-weight-bold">{{ $user->created_at->format('d/m/Y') }}</span>
              </td>
              <td class="align-middle pe-3">
                <div class="d-flex justify-content-end align-items-center gap-2">
                  <a href="{{ route('admin.users.edit', $user) }}"
                     class="btn btn-link text-warning p-0 mb-0 d-flex align-items-center" title="Editar">
                    <i class="material-icons-round">edit</i>
                  </a>
                  @if($user->id !== auth()->id())
                  <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                        onsubmit="return confirm('¿Eliminar a {{ addslashes($user->name) }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-link text-danger p-0 mb-0 d-flex align-items-center" title="Eliminar">
                      <i class="material-icons-round">delete</i>
                    </button>
                  </form>
                  @endif
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="text-center py-5 text-secondary">
                <i class="material-icons-round d-block mb-2" style="font-size:2.5rem">search_off</i>
                No se encontraron usuarios.
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if($users->hasPages())
      <div class="px-4 pt-3 pb-1">
        {{ $users->links() }}
      </div>
      @endif
    </div>
  </div>

</x-material-layout>
