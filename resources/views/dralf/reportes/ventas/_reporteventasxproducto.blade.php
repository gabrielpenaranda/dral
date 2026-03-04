@extends('dralf.layouts.base')

@section('title')
    {{ $titulo }}
@endsection



@section('content')
    
    <div class="container mx-auto px-4">

        <div class="flex flex-wrap -mx-4 mb-4">
            <div class="w-full md:w-2/3 mx-auto">
                <br>
                <h3 class="text-xl font-bold text-center">Reporte de Ventas x Producto desde {{ $desde }} hasta {{ $hasta }}</h3>
            </div>
        </div>

        <div class="flex flex-wrap -mx-4">
            <div class="w-full">
                @if ($productos != "null")
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <th class="text-center px-4 py-2">Código</th>
                                <th class="text-left px-4 py-2">Producto</th>
                                <th class="text-center px-4 py-2">Cantidad Vendida</th>
                                <th class="text-right px-4 py-2">Monto (sin IVA)</th>
                            </thead>
                            <tbody>
                                    <tr>
                                        <td class="text-sm text-center px-4 py-2">
                                            {{ $productos->codigo }}   
                                        </td>
                                        <td class="text-sm text-left px-4 py-2">
                                            {{ $productos->nombre }}
                                        </td>
                                        <td class="text-sm text-center px-4 py-2">
                                            {{ $acumulador }}
                                        </td>
                                        <td class="text-sm text-right px-4 py-2">
                                             {{ number_format($acumuladormonto, 2, ',', '.') }}
                                        </td>
                                    </tr>
                            </tbody>
                        </table>
                       
                    </div>
                @else
                    <br>
                    <h3 class="text-xl font-bold text-center">No se encontraron registros para el rango de fecha seleccionado.</h3>
                @endif
            </div>
        </div>
    </div>

@endsection

