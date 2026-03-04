{{-- ENTREGA --}}

@extends('dralf.layouts.base')



@section('content')
    <div class="container">
        <div class="flex flex-wrap">
            <div class="w-full md:w-5/6 md:col-start-2">
                <h4 class="text-center text-xl font-bold">
                    <br>
                    {{ 'Registro de Entrega' }}
                </h4>
            </div>
            <br>
            <div class="w-full md:w-5/6 md:col-start-2">
                <a class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded" href="{{ route('entregas.index') }}"title="Crear Entrega">Crear Entrega</a>
                <a class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded" href="{{ route('entregas.delivery') }}" title="Relacionar Producto">Relacionar Productos</a>
                <a class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded" href="{{ route('entregas.show_delivery') }}" title="Ver entregas">Ver Entregas</a>
            </div>
        </div>
    </div>
@endsection

