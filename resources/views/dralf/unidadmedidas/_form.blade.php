<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Registro de Unidad de Medida</h2>
        <a class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow" href="{{ route('unidadmedidas.index') }}">Regresar</a>
    </div>

    @if ($unidadmedidas->exists)
        <form action="{{ route('unidadmedidas.update', ['unidadmedidas' => $unidadmedidas->id]) }}" method="POST">
        @method('PUT')
    @else
        <form action="{{ route('unidadmedidas.store') }}" method="POST">
    @endif
        @csrf
        <div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Unidad:</label>
                <input type="text" name="unidad" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $unidadmedidas->exists ? $unidadmedidas->unidad : old('unidad') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Abreviatura:</label>
                <input type="text" name="abreviatura" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $unidadmedidas->exists ? $unidadmedidas->abreviatura : old('abreviatura') }}">
            </div>
            <div class="flex justify-end gap-2">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded shadow">Grabar</button>
            </div>
        </div>
    </form>
</div>
