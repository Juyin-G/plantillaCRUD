@include('layouts.app')
<div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-lg mt-12 border border-gray-200">
    <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">➕ Crear Desarrollador</h2>

    <form action="{{ route('desarrolladores.store') }}" method="POST" class="space-y-4">
        @csrf

        <!-- Nombre -->
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Nombre:</label>
            <input type="text" name="nombre" value="{{ old('nombre') }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-400 focus:outline-none"
                   placeholder="Ingrese el nombre del desarrollador" required>
        </div>

        <!-- País -->
        <div>
            <label class="block text-gray-700 font-semibold mb-1">País:</label>
            <input type="text" name="pais" value="{{ old('pais') }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-400 focus:outline-none"
                   placeholder="Ingrese el país" required>
        </div>

        <!-- Botón Guardar -->
        <button type="submit"
                class="w-full bg-green-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-green-700 transition-all duration-200 shadow-md">
            Guardar
        </button>
    </form>
</div>
