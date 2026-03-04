@extends('dralf.layouts.base')

@section('title')
{{ $titulo }}
@endsection



@section('content')

<div class="container mx-auto px-4">

    <div class="flex flex-wrap -mx-4 mb-4">
        <div class="w-full md:w-1/2 mx-auto">
            <br>
            <h3 class="text-xl font-bold text-center">Reporte de Ventas de Producto x Tercero</h3>
            <br>
        </div>
    </div>

    <form action="{{ route('reportes.generareporteventasxtp') }}" method="POST">

        {{ csrf_field() }}

        <div class="flex flex-wrap -mx-4 mb-4">
            <div class="w-full md:w-1/4">
                <div class="field">
                    <div class="control">
                        <label for="fecha_desde"
                            class="text-sm font-bold">Desde:</label>
                        <input type="text" name="fecha_desde" id="datepicker"
                            class="w-full px-3 py-2 border border-gray-300 rounded" />
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/4">
                <div class="field">
                    <div class="control">
                        <label for="fecha_hasta"
                            class="text-sm font-bold">Hasta:</label>
                        <input type="text" name="fecha_hasta" id="datepicker1"
                            class="w-full px-3 py-2 border border-gray-300 rounded" />
                    </div>
                </div>
            </div>

            <div class="w-full md:w-1/3">
                <div class="field">
                    <div class="control">
                        <label for="tercero" class="text-sm font-bold">Tercero:
                        </label> <br>
                        <select name="tercero" class="w-full px-3 py-2 border border-gray-300 rounded text-sm">
                            @foreach ($terceros as $t)
                            <option value="{{ $t->id }}">
                                {{ $t->nombre }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

        </div>

        <div class="flex flex-wrap -mx-4 mb-4">
            <div class="w-full md:w-1/2 mx-auto">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Enviar</button>
            </div>
        </div>
        <br>

    </form>
</div>

@endsection

