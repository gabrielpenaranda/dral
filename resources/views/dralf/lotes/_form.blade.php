<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Registro de Lote</h2>
        <a class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow" href="{{ route('lotes.index') }}">Regresar</a>
    </div>

    @if ($lotes->exists)
        <form action="{{ route('lotes.update', ['lotes' => $lotes->id]) }}" method="POST">
        @method('PUT')
    @else
        <form action="{{ route('lotes.store') }}" method="POST">
    @endif
        @csrf
        <div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Número de Lote:</label>
                @if (!$lotes->exists)
                    <input type="text" name="numero" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $lotes->exists ? $lotes->numero : old('numero') }}">
                @else
                    <span class="text-gray-900">{{ $lotes->numero }}</span>
                @endif
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Producto:</label>
                <select name="productos_id" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach ($productos as $p)
                        @if ($lotes->exists && $lotes->productos_id == $p->id)
                            <option value="{{ $p->id }}" selected>{{ $p->nombre }}</option>
                        @else
                            <option value="{{ $p->id }}">{{ $p->nombre }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Fecha Prod.:</label>
                <input type="text" name="fecha_produccion" id="datepicker" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $lotes->exists ? $lotes->fecha_produccion : old('fecha_produccion') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Fecha Venc.:</label>
                <input type="text" name="fecha_vencimiento" id="datepicker1" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $lotes->exists ? $lotes->fecha_vencimiento : old('fecha_vencimiento') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Cant. Prod.:</label>
                <input type="text" name="cantidad_producida" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $lotes->exists ? $lotes->cantidad_producida : old('cantidad_producida') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Cant. Prueba:</label>
                <input type="text" name="cantidad_prueba" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $lotes->exists ? $lotes->cantidad_prueba : old('cantidad_prueba') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Depósito:</label>
                <select name="depositos_id" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach ($depositos as $p)
                        @if ($lotes->exists && $lotes->depositos_id == $p->id)
                            <option value="{{ $p->id }}" selected>{{ $p->nombre }}</option>
                        @else
                            <option value="{{ $p->id }}">{{ $p->nombre }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="flex justify-end gap-2">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded shadow">Grabar</button>
            </div>
        </div>
    </form>
</div>
