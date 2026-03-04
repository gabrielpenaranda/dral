<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Registro de Prueba</h2>
        <a class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow" href="{{ route('pruebas.index') }}">Regresar</a>
    </div>

    @if ($prueba->exists)
        <form action="{{ route('pruebas.update', ['prueba' => $prueba->id]) }}" method="POST">
        @method('PUT')
    @else
        <form action="{{ route('pruebas.store') }}" method="POST">
    @endif
        @csrf
        <div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Número de Lote:</label>
                @if (!$prueba->exists)
                    <select name="lote_id" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach ($lote as $l)
                            @if ($prueba->lote_id == $l->id)
                                <option value="{{ $l->id }}" selected>{{ $l->numero_lote }}</option>
                            @else
                                <option value="{{ $l->id }}">{{ $l->numero_lote }}</option>
                            @endif
                        @endforeach
                    </select>
                @else
                    <span class="text-gray-900">{{ $prueba->lote->numero_lote }}</span>
                @endif
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">PH:</label>
                <input type="number" name="ph_prueba" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" min="0" step="0.01" value="{{ $prueba->exists ? $prueba->ph_prueba : old('ph_prueba') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Conductividad:</label>
                <input type="number" name="conductividad_prueba" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" min="0" step="0.01" value="{{ $prueba->exists ? $prueba->conductividad_prueba : old('conductividad_prueba') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">PLT valor 1:</label>
                <input type="number" name="plt_1_prueba" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" min="0" step="0.01" value="{{ $prueba->exists ? $prueba->plt_1_prueba : old('plt_1_prueba') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">PLT valor 2:</label>
                <input type="number" name="plt_2_prueba" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" min="0" step="0.01" value="{{ $prueba->exists ? $prueba->plt_2_prueba : old('plt_2_prueba') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">PLT valor 3:</label>
                <input type="number" name="plt_3_prueba" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" min="0" step="0.01" value="{{ $prueba->exists ? $prueba->plt_3_prueba : old('plt_3_prueba') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">PLT valor 4:</label>
                <input type="number" name="plt_4_prueba" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" min="0" step="0.01" value="{{ $prueba->exists ? $prueba->plt_4_prueba : old('plt_4_prueba') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">PLT valor 5:</label>
                <input type="number" name="plt_5_prueba" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" min="0" step="0.01" value="{{ $prueba->exists ? $prueba->plt_5_prueba : old('plt_5_prueba') }}">
            </div>
            <div class="flex justify-end gap-2">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded shadow">Grabar</button>
            </div>
        </div>
    </form>
</div>
