{{-- PRODUCTO --}}

@extends('dralf.layouts.base')



@section('content')
    <br>
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap -mx-4 mb-4">
            <div class="w-full md:w-2/3 mx-auto text-center">
                <h4 class="text-xl font-bold text-center">
                    @if ($modulo == "factura")
                    {{ 'Registro de Factura' }}
                    @elseif ($modulo == "notaentrega")
                    {{ 'Registro de Nota de Entrega' }}
                    @endif
                </h4>
            </div>
            <div class="w-full md:w-1/6">
                <a class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded inline-block" href="{{ route('facturas.create', ['modulo' => $modulo]) }}">
                @if ($modulo == "factura")
                    {{ 'Crear Factura' }}
                @elseif ($modulo == "notaentrega")
                    {{ 'Crear de Nota de Entrega' }}
                @elseif ($modulo == "notaconsignacion")
                    {{ 'Crear de Nota de Consignación' }}
                @endif
                </a>
                <br>
            </div>
        </div>
        <div class="flex flex-wrap -mx-4">
            <div class="w-full">
                @if ($facturas != NULL)
                    <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <th class="text-left px-4 py-2">Número</th>
                            <th class="text-left px-4 py-2">Cliente</th>
                            <th class="text-left px-4 py-2">Fecha</th>
                            <th class="text-left px-4 py-2">Monto</th>
                            <th class="text-left px-4 py-2">IVA</th>
                            <th class="text-left px-4 py-2">Total</th>
                            <th class="text-center px-4 py-2">Acciones</th>
                        </thead>
                        <tbody>
                            @foreach ($facturas as $f)
                                <tr>
                                <td class="text-sm text-left px-4 py-2">
                                        {{ $f->numero }}
                                    </td>
                                    <td class="text-sm text-left px-4 py-2">
                                        {{ $f->terceros->nombre }}
                                    </td>
                                    <td class="text-sm text-left px-4 py-2">
                                        {{ date("d-m-Y", strtotime($f->fecha)) }}
                                    </td>
                                    <td class="text-sm text-left px-4 py-2">
                                        {{ number_format($f->monto, 2, ',', '.') }}
                                    </td>
                                    <td class="text-sm text-left px-4 py-2">
                                        {{ number_format($f->iva, 2, ',', '.') }}
                                    </td>
                                    @php
                                    $total = $f->monto + $f->iva;
                                    @endphp
                                    <td class="text-sm text-left px-4 py-2">
                                        {{ number_format($total, 2, ',', '.') }}
                                    </td>
                                    <td>
                                        @if (Auth::check())
                                            <div class="flex justify-center gap-2">
                                                <a class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm" href="{{ route('facturas.show', ['facturas' => $f->id, 'modulo' => $modulo]) }}" title="Ver factura">Ver</a>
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
                                {!! $facturas->render() !!}
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

