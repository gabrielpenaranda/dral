@extends('dralf.layouts.base')



@section('content')
<div class="container">

    <div class="flex flex-wrap">
        <div class="w-full md:w-1/2 md:col-start-3">
            <br>
            <h3 class="text-xl font-bold text-center">{{ $terceros->nombre }}</h3>
        </div>
        <div class="w-full md:w-1/4">
            <br>
            <a class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded" href="{{ route('terceros.index') }}">Regresar</a>
        </div>
    </div>

    <div class="flex flex-wrap">
        <div class="w-full md:w-2/3 md:col-start-2">


            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr>
                            <th class="text-sm">Tipo de Tercero</th>
                            <th> </th>
                            <th> </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            @if ($terceros->cliente)
                                <td class="text-sm">CLIENTE</td>
                            @endif
                            @if ($terceros->proveedor)
                                <td class="text-sm">PROVEEDOR</td>
                            @endif
                            @if ($terceros->laboratorio)
                                <td class="text-sm">LABORATORIO</td>
                            @endif
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <div class="flex flex-wrap">
        <div class="w-full md:w-2/3 md:col-start-2">


            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr>
                            <th class="text-sm">RIF</th>
                            <th class="text-sm">Razón Social</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-sm">
                                {{ $terceros->rif }}
                            </td>
                            <td class="text-sm">
                                {{ $terceros->razon_social }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <div class="flex flex-wrap">
        <div class="w-full md:w-2/3 md:col-start-2">


            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr>
                            <th class="text-sm">Dirección</th>
                            <th class="text-sm">Ciudad</th>
                            <th class="text-sm">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-sm">
                                {{ $terceros->direccion }}
                            </td>
                            <td class="text-sm">
                                {{ $terceros->ciudades->nombre }}
                            </td>
                            <td class="text-sm">
                                {{ $terceros->ciudades->estados->nombre }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <div class="flex flex-wrap">
        <div class="w-full md:w-2/3 md:col-start-2">


            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr>
                            <th class="text-sm">Teléfonos</th>
                            <th class="text-sm">E-mail</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-sm">
                                {{ $terceros->telefono }}
                            </td>
                            <td class="text-sm">
                                {{ $terceros->email }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <div class="flex flex-wrap">
        <div class="w-full md:w-2/3 md:col-start-2">


            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr>
                            <th class="text-sm">Personas</th>
                            <th> </th>
                            <th> </th>
                            <th> </th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($personas)
                            @foreach ($personas as $persona)
                                <tr>
                                    <td class="text-sm">
                                        {{ $persona->apellido }}, {{ $persona->nombre }}
                                    </td>
                                    <td class="text-sm">
                                        {{ $persona->cargo }}
                                    </td>
                                    <td class="text-sm">
                                        @if ($persona->telefono)
                                            {{ $persona->telefono }}
                                        @endif
                                    </td>
                                    <td class="text-sm">
                                        @if ($persona->email)
                                            {{ $persona->email }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td class="text-sm">
                                    NO TIENE PERSONAS REGISTRADAS
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>


@endsection

