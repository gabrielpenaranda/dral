{{-- LOTE --}}
<div class="container mx-auto px-4">

    <div class="flex flex-wrap -mx-4 mb-4">
        <div class="w-full md:w-1/2 lg:w-1/3 mx-auto">
            <h4 class="text-xl font-bold text-center">Nueva Nota de Entrega</h4>
            <form action="{{ route('facturas.ftercero', ['modulo' => $modulo]) }}" method="POST">

            {{ csrf_field() }}
        </div>
        <div class="w-full md:w-1/4">
            <a class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded inline-block" href="{{ route('facturas.index', ['modulo' => $modulo]) }}">Regresar</a>
        </div>
    </div>


    <div class="flex flex-wrap -mx-4 mb-4">
        <div class="w-full md:w-1/4">
            <div class="control">
                <label for="terceros_id">Tercero: </label>
                <select name="terceros_id" class="w-full px-3 py-2 border border-gray-300 rounded">
                    @foreach ($terceros as $t)
                        <option value="{{ $t->id }}">
                            {{ $t->nombre }} {{ $t->rif }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="w-full md:w-1/6">
            <div class="control">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded" >Buscar</button>
            </div>
        </div>
    </div>


    </form>
</div>
