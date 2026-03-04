<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Registro de Prueba Lisante</h2>
        <a class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow" href="{{ route('pruebalisantes.index') }}">Regresar</a>
    </div>

    @if ($pruebalisantes->exists)
        <form action="{{ route('pruebalisantes.update', ['pruebalisantes' => $pruebalisantes->id]) }}" method="POST">
        @method('PUT')
    @else
        <form action="{{ route('pruebalisantes.store') }}" method="POST">
    @endif
        @csrf
        <div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Número de Lote:</label>
                @if (!$pruebalisantes->exists)
                    <select name="lotes_id" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach ($lotes as $l)
                            @if ($pruebalisantes->lotes_id == $l->id)
                                <option value="{{ $l->id }}" selected>{{ $l->numero }}-{{ $l->productos->nombre }}</option>
                            @else
                                <option value="{{ $l->id }}">{{ $l->numero }}-{{ $l->productos->nombre }}</option>
                            @endif
                        @endforeach
                    </select>
                @else
                    <span class="text-gray-900">{{ $pruebalisantes->lotes->numero }}</span>
                    @if ($pruebalisantes->exists)
                        <br><span class="text-sm text-gray-600">Producto: {{ $pruebalisantes->lotes->productos->nombre }}</span>
                    @endif
                @endif
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">PH:</label>
                <input type="number" name="ph" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $pruebalisantes->exists ? $pruebalisantes->ph : old('ph') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Conductividad:</label>
                <input type="number" name="conductividad" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" min="0" step="0.05" value="{{ $pruebalisantes->exists ? $pruebalisantes->conductividad : old('conductividad') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Contaje:</label>
                <input type="number" name="contaje" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" min="0" step="0.05" value="{{ $pruebalisantes->exists ? $pruebalisantes->contaje : old('contaje') }}">
            </div>
            <div class="flex justify-end gap-2">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded shadow">Grabar</button>
            </div>
        </div>
    </form>
</div>
