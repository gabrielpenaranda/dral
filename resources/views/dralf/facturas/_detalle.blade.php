{{-- FACTURA --}}
<div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4 mb-4">
        <div class="w-full md:w-1/2 lg:w-1/3 mx-auto">
            <h4 class="text-xl font-bold text-center">
                @if ($modulo == "factura")
                    {{ 'Factura' }}
                    @else
                    {{ 'Nota de Entrega' }}
                    @endif
            </h4>
            <form action="{{ route('facturas.fproducto', ['terceros' => $terceros->id, 'facturas' => $facturas->id, 'modulo' => $modulo]) }}" method="POST">

            {{ csrf_field() }}
        </div>
        <div class="w-full md:w-1/4">
            @if ($fproductos == "null")
            <a class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded inline-block" href="{{ route('facturas.freverse', ['facturas' => $facturas->id, 'modulo' => $modulo]) }}">Regresar</a>
            @endif
        </div>
    </div>

    <div class="flex flex-wrap -mx-4 mb-4">
    </div>
    <div class="flex flex-wrap -mx-4 mb-4">
        <div class="w-full md:w-1/6">
            <span class="text-lg font-bold">CLIENTE</span>
        </div>
        <div class="w-full md:w-1/2">
            <span class="text-sm font-bold">Nombre: </span>
            <span  class="text-sm">{{ $terceros->nombre }}</span> <br>
            <span class="text-sm font-bold">Razón Social: </span>
            <span  class="text-sm">{{ $terceros->razon_social }}</span> <br>
            <span class="text-sm font-bold">RIF: </span>
            <span  class="text-sm">{{ $terceros->rif }}</span> <br>
            <span class="text-sm font-bold">Dirección: </span>
            <span  class="text-sm">{{ $terceros->direccion }}</span> <br>
            <span class="text-sm font-bold">Teléfono: </span>
            <span  class="text-sm">{{ $terceros->telefono }}</span>
        </div>
        <div class="w-full md:w-1/4">
            <span class="text-lg font-bold">PRODUCTOS</span>
        </div>
        <div class="w-full md:w-1/3">
            <div class="mb-4">
                <label for="lotes_id" class="block text-sm font-bold mb-1">Producto </label>
                <select name="lotes_id" class="w-full px-3 py-2 border border-gray-300 rounded">
                    @foreach ($productos as $p)
                        <option value="{{ $p->id }}">
                            {{ $p->numero }} ({{ $p->productos->codigo }}-{{ $p->productos->nombre }}) {{ $p->cantidad_disponible }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="cantidad" class="block text-sm font-bold mb-1">Cantidad </label>
                <input type="number" step="1" class="w-full px-3 py-2 border border-gray-300 rounded text-sm" name="cantidad">
            </div>
            <div class="mb-4">
                <label for="precio" class="block text-sm font-bold mb-1">Precio (Opcional) </label>
                <input type="number" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded text-sm" name="precio" value="0">
            </div>
            <div class="control">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Agregar</button>
            </div>
        </div>
    </div>



        <div class="flex flex-wrap -mx-4 mb-4">
            <div class="w-full">
                @if ($fproductos != "null")
                    <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <th class="text-left px-4 py-2">Producto</th>
                            <th class="text-left px-4 py-2">Lote</th>
                            <th class="text-left px-4 py-2">Unidad</th>
                            <th class="text-left px-4 py-2">Cantidad</th>
                            <th class="text-left px-4 py-2">Precio</th>
                            <th class="text-left px-4 py-2">IVA</th>
                            <th class="text-center px-4 py-2">Acciones</th>
                        </thead>
                        <tbody>
                            @foreach ($fproductos as $f)
                                <tr>
                                    <td class="text-sm text-left px-4 py-2">
                                        {{ $f->lotes->productos->nombre }}
                                    </td>
                                    <td class="text-sm text-left px-4 py-2">
                                        {{ $f->lotes->numero }}
                                    </td>
                                    <td class="text-sm text-left px-4 py-2">
                                       {{$f->lotes->productos->capacidad}}{{ $f->lotes->productos->unidadmedidas->abreviatura }}
                                    </td>
                                    <td class="text-sm text-left px-4 py-2">
                                        {{ $f->cantidad }}
                                    </td>
                                    <td class="text-sm text-left px-4 py-2">
                                        {{ $f->precio }}
                                    </td>
                                    <td class="text-sm text-left px-4 py-2">
                                        {{ $f->impuesto }}
                                    </td>
                                    <td>
                                        @if (Auth::check())
                                            <div class="flex justify-center gap-2">

                                            <a class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm" href="{{ route('facturas.fproductodestroy', ['terceros' => $terceros->id, 'facturas' => $facturas->id, 'detalle' => $f->id, 'modulo' => $modulo]) }}" title="Ver factura">Quitar</a>

                                            </div>

                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                    <div class="container mx-auto mt-4">
                        <div class="flex flex-wrap -mx-4">
                            <div class="w-full">
                                {!! $fproductos->render() !!}
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>




    @if ($fproductos != "null")
            <div class="flex flex-wrap -mx-4 mb-4">
                <div class="w-full md:w-1/6">
                    <div class="control">
                        <a class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded inline-block confirmation" href="{{ route('facturas.fstore', ['terceros' => $terceros->id, 'facturas' => $facturas->id, 'modulo' => $modulo]) }}">Grabar y Generar</a>
                    </div>
                </div>
                <div class="w-full md:w-1/6">
                    <div class="control">
                        <a class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded inline-block confirmation" href="{{ route('facturas.fdestroy', ['facturas' => $facturas->id, 'modulo' => $modulo]) }}">Anular</a>
                    </div>
                </div>
            </div>
    @endif

    </form>
</div>
