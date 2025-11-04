<div x-data="{ open: false }">

    <!-- BOTÓN PARA ABRIR MODAL -->
    <button @click="open = true"
        class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded shadow">
        ✏️ Editar
    </button>

    <!-- MODAL -->
    <div x-show="open" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4 overflow-auto">

        <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6">

            <h2 class="text-2xl font-bold text-gray-900 mb-4 text-center">Editar Videojuego</h2>

            <form action="{{ route('videojuegos.update', $videojuego) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Grid 2 columnas -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <!-- Título -->
                    <div class="col-span-2">
                        <label class="block font-semibold mb-1 text-gray-700">Título:</label>
                        <input type="text" name="titulo" value="{{ $videojuego->titulo }}"
                               class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>

                    <!-- Plataforma -->
                    <div>
                        <label class="block font-semibold mb-1 text-gray-700">Plataforma:</label>
                        <input type="text" name="plataforma" value="{{ $videojuego->plataforma }}"
                               class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>

                    <!-- Precio -->
                    <div>
                        <label class="block font-semibold mb-1 text-gray-700">Precio:</label>
                        <input type="number" name="precio" step="0.01" value="{{ $videojuego->precio }}"
                               class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>

                    <!-- Stock -->
                    <div>
                        <label class="block font-semibold mb-1 text-gray-700">Stock:</label>
                        <input type="number" name="stock" value="{{ $videojuego->stock }}"
                               class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>

                    <!-- Desarrollador -->
                    <div class="col-span-2">
                        <label class="block font-semibold mb-1 text-gray-700">Desarrollador:</label>
                        <select name="desarrollador_id"
                                class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            @foreach ($desarrolladores as $dev)
                                <option value="{{ $dev->id }}" {{ $dev->id == $videojuego->desarrollador_id ? 'selected' : '' }}>
                                    {{ $dev->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Imagen actual -->
                    @if($videojuego->imagen)
                    <div class="col-span-2">
                        <label class="block font-semibold mb-1 text-gray-700">Imagen actual:</label>
                        <img src="{{ asset('storage/' . $videojuego->imagen) }}"
                             alt="Imagen" class="w-24 h-24 object-cover rounded mt-2">
                    </div>
                    @endif

                    <!-- Nueva imagen -->
                    <div class="col-span-2">
                        <label class="block font-semibold mb-1 text-gray-700">Nueva imagen:</label>
                        <input type="file" name="imagen"
                               class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <!-- Botones -->
                <div class="mt-4 grid grid-cols-2 gap-4">
                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded w-full transition">
                        Actualizar
                    </button>

                    <button type="button" @click="open = false"
                            class="border border-gray-300 text-gray-700 hover:text-gray-900 px-4 py-2 rounded w-full transition">
                        Cancelar
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
