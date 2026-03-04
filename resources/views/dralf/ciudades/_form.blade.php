<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Registro de Ciudad</h2>
        <a class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow" href="{{ route('ciudades.index') }}">Regresar</a>
    </div>

    @if ($ciudades->exists)
        <form action="{{ route('ciudades.update', ['ciudades' => $ciudades->id]) }}" method="POST">
        @method('PUT')
    @else
        <form action="{{ route('ciudades.store') }}" method="POST">
    @endif
        @csrf
        <div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Ciudad:</label>
                <input type="text" name="nombre" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $ciudades->exists ? $ciudades->nombre : old('nombre') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Estado:</label>
                <select name="estados_id" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach ($estados as $e)
                        @if ($ciudades->estados_id == $e->id)
                            <option value="{{ $e->id }}" selected>{{ $e->nombre }}</option>
                        @else
                            <option value="{{ $e->id }}">{{ $e->nombre }}</option>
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
