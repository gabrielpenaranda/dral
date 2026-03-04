<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Registro de Deposito</h2>
        <a class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow" href="{{ route('depositos.index') }}">Regresar</a>
    </div>

    @if ($depositos->exists)
        <form action="{{ route('depositos.update', ['depositos' => $depositos->id]) }}" method="POST">
        @method('PUT')
    @else
        <form action="{{ route('depositos.store') }}" method="POST">
    @endif
        @csrf
        <div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nombre:</label>
                @if (!$depositos->exists)
                    <input type="text" name="nombre" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $depositos->exists ? $depositos->nombre : old('nombre') }}">
                @else
                    <span class="text-gray-900">{{ $depositos->nombre }}</span>
                @endif
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Dirección:</label>
                <input type="text" name="direccion" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $depositos->exists ? $depositos->direccion : old('direccion') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Teléfonos:</label>
                <input type="text" name="telefono" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $depositos->exists ? $depositos->telefono : old('telefono') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Ciudad:</label>
                <select name="ciudades_id" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach ($ciudades as $e)
                        @if ($depositos->ciudades_id == $e->id)
                            <option value="{{ $e->id }}" selected>{{ $e->nombre }}</option>
                        @else
                            <option value="{{ $e->id }}">{{ $e->nombre }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deposito para facturación:</label>
                <div class="mt-1">
                    <label class="inline-flex items-center mr-4">
                        <input type="radio" name="factura" value="1" {{ $depositos->exists && $depositos->factura == 1 ? 'checked' : '' }} class="text-blue-600 focus:ring-blue-500">
                        <span class="ml-2">Si</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="radio" name="factura" value="0" {{ $depositos->exists && $depositos->factura == 0 ? 'checked' : '' }} class="text-blue-600 focus:ring-blue-500">
                        <span class="ml-2">No</span>
                    </label>
                </div>
            </div>
            <div class="flex justify-end gap-2">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded shadow">Grabar</button>
            </div>
        </div>
    </form>
</div>
