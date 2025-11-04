<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow mt-8">
    <h2 class="text-xl font-bold mb-4 text-center">Editar Desarrollador</h2>

<form action="{{ route('desarrolladores.update', ['desarrollador' => $desarrollador->id]) }}" method="POST">
        @csrf
        @method('PUT')

        <label class="block font-semibold mb-1">Nombre:</label>
        <input type="text" name="nombre" value="{{ old('nombre', $desarrollador->nombre) }}"
               class="w-full mb-3 border px-2 py-1 rounded" required>

        <label class="block font-semibold mb-1">País:</label>
        <input type="text" name="pais" value="{{ old('pais', $desarrollador->pais) }}"
               class="w-full mb-3 border px-2 py-1 rounded" required>

        <div class="flex gap-2">
            <button type="submit"
                    class="bg-blue-600 text-white px-3 py-2 w-1/2 rounded hover:bg-blue-700">
                Guardar
            </button>

            <a href="{{ route('desarrolladores.index') }}"
               class="bg-gray-300 text-gray-700 px-3 py-2 w-1/2 rounded hover:bg-gray-400 text-center">
                Cancelar
            </a>
        </div>
    </form>
</div>
