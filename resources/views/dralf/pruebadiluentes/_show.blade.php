{{-- pruebadiluentes --}}
<div class="container mx-auto px-4">

    <div class="flex flex-wrap -mx-4 mb-4">
        <div class="w-full md:w-1/2 lg:w-1/3 mx-auto">
            <h4 class="text-xl font-bold text-center">Resultado Prueba Diluente</h4>
        </div>
        <div class="w-full md:w-1/4">
            <a class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded inline-block" href="{{ route('pruebadiluentes.index') }}">Regresar</a>
        </div>
    </div>

    <br><br>

    <div class="flex flex-wrap -mx-4 mb-2">
        <div class="w-full md:w-1/2 px-4">
            <span class="text-sm font-bold">Número de Lote:</span>
            <span class="text-sm">
                {{ $pruebadiluentes->lotes->numero }}
            </span>
        </div>
    </div>

    <div class="flex flex-wrap -mx-4 mb-2">
        <div class="w-full md:w-1/2 px-4">
            <span class="text-sm font-bold">Producto:</span>
            <span class="text-sm">
                {{ $pruebadiluentes->lotes->productos->nombre }}
            </span>
        </div>
    </div>

    @php
    $fecha = date("d-m-Y",strtotime($pruebadiluentes->lotes->fecha_produccion));
    @endphp
    <div class="flex flex-wrap -mx-4 mb-2">
        <div class="w-full md:w-1/2 px-4">
            <span class="text-sm font-bold">Fecha Producción:</span>
            <span class="text-sm">
                {{ $fecha }}
            </span>
        </div>
    </div>

    @php
    $fecha = date("d-m-Y",strtotime($pruebadiluentes->lotes->fecha_vencimiento));
    @endphp
    <div class="flex flex-wrap -mx-4 mb-2">
        <div class="w-full md:w-1/2 px-4">
            <span class="text-sm font-bold">Fecha Vencimiento:</span>
            <span class="text-sm">
                {{ $fecha }}
            </span>
        </div>
    </div>

    <div class="flex flex-wrap -mx-4 mb-2">
        <div class="w-full md:w-1/2 px-4">
            <span class="text-sm font-bold">PH:</span>
            <span class="text-sm">
                {{ number_format($pruebadiluentes->ph, 2, ',', '') }}
            </span>
        </div>
    </div>

    <div class="flex flex-wrap -mx-4 mb-2">
        <div class="w-full md:w-1/2 px-4">
            <div class="form-group">
                <span class="text-sm font-bold">Conductividad:</span>
                <span class="text-sm">
                    {{ number_format($pruebadiluentes->conductividad, 2, ',', '') }}
                </span>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap -mx-4 mb-2">
        <div class="w-full md:w-1/2 px-4">
            <div class="form-group">
                <span class="text-sm font-bold">PLT 1:</span>
                <span class="text-sm">
                    {{ number_format($pruebadiluentes->plt_1, 2, ',', '') }}
                </span>
            </div>
        </div>
    </div>

     <div class="flex flex-wrap -mx-4 mb-2">
        <div class="w-full md:w-1/2 px-4">
            <div class="form-group">
                <span class="text-sm font-bold">PLT 2:</span>
                <span class="text-sm">
                    {{ number_format($pruebadiluentes->plt_2, 2, ',', '') }}
                </span>
            </div>
        </div>
    </div>

     <div class="flex flex-wrap -mx-4 mb-2">
        <div class="w-full md:w-1/2 px-4">
            <div class="form-group">
                <span class="text-sm font-bold">PLT 3:</span>
                <span class="text-sm">
                    {{ number_format($pruebadiluentes->plt_3, 2, ',', '') }}
                </span>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap -mx-4 mb-2">
        <div class="w-full md:w-1/2 px-4">
            <div class="form-group">
                <span class="text-sm font-bold">PLT 4:</span>
                <span class="text-sm">
                    {{ number_format($pruebadiluentes->plt_4, 2, ',', '') }}
                </span>
            </div>
        </div>
    </div>


    <div class="flex flex-wrap -mx-4 mb-2">
        <div class="w-full md:w-1/2 px-4">
            <div class="form-group">
                <span class="text-sm font-bold">PLT 5:</span>
                <span class="text-sm">
                    {{ number_format($pruebadiluentes->plt_5, 2, ',', '') }}
                </span>
            </div>
        </div>
    </div>

</div>
</div>
