@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8 px-8">
    <h1 class="text-2xl font-bold mb-6 text-center">Lista de Desarrolladores</h1>

    <!-- Botón Crear -->
    <div class="mb-4 text-center">
        <a href="{{ route('desarrolladores.create') }}"
            class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 shadow">
            ➕ Nuevo Desarrollador
        </a>
    </div>

    <!-- Mensaje de éxito -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tabla -->
    <div class="overflow-x-auto shadow-lg rounded-lg">
        <table class="min-w-full divide-y divide-gray-200 bg-white">
            <thead class="bg-gray-900 text-white">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-medium uppercase">Nombre</th>
                    <th class="px-6 py-3 text-left text-sm font-medium uppercase">País</th>
                    <th class="px-6 py-3 text-center text-sm font-medium uppercase w-36">Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @foreach ($desarrolladores as $desarrollador)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-3">{{ $desarrollador->nombre }}</td>
                    <td class="px-6 py-3">{{ $desarrollador->pais }}</td>
                    <td class="px-6 py-4 whitespace-nowrap flex justify-center gap-2">

                        <!-- Editar -->
                        <a href="{{ route('desarrolladores.edit', ['desarrolladore' => $desarrollador->id]) }}"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">
                            ✏ Editar
                        </a>

                        <!-- Eliminar -->
                        <form action="{{ route('desarrolladores.destroy', ['desarrolladore' => $desarrollador->id]) }}" method="POST" onsubmit="return confirm('¿Seguro de eliminar?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-600 hover:bg-red-700 text-white px-2 py-1 rounded text-sm">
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
