<div>
    <div class="section">
        <h4 class="center-align">Gestión de Usuarios</h4>
        
        @if (session()->has('message'))
            <div class="card-panel green lighten-4 green-text text-darken-4">
                {{ session('message') }}
            </div>
        @endif
        @if (session()->has('error'))
            <div class="card-panel red lighten-4 red-text text-darken-4">
                {{ session('error') }}
            </div>
        @endif

        @if(auth()->user()->isAdmin())
            <button wire:click="create()" class="btn waves-effect waves-light teal">Nuevo Usuario</button>
        @else
            <div class="card-panel orange lighten-4 orange-text text-darken-4">
                No tienes permisos de administrador para gestionar usuarios.
            </div>
        @endif
    </div>

    @if(auth()->user()->isAdmin())
    <div class="section">
        <table class="striped highlight responsive-table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role }}</td>
                    <td>
                        <button wire:click="edit({{ $user->id }})" class="btn-small blue waves-effect waves-light">Editar</button>
                        @if($user->id !== auth()->id())
                        <button wire:click="delete({{ $user->id }})" class="btn-small red waves-effect waves-light" onclick="confirm('¿Estás seguro?') || event.stopImmediatePropagation()">Eliminar</button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    @if($isOpen)
    <div class="modal" style="display: block; z-index: 1003; opacity: 1; top: 10%; transform: scaleX(1) scaleY(1);"> 
        <div class="modal-content">
            <h4>{{ $user_id ? 'Editar Usuario' : 'Crear Usuario' }}</h4>
            <form>
                <div class="input-field">
                    <input type="text" wire:model="name" id="name" placeholder="Nombre">
                    <label for="name" class="active">Nombre</label>
                    @error('name') <span class="red-text">{{ $message }}</span> @enderror
                </div>
                <div class="input-field">
                    <input type="email" wire:model="email" id="email" placeholder="Email">
                    <label for="email" class="active">Email</label>
                    @error('email') <span class="red-text">{{ $message }}</span> @enderror
                </div>
                <div class="input-field">
                    <select class="browser-default" wire:model="role">
                        <option value="" disabled selected>Seleccione Rol</option>
                        <option value="user">Usuario</option>
                        <option value="admin">Administrador</option>
                    </select>
                    @error('role') <span class="red-text">{{ $message }}</span> @enderror
                </div>
                <div class="input-field">
                    <input type="password" wire:model="password" id="password" placeholder="Contraseña {{ $user_id ? '(Dejar vacío para mantener)' : '' }}">
                    <label for="password" class="active">Contraseña</label>
                    @error('password') <span class="red-text">{{ $message }}</span> @enderror
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button wire:click="closeModal()" class="modal-close btn-flat">Cancelar</button>
            <button wire:click="{{ $user_id ? 'update()' : 'store()' }}" class="btn waves-effect waves-light teal">Guardar</button>
        </div>
    </div>
    <div class="modal-overlay" style="z-index: 1002; display: block; opacity: 0.5;"></div>
    @endif
</div>
