{{-- ENTREGA --}}

@extends('dralf.layouts.base')



@section('content')
<div class="container">
    <div class="flex flex-wrap">
        <div class="w-full md:w-2/3 md:col-start-2">
            <h4 class="text-center text-xl font-bold">
                {{ 'Registro de Entrega' }}
            </h4>
        </div>
        <div class="w-full md:w-1/6">
            <a class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded" href="{{ route('entregas.menu') }}">Regresar</a>
        </div>
        <br>
    </div>
    <div class="flex flex-wrap">
        <div class="w-full">
            @if ($facturas != NULL)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <th class="text-left">Número</th>
                        <th class="text-left">Documento</th>
                        <th class="text-left">Fecha</th>
                        <th class="text-left">Cliente</th>
                        <th class="text-left">Acciones</th>
                    </thead>
                    <tbody>
                        @foreach ($facturas as $f)
                        <tr>
                            <td class="text-left">
                                {{ $f->numero }}
                            </td>
                            <td class="text-right">
                                @if ($f->documento == "factura")
                                {{ "Factura" }}
                                @else
                                {{ "Nota de Entrega" }}
                                @endif
                            </td>
                            <td class="text-left">
                                {{ date("d-m-Y", strtotime($f->fecha)) }}
                            </td>
                            <td class="text-left">
                                {{ $f->terceros->nombre }}
                            </td>
                            <td class="text-center">
                                @if (Auth::check())
                                <a class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded"
                                    href="{{ route('entregas.create', ['facturas' => $f->id, 'modulo' => $f->documento]) }}"
                                    title="Agregar entrega">Agregar Entrega</a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="container">
                <div class="flex flex-wrap">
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

