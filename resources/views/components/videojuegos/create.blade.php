<div x-data="{ open: false }"
     x-show="open"
     @open-create-modal.window="open = true"
     class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <h2 class="text-xl font-bold mb-4">Crear Videojuego</h2>

        <form action="{{ route('videojuegos.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-2">
                <label>Título</label>
                <input type="text" name="titulo" class="w-full border px-2 py-1 rounded" required>
            </div>
            <div class="mb-2">
                <label>Plataforma</label>
                <input type="text" name="plataforma" class="w-full border px-2 py-1 rounded" required>
            </div>
            <div class="mb-2">
                <label>Precio</label>
                <input type="number" name="precio" class="w-full border px-2 py-1 rounded" step="0.01" required>
            </div>
            <div class="mb-2">
                <label>Stock</label>
                <input type="number" name="stock" class="w-full border px-2 py-1 rounded" required>
            </div>
            <div class="mb-2">
                <label>Desarrollador</label>
                <select name="desarrollador_id" class="w-full border px-2 py-1 rounded" required>
                    @foreach($desarrolladores as $desarrollador)
                        <option value="{{ $desarrollador->id }}">{{ $desarrollador->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-2">
                <label>Imagen</label>
                <input type="file" name="imagen" class="w-full border px-2 py-1 rounded">
            </div>
            <div class="flex justify-end gap-2 mt-4">
                <button type="button" @click="open=false" class="bg-gray-500 text-white px-4 py-2 rounded">Cancelar</button>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Crear</button>
            </div>
        </form>
    </div>
</div>
