@extends('dralf.layouts.base')

@section('title', 'Prueba')

@section('content')
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Prueba</h2>
            <a class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow" href="{{ route('pruebas.create') }}">Crear</a>
        </div>

        @if ($prueba != NULL)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Número Lote</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Producto</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha Prod.</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha Venc.</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($prueba as $p)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $p->lote->numero_lote }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $p->lote->producto->nombre_producto }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ date('d-m-Y', strtotime($p->lote->fecha_produccion_lote)) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ date('d-m-Y', strtotime($p->lote->fecha_vencimiento_lote)) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="flex justify-center gap-2">
                                        <a class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm" href="{{ route('pruebas.show', ['prueba' => $p->id]) }}">Ver</a>
                                        <a class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm" href="{{ route('pruebas.edit', ['prueba' => $p->id]) }}">Editar</a>
                                        <form action="{{ route('pruebas.destroy', ['prueba' => $p->id]) }}" method="POST">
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
                {!! $prueba->render() !!}
            </div>
        @else
            <div class="bg-white rounded-lg shadow p-8 text-center">
                <p class="text-gray-500">No se encontraron registros</p>
            </div>
        @endif
    </div>
@endsection
