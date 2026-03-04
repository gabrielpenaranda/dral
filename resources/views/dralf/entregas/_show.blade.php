{{-- VER FACTURA --}}

<div class="container mx-auto px-4">

    <div class="flex flex-wrap -mx-4 mb-4">
        <div class="w-full md:w-2/3 lg:w-3/4 mx-auto">
            <h4 class="text-xl font-bold text-center">
             @if ($modulo == "factura")
                    {{ 'Entregas (Factura)' }}
                    @else
                    {{ 'Entregas (Nota de Entrega)' }}
                    @endif
            </h4>
        </div>
        <div class="w-full md:w-1/6">
            <a class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded inline-block"
                href="{{ route('entregas.index') }}">Regresar</a>
        </div>
    </div>

    <div class="flex flex-wrap -mx-4 mb-4">
        <div class="w-full md:w-2/3 lg:w-3/4 mx-auto">
            <h5 class="text-lg font-bold text-center">
                @if ($modulo == "factura")
                       {{ 'Datos de Factura' }}
                       @else
                       {{ 'Datos de Nota de Entrega' }}
               @endif
            </h5>
        </div>
    </div>

    <div class="flex flex-wrap -mx-4 mb-4">
        <div class="w-full px-4">
            <div class="overflow-x-auto">

                <table class="w-full">
                    <thead>
                        <th class="text-left px-4 py-2">Número</th>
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

<div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4 mb-4">
        <div class="w-full px-4">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <th class="text-left px-4 py-2">Producto</th>
                        <th class="text-left px-4 py-2">Lote</th>
                        <th class="text-center px-4 py-2">Cantidad</th>
                        <th class="text-center px-4 py-2">Por Entregar</th>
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
                                <td class="text-center px-4 py-2">
                                    {{ $d->resto }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <br>


    {{-- DESPLIEGE DE ENTREGAS --}}

    <div class="flex flex-wrap -mx-4 mb-4">
        <div class="w-full md:w-2/3 lg:w-3/4 mx-auto">
            <h5 class="text-lg font-bold text-center">
             {{ 'Entregas'}}
            </h5>
        </div>
    </div>

    @foreach ($entregas as $e)

    <div class="flex flex-wrap -mx-4 mb-4">
        <div class="w-full px-4">
            <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <th class="text-left px-4 py-2">Número</th>
                            <th class="text-left px-4 py-2">Fecha</th>
                            <th></th>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-lg font-bold text-blue-600 text-left px-4 py-2">
                                    {{ $e->numero }}
                                </td>
                                <td class="text-left px-4 py-2">
                                    {{ date("d-m-Y", strtotime($e->fecha)) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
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
                        <th class="text-center px-4 py-2">Cantidad Entregada</th>
                    </thead>
                    <tbody>
                        @foreach($detalleentregas as $de)
                            @foreach($de as $d)
                                @if ($d->entregas_id == $e->id)
                            <tr>
                                <td class="px-4 py-2">
                                    {{ $d->detallefacturas->lotes->productos->nombre }}
                                </td>
                                <td class="px-4 py-2">
                                    {{ $d->detallefacturas->lotes->numero }}
                                </td>
                                <td class="text-center px-4 py-2">
                                    {{ $d->cantidad }}
                                </td>
                            </tr>
                        @endif
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <br>

    @foreach

</div>




{{-- FIN DESPLIEGUE DE ENTREGAS --}}
