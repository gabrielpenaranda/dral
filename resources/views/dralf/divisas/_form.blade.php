<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Registro de Divisa</h2>
        <a class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow" href="{{ route('divisas.index') }}">Regresar</a>
    </div>

    @php
        $isEditing = $divisas && $divisas->exists;
    @endphp

    @if ($isEditing)
        <form action="{{ route('divisas.update', ['divisas' => $divisas->id]) }}" method="POST">
        @method('PUT')
    @else
        <form action="{{ route('divisas.index') }}" method="GET">
    @endif
        @csrf
        <div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
            @if ($divisas)
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Divisa:</label>
                <span class="text-gray-900">{{ $divisas->nombre }}</span>
            </div>
            @endif
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tasa de Cambio:</label>
                <input type="number" name="cambio" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" min="0" step="0.01" value="{{ $divisas && $divisas->exists ? $divisas->cambio : old('cambio') }}">
            </div>
            <div class="flex justify-end gap-2">
                @if ($isEditing)
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded shadow">Grabar (Actualizar Precios)</button>
                @else
                <button type="button" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded shadow" onclick="window.location.href='{{ route('productos.index') }}'">No hay Divisa configurada</button>
                @endif
            </div>
        </div>
    </form>
</div>
