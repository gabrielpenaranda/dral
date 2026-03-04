@extends('dralf.layouts.base')

@section('title', 'Deposito')

@section('content')
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Deposito</h2>
            <a class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow" href="{{ route('depositos.create') }}">Crear</a>
        </div>

        @if ($depositos != NULL)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deposito</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dirección</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Teléfonos</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ciudad</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Permite Facturar</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($depositos as $c)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $c->nombre }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $c->direccion }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $c->telefono }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $c->ciudades->nombre }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-center">{{ $c->factura == 1 ? 'SI' : 'NO' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="flex justify-center gap-2">
                                        <a class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm" href="{{ route('depositos.edit', ['depositos' => $c->id]) }}">Editar</a>
                                        <form action="{{ route('depositos.destroy', ['depositos' => $c->id]) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm confirmation">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {!! $depositos->render() !!}
            </div>
        @else
            <div class="bg-white rounded-lg shadow p-8 text-center">
                <p class="text-gray-500">No se encontraron registros</p>
            </div>
        @endif
    </div>
@endsection
