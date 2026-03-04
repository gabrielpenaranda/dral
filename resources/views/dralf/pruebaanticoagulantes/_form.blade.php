<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Registro de Prueba Anticoagulante</h2>
        <a class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow" href="{{ route('pruebaanticoagulantes.index') }}">Regresar</a>
    </div>

    @if ($pruebaanticoagulantes->exists)
        <form action="{{ route('pruebaanticoagulantes.update', ['pruebaanticoagulantes' => $pruebaanticoagulantes->id]) }}" method="POST">
        @method('PUT')
    @else
        <form action="{{ route('pruebaanticoagulantes.store') }}" method="POST">
    @endif
        @csrf
        <div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Número de Lote:</label>
                @if (!$pruebaanticoagulantes->exists)
                    <select name="lotes_id" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach ($lotes as $l)
                            @if ($pruebaanticoagulantes->lotes_id == $l->id)
                                <option value="{{ $l->id }}" selected>{{ $l->numero }}-{{ $l->productos->nombre }}</option>
                            @else
                                <option value="{{ $l->id }}">{{ $l->numero }}-{{ $l->productos->nombre }}</option>
                            @endif
                        @endforeach
                    </select>
                @else
                    <span class="text-gray-900">{{ $pruebaanticoagulantes->lotes->numero }}</span>
                    @if ($pruebaanticoagulantes->exists)
                        <br><span class="text-sm text-gray-600">Producto: {{ $pruebaanticoagulantes->lotes->productos->nombre }}</span>
                    @endif
                @endif
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">PH:</label>
                <input type="number" name="ph" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $pruebaanticoagulantes->exists ? $pruebaanticoagulantes->ph : old('ph') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tubo:</label>
                <input type="number" name="tubo" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" min="0" step="0.05" value="{{ $pruebaanticoagulantes->exists ? $pruebaanticoagulantes->tubo : old('tubo') }}">
            </div>
            <div class="flex justify-end gap-2">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded shadow">Grabar</button>
            </div>
        </div>
    </form>
</div>
