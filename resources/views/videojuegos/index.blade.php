@extends('layouts.app')

@section('content')

<!-- Alpine.js -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<div class="container mx-auto px-12 mt-10"> {{-- Márgenes laterales de ~3rem --}}

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Lista de Videojuegos</h1>
        {{-- Botón Crear --}}
        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow"
                x-data=""
                @click="$dispatch('open-create-modal')">
            ➕ Crear Videojuego
        </button>
    </div>

    {{-- Componente Crear --}}
    <x-videojuegos.create :desarrolladores="$desarrolladores" />

    {{-- Mensaje de éxito --}}
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabla responsive con scroll horizontal --}}
    <div class="overflow-x-auto rounded-lg shadow border">
        <table class="min-w-full divide-y divide-gray-200 bg-white">
            <thead class="bg-gray-900">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Título</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Plataforma</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase w-24">Precio</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase w-24">Stock</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase">Desarrollador</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-white uppercase w-24">Imagen</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-white uppercase w-36">Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @foreach($videojuegos as $videojuego)
                <tr class="hover:bg-gray-50 transition duration-150">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $videojuego->titulo }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $videojuego->plataforma }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($videojuego->precio, 2) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $videojuego->stock }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $videojuego->desarrollador->nombre ?? 'Sin desarrollador' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        @if($videojuego->imagen)
                            <img src="{{ asset('storage/' . $videojuego->imagen) }}" alt="Imagen" class="w-16 h-16 object-cover mx-auto rounded">
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap flex justify-center gap-2">
                        {{-- Componente Editar --}}
                        <x-videojuegos.edit :videojuego="$videojuego" :desarrolladores="$desarrolladores"/>
                        {{-- Botón Eliminar --}}
                        <form action="{{ route('videojuegos.destroy', $videojuego->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-600 hover:bg-red-700 text-white px-2 py-1 rounded text-sm"
                                    onclick="return confirm('¿Seguro de eliminar?')">
                                🗑 Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
