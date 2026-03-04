<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Registro de Materia Prima</h2>
        <a class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow" href="{{ route('materiaprimas.index') }}">Regresar</a>
    </div>

    @if ($materiaprimas->exists)
        <form action="{{ route('materiaprimas.update', ['materiaprimas' => $materiaprimas->id]) }}" method="POST">
        @method('PUT')
    @else
        <form action="{{ route('materiaprimas.store') }}" method="POST">
    @endif
        @csrf
        <div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Código:</label>
                <input type="text" name="codigo" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $materiaprimas->exists ? $materiaprimas->codigo : old('codigo') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nombre:</label>
                <input type="text" name="nombre" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $materiaprimas->exists ? $materiaprimas->nombre : old('nombre') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Fraccionable:</label>
                <div class="mt-1">
                    <label class="inline-flex items-center mr-4">
                        <input type="radio" name="fraccionable" value="1" {{ $materiaprimas->exists && $materiaprimas->fraccionable == 1 ? 'checked' : '' }} class="text-blue-600 focus:ring-blue-500">
                        <span class="ml-2">Si</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="radio" name="fraccionable" value="0" {{ $materiaprimas->exists && $materiaprimas->fraccionable == 0 ? 'checked' : '' }} class="text-blue-600 focus:ring-blue-500">
                        <span class="ml-2">No</span>
                    </label>
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Unidad de Medida:</label>
                <select name="unidadmedidas_id" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach ($unidadmedidas as $u)
                        @if ($materiaprimas->unidadmedidas_id == $u->id)
                            <option value="{{ $u->id }}" selected>{{ $u->unidad }}</option>
                        @else
                            <option value="{{ $u->id }}">{{ $u->unidad }}</option>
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
