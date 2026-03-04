<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Registro de Tercero</h2>
        <a class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow" href="{{ route('terceros.index') }}">Regresar</a>
    </div>

    @if ($terceros->exists)
        <form action="{{ route('terceros.update', ['terceros' => $terceros->id]) }}" method="POST">
        @method('PUT')
    @else
        <form action="{{ route('terceros.store') }}" method="POST">
    @endif
        @csrf
        <div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
            <div class="mb-4 flex gap-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="cliente" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" value="1" {{ $terceros->exists && $terceros->cliente ? 'checked' : '' }}>
                    <span class="ml-2">Cliente</span>
                </label>
                <label class="inline-flex items-center">
                    <input type="checkbox" name="proveedor" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" value="1" {{ $terceros->exists && $terceros->proveedor ? 'checked' : '' }}>
                    <span class="ml-2">Proveedor</span>
                </label>
                <label class="inline-flex items-center">
                    <input type="checkbox" name="laboratorio" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" value="1" {{ $terceros->exists && $terceros->laboratorio ? 'checked' : '' }}>
                    <span class="ml-2">Laboratorio</span>
                </label>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nombre:</label>
                <input type="text" name="nombre" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $terceros->exists ? $terceros->nombre : old('nombre') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Razón Social:</label>
                <input type="text" name="razon_social" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $terceros->exists ? $terceros->razon_social : old('razon_social') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">RIF:</label>
                <input type="text" name="rif" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $terceros->exists ? $terceros->rif : old('rif') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Dirección:</label>
                <input type="text" name="direccion" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $terceros->exists ? $terceros->direccion : old('direccion') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Ciudad:</label>
                <select name="ciudades_id" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach ($ciudades as $c)
                        @if ($terceros->ciudades_id == $c->id)
                            <option value="{{ $c->id }}" selected>{{ $c->nombre }}</option>
                        @else
                            <option value="{{ $c->id }}">{{ $c->nombre }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono:</label>
                <input type="text" name="telefono" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $terceros->exists ? $terceros->telefono : old('telefono') }}">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">E-mail:</label>
                <input type="text" name="email" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $terceros->exists ? $terceros->email : old('email') }}">
            </div>
            <div class="flex justify-end gap-2">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded shadow">Grabar</button>
            </div>
        </div>
    </form>
</div>
