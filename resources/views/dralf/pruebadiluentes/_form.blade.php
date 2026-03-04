<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Registro de Prueba Diluente</h2>
        <a class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow" href="{{ route('pruebadiluentes.index') }}">Regresar</a>
    </div>

    @if ($pruebadiluentes->exists)
        <form action="{{ route('pruebadiluentes.update', ['pruebadiluentes' => $pruebadiluentes->id]) }}" method="POST">
        @method('PUT')
    @else
        <form action="{{ route('pruebadiluentes.store') }}" method="POST">
    @endif
        @csrf
        <div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Número de Lote:</label>
                @if (!$pruebadiluentes->exists)
                    <select name="lotes_id" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach ($lotes as $l)
                            @if ($pruebadiluentes->lotes_id == $l->id)
                                <option value="{{ $l->id }}" selected>{{ $l->numero }}-{{ $l->productos->nombre }}</option>
                            @else
                                <option value="{{ $l->id }}">{{ $l->numero }}-{{ $l->productos->nombre }}</option>
                            @endif
                        @endforeach
                    </select>
                @else
                    <span class="text-gray-900">{{ $pruebadiluentes->lotes->numero }}</span>
                    @if ($pruebadiluentes->exists)
                        <br><span class="text-sm text-gray-600">Producto: {{ $pruebadiluentes->lotes->productos->nombre }}</span>
                    @endif
                @endif
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">PH:</label>
                <input type="number" name="ph" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $pruebadiluentes->exists ? $pruebadiluentes->ph : old('ph') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Conductividad:</label>
                <input type="number" name="conductividad" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" min="0" step="0.05" value="{{ $pruebadiluentes->exists ? $pruebadiluentes->conductividad : old('conductividad') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">PLT 1:</label>
                <input type="number" name="plt_1" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" min="0" step="0.05" value="{{ $pruebadiluentes->exists ? $pruebadiluentes->plt_1 : old('plt_1') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">PLT 2:</label>
                <input type="number" name="plt_2" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" min="0" step="0.05" value="{{ $pruebadiluentes->exists ? $pruebadiluentes->plt_2 : old('plt_2') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">PLT 3:</label>
                <input type="number" name="plt_3" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" min="0" step="0.05" value="{{ $pruebadiluentes->exists ? $pruebadiluentes->plt_3 : old('plt_3') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">PLT 4:</label>
                <input type="number" name="plt_4" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" min="0" step="0.05" value="{{ $pruebadiluentes->exists ? $pruebadiluentes->plt_4 : old('plt_4') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">PLT 5:</label>
                <input type="number" name="plt_5" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" min="0" step="0.05" value="{{ $pruebadiluentes->exists ? $pruebadiluentes->plt_5 : old('plt_5') }}">
            </div>
            <div class="flex justify-end gap-2">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded shadow">Grabar</button>
            </div>
        </div>
    </form>
</div>
