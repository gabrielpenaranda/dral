@extends('dralf.layouts.base')

@section('title', 'Prueba Anticoagulante')

@section('content')
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Prueba Anticoagulante</h2>
            <a class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow" href="{{ route('pruebaanticoagulantes.create') }}">Crear</a>
        </div>

        @if ($pruebaanticoagulantes != NULL)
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
                        @foreach ($pruebaanticoagulantes as $p)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $p->lotes->numero }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $p->lotes->productos->nombre }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ date('d-m-Y', strtotime($p->lotes->fecha_produccion)) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ date('d-m-Y', strtotime($p->lotes->fecha_vencimiento)) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="flex justify-center gap-2">
                                        <a class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm" href="{{ route('pruebaanticoagulantes.show', ['pruebaanticoagulantes' => $p->id]) }}">Ver</a>
                                        @if (!$p->lotes->certificado)
                                            <a class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm" href="{{ route('pruebaanticoagulantes.edit', ['pruebaanticoagulantes' => $p->id]) }}">Editar</a>
                                            <form action="{{ route('pruebaanticoagulantes.destroy', ['pruebaanticoagulantes' => $p->id]) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm confirmation">Eliminar</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {!! $pruebaanticoagulantes->render() !!}
            </div>
        @else
            <div class="bg-white rounded-lg shadow p-8 text-center">
                <p class="text-gray-500">No se encontraron registros</p>
            </div>
        @endif
    </div>
@endsection
