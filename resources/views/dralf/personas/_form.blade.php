<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Registro de Persona</h2>
        <a class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow" href="{{ route('personas.index') }}">Regresar</a>
    </div>

    @if ($personas->exists)
        <form action="{{ route('personas.update', ['personas' => $personas->id]) }}" method="POST">
        @method('PUT')
    @else
        <form action="{{ route('personas.store') }}" method="POST">
    @endif
        @csrf
        <div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nombres:</label>
                <input type="text" name="nombre" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $personas->exists ? $personas->nombre : old('nombre') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Apellidos:</label>
                <input type="text" name="apellido" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $personas->exists ? $personas->apellido : old('apellido') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Cargo:</label>
                <input type="text" name="cargo" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $personas->exists ? $personas->cargo : old('cargo') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono:</label>
                <input type="text" name="telefono" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $personas->exists ? $personas->telefono : old('telefono') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">E-mail:</label>
                <input type="text" name="email" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $personas->exists ? $personas->email : old('email') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Persona:</label>
                <select name="tipopersonas_id" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach ($tipopersonas as $t)
                        @if ($personas->tipopersonas_id == $t->id)
                            <option value="{{ $t->id }}" selected>{{ $t->nombre }}</option>
                        @else
                            <option value="{{ $t->id }}">{{ $t->nombre }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tercero:</label>
                <select name="terceros_id" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach ($terceros as $t)
                        @if ($personas->terceros_id == $t->id)
                            <option value="{{ $t->id }}" selected>{{ $t->nombre }}</option>
                        @else
                            <option value="{{ $t->id }}">{{ $t->nombre }}</option>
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
