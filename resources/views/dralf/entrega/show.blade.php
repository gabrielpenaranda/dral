{{-- ENTREGA MOSTRAR--}}

@extends('dralf.layouts.base')



@section('content')
    <div class="container">
        <div class="flex flex-wrap">
            <div class="w-full md:w-2/3 md:col-start-2 text-center">
                <h4>
                    {{ 'Facturas' }}
                </h4>
            </div>
            <div class="w-full md:w-1/6">
                <a class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded" href="{{ route('entregas.menu') }}">Regresar</a>
            </div>
            <br>
            <div class="w-full md:w-5/6 md:col-start-2">
                @if ($factura != NULL)
                    <table class="w-full">
                        <thead>
                            <th class="text-left">Número Factura</th>
                            <th class="text-left">Cliente</th>
                            <th class="text-left">Fecha</th>
                            <th class="text-left">Monto</th>
                            <th class="text-left">IVA</th>
                            <th class="text-left">Total</th>
                            <th class="text-left">Acciones</th>
                        </thead>
                        <tbody>
                            @foreach ($factura as $f)
                                <tr>
                                <td class="text-left">
                                        {{ $f->numero_factura }}
                                    </td>
                                    <td class="text-left">
                                        {{ $f->cliente->nombre_cliente }}
                                    </td>
                                    <td class="text-left">
                                        {{ date("d-m-Y", strtotime($f->fecha_factura)) }}
                                    </td>
                                    <td class="text-left">
                                        {{ number_format($f->monto_factura, 2, ',', '.') }}
                                    </td>
                                    <td class="text-left">
                                        {{ number_format($f->iva_factura, 2, ',', '.') }}
                                    </td>
                                    @php
                                    $total = $f->monto_factura + $f->iva_factura;
                                    @endphp
                                    <td class="text-left">
                                        {{ number_format($total, 2, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        @if (Auth::check())
                                                <a class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded" href="{{ route('entregas.show_delivery_detail', ['factura' => $f->id]) }}" title="Ver entregas">Ver</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="container">
                        <div class="flex flex-wrap">
                            <div class="w-full">
                                {!! $factura->render() !!}
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

