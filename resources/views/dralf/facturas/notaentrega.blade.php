{{-- IMPRIMIR NOTA ENTREGA --}}

@extends('dralf.layouts.base')


@section('content')



<div class="container">

    <div class="flex flex-wrap">
        <div class="w-full md:w-1/4">
            <figure class="flex justify-center">
                <img src="{{ asset('img/logo.png') }}" alt="">
            </figure>
            <span class="text-lg font-semibold">LABORATORIO DR. ALF C.A.</span>
        </div>
    </div>

    <div class="flex flex-wrap">
        <div class="w-full md:w-1/3 md:col-start-9">
            <span class="text-base">NOTA DE ENTREGA Nº {{ $facturas->numero }}</span> <br>
            <span class="text-base">FECHA EMISIÓN {{ date('d/m/Y', strtotime($facturas->fecha)) }}</span>
        </div>
    </div>
    <br>
    <div class="flex flex-wrap">
        <div class="w-full">
            <span class="text-base font-bold">CLIENTE: &nbsp;</span>
            <span class="text-base">{{ $facturas->terceros->razon_social }} </span> <br>
            <span class="text-base font-bold">RIF: &nbsp;</span>
            <span class="text-base">{{ $facturas->terceros->rif }} </span> <br>
            <span class="text-base font-bold">DIRECCIÓN: &nbsp;</span>
            <span class="text-base">{{ $facturas->terceros->direccion }} </span>
        </div>
    </div>

    @php
    $contador = 40 - count($detallefacturas);
    $acumulador = 0;
    @endphp

    <div class="flex flex-wrap">
        <div class="w-full">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <th>CÓDIGO</th>
                        <th>PRODUCTO</th>
                        <th>LOTE</th>
                        <th class="text-center">CANTIDAD</th>
                        <th class="text-center">UNIDAD</th>
                        <th class="text-right">PRECIO</th>
                        <th class="text-right">TOTAL</th>
                    </thead>
                    <tbody>
                        @foreach($detallefacturas as $d)
                        <tr>
                            <td>
                                {{ $d->lotes->productos->codigo }}
                            </td>
                            <td>
                                {{ $d->lotes->productos->nombre }}
                            </td>
                            <td>
                                {{ $d->lotes->numero }}
                            </td>
                            <td class="text-center">
                                {{ $d->cantidad }}
                            </td>
                            <td class="text-center">
                                {{ $d->lotes->productos->unidadmedidas->abreviatura }}
                            </td>
                            <td class="text-right">
                                {{ number_format($d->precio, 2, ',', '.') }}
                            </td>
                            @php
                            $total = $d->cantidad * $d->precio;
                            $acumulador += $total;
                            @endphp
                            <td class="text-right">
                                {{ number_format($total, 2, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- @for ($i = 1; $i <= $contador ; $i++)
        <br>
    @endfor --}}
    <br> <br> <br>
    <div class="flex flex-wrap">
        <div class="w-full md:w-5/12 md:col-start-9">
            <span class="text-base">TOTAL NOTA DE ENTREGA &nbsp; &nbsp;</span>
            <span class="text-base text-right block"> {{ number_format($acumulador, 2, ',', '.') }}</span>
        </div>
    </div>

</div>

@endsection



