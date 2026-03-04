@extends('dralf.layouts.base')

@section('title')
{{ $titulo }}
@endsection



@section('content')

@php
$acumulador = 0;
$acumulador_monto = 0;
$acumulador_iva = 0;
@endphp

<div class="container mx-auto px-4">

    <div class="flex flex-wrap -mx-4 mb-4">
        <div class="w-full md:w-2/3 mx-auto">
            <br>
            <h3 class="text-xl font-bold text-center">Reporte General de Ventas x Tercero desde
                {{ $desde }} hasta {{ $hasta }}</h3>
        </div>
    </div>

    <div class="flex flex-wrap -mx-4">
        <div class="w-full">
            @if ($terceros != "null")
            <div class="overflow-x-auto">
                <table class="w-full">
                    @foreach($terceros as $t)
                    @php
                    $acumulador = 0;
                    $acumulador_monto = 0;
                    $acumulador_iva = 0;
                    @endphp
                    <thead>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-lg font-bold text-blue-600 text-center px-4 py-2">
                                {{ $t->rif }}
                            </td>
                            <td class="text-lg font-bold text-left px-4 py-2">
                                {{ $t->nombre }}
                            </td>
                            <td class="text-lg font-bold text-left px-4 py-2">
                                {{ $t->razon_social }}
                            </td>
                        </tr>
                    </tbody>
                    <thead>
                        <th class="text-left px-4 py-2">Documento</th>
                        <th class="text-center px-4 py-2">Número</th>
                        <th class="text-center px-4 py-2">Fecha</th>
                        <th class="text-right px-4 py-2">Monto</th>
                        <th class="text-right px-4 py-2">IVA</th>
                        <th class="text-right px-4 py-2">Total</th>
                    </thead>
                    @foreach($factura[$t->id] as $f)
                    <tbody>
                        <tr>
                            @php
                            $total = 0;
                            @endphp
                            <td class="text-sm text-left px-4 py-2">
                                @if ($f->documento == "factura")
                                {{ "FACTURA" }}
                                @else
                                {{ "NOTA DE ENTREGA" }}
                                @endif
                            </td>

                            <td class="text-sm text-center px-4 py-2">
                                {{ $f->numero}}
                            </td>
                            <td class="text-sm text-center px-4 py-2">
                                {{ date('d-m-Y', strtotime($f->fecha)) }}
                            </td>
                            <td class="text-sm text-right px-4 py-2">
                                {{ number_format($f->monto, 2, ',', '.')}}
                            </td>
                            <td class="text-sm text-right px-4 py-2">
                                {{ number_format($f->iva, 2, ',', '.')}}
                            </td>
                            @php
                            $acumulador_monto += $f->monto;
                            $acumulador_iva += $f->iva;
                            $total = $f->monto + $f->iva;
                            $acumulador += $total;
                            @endphp
                            <td class="text-sm text-right px-4 py-2">
                                {{ number_format($total, 2, ',', '.')}}
                            </td>
                        </tr>
                    </tbody>
                    @endforeach
                    <tbody>
                        <tr>
                            <td class="text-sm text-center px-4 py-2">
                            </td>
                            <td class="text-sm text-center px-4 py-2">
                            </td>
                            <td class="text-sm text-center px-4 py-2">
                            </td>
                            <td class="text-lg font-bold text-right px-4 py-2">
                                {{ number_format($acumulador_monto, 2, ',', '.')}}
                            </td>
                            <td class="text-lg font-bold text-right px-4 py-2">
                                {{ number_format($acumulador_iva, 2, ',', '.')}}
                            </td>
                            <td class="text-lg font-bold text-right px-4 py-2">
                                {{ number_format($acumulador, 2, ',', '.')}}
                            </td>
                        </tr>
                    </tbody>
                    @endforeach
                </table>

            </div>
            @else
            <br>
            <h3 class="text-xl font-bold text-center">No se encontraron registros para el rango de
                fecha seleccionado.</h3>
            @endif
        </div>
    </div>
</div>

@endsection

