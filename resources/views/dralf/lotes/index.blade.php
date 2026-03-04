@extends('dralf.layouts.base')

@section('title', 'Lote')

@section('content')
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Lote</h2>
            <a class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow" href="{{ route('lotes.create') }}">Crear</a>
        </div>

        @if ($lotes != NULL)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Número Lote</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Producto</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deposito</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha Prod.</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha Venc.</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cant. Prod.</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cant. Prueba</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cant. Disp.</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prueba</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($lotes as $l)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $l->numero }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $l->productos->nombre }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $l->depositos->nombre }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $l->fecha_produccion }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $l->fecha_vencimiento }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $l->cantidad_producida }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $l->cantidad_prueba }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $l->cantidad_disponible }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $l->prueba }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @if (!$l->certificado)
                                        <div class="flex justify-center gap-2">
                                            <a class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm" href="{{ route('lotes.edit', ['lotes' => $l->id]) }}">Editar</a>
                                            <a class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm" href="{{ route('lotes.certify', ['lotes' => $l->id]) }}">Certificar</a>
                                            <form action="{{ route('lotes.destroy', ['lotes' => $l->id]) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm confirmation">Eliminar</button>
                                            </form>
                                        </div>
                                    @else
                                        <div class="flex justify-center gap-2">
                                            <a class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm" href="{{ route('lotes.print', ['lotes' => $l->id]) }}">Ver Certificado</a>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {!! $lotes->render() !!}
            </div>
        @else
            <div class="bg-white rounded-lg shadow p-8 text-center">
                <p class="text-gray-500">No se encontraron registros</p>
            </div>
        @endif
    </div>
@endsection
