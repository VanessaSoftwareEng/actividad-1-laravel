<div>
    <div class="section">
        <h4 class="center-align">Gestión de Productos</h4>

        @if (session()->has('message'))
            <div class="card-panel green lighten-4 green-text text-darken-4">
                {{ session('message') }}
            </div>
        @endif

        <button wire:click="create()" class="btn waves-effect waves-light teal">Nuevo Producto</button>
    </div>

    <div class="section">
        <table class="striped highlight responsive-table">
            <thead>
                <tr>
                    <th>Imagen</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td>
                        @if($product->image_path)
                            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="circle" width="50" height="50">
                        @else
                            <i class="material-icons">image</i>
                        @endif
                    </td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->description }}</td>
                    <td>$ {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>
                        <button wire:click="edit({{ $product->id }})" class="btn-small blue waves-effect waves-light">Editar</button>
                        <button wire:click="delete({{ $product->id }})" class="btn-small red waves-effect waves-light" onclick="confirm('¿Estás seguro?') || event.stopImmediatePropagation()">Eliminar</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($isOpen)
    <div class="modal" style="display: block; z-index: 1003; opacity: 1; top: 10%; transform: scaleX(1) scaleY(1);">
        <div class="modal-content">
            <h4>{{ $product_id ? 'Editar Producto' : 'Crear Producto' }}</h4>
            <form wire:submit.prevent="{{ $product_id ? 'update' : 'store' }}">
                <div class="input-field">
                    <input type="text" wire:model="name" id="name" placeholder="Nombre">
                    <label for="name" class="active">Nombre</label>
                    @error('name') <span class="red-text">{{ $message }}</span> @enderror
                </div>
                <div class="input-field">
                    <textarea wire:model="description" id="description" class="materialize-textarea" placeholder="Descripción"></textarea>
                    <label for="description" class="active">Descripción</label>
                    @error('description') <span class="red-text">{{ $message }}</span> @enderror
                </div>
                <div class="input-field">
                    <input type="number" step="0.01" wire:model="price" id="price" placeholder="Precio">
                    <label for="price" class="active">Precio</label>
                    @error('price') <span class="red-text">{{ $message }}</span> @enderror
                </div>

                <div class="file-field input-field">
                    <div class="btn">
                        <span>Imagen</span>
                        <input type="file" wire:model="image">
                    </div>
                    <div class="file-path-wrapper">
                        <input class="file-path validate" type="text" placeholder="Subir imagen">
                    </div>
                    @error('image') <span class="red-text">{{ $message }}</span> @enderror
                </div>
                
                @if ($image)
                    <div class="center-align">
                        <p>Vista previa:</p>
                        <img src="{{ $image->temporaryUrl() }}" width="100">
                    </div>
                @elseif ($current_image)
                    <div class="center-align">
                        <p>Imagen actual:</p>
                        <img src="{{ asset('storage/' . $current_image) }}" width="100">
                    </div>
                @endif
            </form>
        </div>
        <div class="modal-footer">
            <button wire:click="closeModal()" class="modal-close btn-flat">Cancelar</button>
            <button wire:click="{{ $product_id ? 'update()' : 'store()' }}" class="btn waves-effect waves-light teal">Guardar</button>
        </div>
    </div>
    <div class="modal-overlay" style="z-index: 1002; display: block; opacity: 0.5;"></div>
    @endif
</div>
