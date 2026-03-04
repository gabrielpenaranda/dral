{{-- facturas --}}

@extends('dralf.layouts.base')



@section('content')
    <br>
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap -mx-4 mb-4">
            <div class="w-full md:w-2/3 mx-auto text-center">
                <h4 class="text-xl font-bold text-center">
                    {{ 'Registro de Entregas' }}
                </h4>
            </div>
        </div>
        <div class="flex flex-wrap -mx-4">
            <div class="w-full">
                @if ($facturas != NULL)
                    <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <th class="text-left px-4 py-2">Número</th>
                            <th class="text-left px-4 py-2">Documento</th>
                            <th class="text-left px-4 py-2">Fecha</th>
                            <th class="text-left px-4 py-2">Cliente</th>
                            <th class="text-center px-4 py-2">Acciones</th>
                        </thead>
                        <tbody>
                            @foreach ($facturas as $f)
                                <tr>
                                    <td class="text-sm text-left px-4 py-2">
                                        {{ $f->numero }}
                                    </td>
                                    <td class="text-sm text-left px-4 py-2">
                                        @if ($f->documento == "factura")
                                            {{ "Factura" }}
                                        @else
                                            {{ "Nota de Entrega" }}
                                        @endif
                                    </td>
                                    <td class="text-sm text-left px-4 py-2">
                                        {{ date("d-m-Y", strtotime($f->fecha)) }}
                                    </td>
                                    <td class="text-sm text-left px-4 py-2">
                                        {{ $f->terceros->nombre }}
                                    </td>
                                    <td>
                                        @if (Auth::check())
                                            <div class="flex justify-center gap-2">
                                                @if ($f->entregado == 'N')
                                                <a class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm" href="{{ route('entregas.total', ['facturas' => $f->id, 'modulo' => $f->documento]) }}" title="Entrega total">Total</a>
                                                @endif
                                                @if ($f->entregado == 'P' || $f->entregado == 'N')
                                                <a class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm" href="{{ route('entregas.parcial', ['facturas' => $f->id, 'modulo' => $f->documento]) }}" title="Entrega parcial">Parcial</a>
                                                @endif
                                                @if ($f->entregado == 'E'  || $f->entregado == 'P')
                                                <a class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm" href="{{ route('entregas.show', ['facturas' => $f->id, 'modulo' => $f->documento]) }}" title="Ver entregas">Ver</a>
                                                @endif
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

