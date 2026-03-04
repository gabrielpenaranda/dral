{{-- LOTE --}}
<div class="container">

    <div class="flex flex-wrap">
        <div class="w-full md:w-7/12 md:col-start-3">
            <h4 class="text-xl font-bold text-center">
                @if ($modulo == "factura")
                    {{ 'Registro de Factura' }}
                    @else
                    {{ 'Registro de Nota de Entrega' }}
                    @endif
           </h4>
            <form action="{{ route('facturas.ftercero', ['modulo' => $modulo]) }}" method="POST">

            {{ csrf_field() }}
        </div>
        <div class="w-full md:w-1/4">
            <a class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded" href="{{ route('facturas.index', ['modulo' => $modulo]) }}">Regresar</a>
        </div>
    </div>


    <div class="flex flex-wrap">
        <div class="w-full md:w-1/4">
            <div class="mb-4">
                <label for="terceros_id">Tercero: </label>
                <select name="terceros_id" class="w-full border border-gray-300 rounded px-3 py-2">
                    @foreach ($terceros as $t)
                        <option value="{{ $t->id }}">
                            {{ $t->nombre }} {{ $t->rif }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="w-full md:w-1/6">
            <div class="mb-4">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded border border-green-600" >Buscar</button>
            </div>
        </div>
    </div>


    </form>
</div>
