{{-- VER FACTURA --}}

<div class="container mx-auto px-4">

    <div class="flex flex-wrap -mx-4 mb-4">
        <div class="w-full md:w-2/3 lg:w-3/4 mx-auto">
            <h4 class="text-xl font-bold text-center">
             @if ($modulo == "factura")
                    {{ 'Entrega Total (Factura)' }}
                    @else
                    {{ 'Entrega Total (Nota de Entrega)' }}
                    @endif
            </h4>
        </div>
        <div class="w-full md:w-1/6">
            <a class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded inline-block"
                href="{{ route('entregas.index') }}">Regresar</a>
        </div>
    </div>

    <div class="flex flex-wrap -mx-4 mb-4">
        <div class="w-full px-4">
            <div class="overflow-x-auto">

                <table class="w-full">
                    <thead>
                        <th class="text-left px-4 py-2">Número Factura</th>
                        <th class="text-left px-4 py-2">Cliente</th>
                        <th class="text-left px-4 py-2">Fecha</th>
                        <th class="text-left px-4 py-2">Monto</th>
                        <th class="text-left px-4 py-2">IVA</th>
                        <th class="text-left px-4 py-2">Total</th>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-left px-4 py-2">
                                {{ $facturas->numero }}
                            </td>
                            <td class="text-left px-4 py-2">
                                {{ $facturas->terceros->nombre}}
                            </td>
                            <td class="text-left px-4 py-2">
                                {{ date("d-m-Y", strtotime($facturas->fecha)) }}
                            </td>
                            <td class="text-left px-4 py-2">
                                {{ number_format($facturas->monto, 2, ',', '.') }}
                            </td>
                            <td class="text-left px-4 py-2">
                                {{ number_format($facturas->iva, 2, ',', '.') }}
                            </td>
                            @php $total = $facturas->monto + $facturas->iva; @endphp
                            <td class="text-left px-4 py-2">
                                {{ number_format($total, 2, ',', '.') }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


</div>

<div class="flex flex-wrap -mx-4 mb-4">
    <div class="w-full px-4">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <th class="text-left px-4 py-2">Producto</th>
                    <th class="text-left px-4 py-2">Lote</th>
                    <th class="text-center px-4 py-2">Cantidad</th>
                    <th class="text-right px-4 py-2">Precio</th>
                </thead>
                <tbody>
                    @foreach($detallefacturas as $d)
                    <tr>
                        <td class="px-4 py-2">
                            {{ $d->lotes->productos->nombre }}
                        </td>
                        <td class="px-4 py-2">
                            {{ $d->lotes->numero }}
                        </td>
                        <td class="text-center px-4 py-2">
                            {{ $d->cantidad }}
                        </td>
                        <td class="text-right px-4 py-2">
                            {{ number_format($d->precio, 2, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="w-full md:w-1/6 mx-4">
    <div class="control">
        <a class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded inline-block confirmation"
            href="{{ route('entregas.etotal', ['facturas' => $facturas->id, 'modulo' => $modulo]) }}">Procesar Entrega</a>
    </div>
</div>
