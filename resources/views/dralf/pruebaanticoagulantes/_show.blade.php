{{-- pruebaanticoagulantes --}}
<div class="container">

    <div class="flex flex-wrap">
        <div class="w-full md:w-1/2 md:col-start-3">
            <h4 class="text-xl font-bold text-center">Resultado Prueba Anticoagulante</h4>
        </div>
        <div class="w-full md:w-1/4">
            <a class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded" href="{{ route('pruebaanticoagulantes.index') }}">Regresar</a>
        </div>
    </div>

    <br><br>

    <div class="flex flex-wrap">
        <div class="w-full md:w-1/2 md:col-start-3">
            <span class="text-sm font-bold">Número de Lote:</span>
            <span class="text-sm">
                {{ $pruebaanticoagulantes->lotes->numero }}
            </span>
        </div>
    </div>

    <div class="flex flex-wrap">
        <div class="w-full md:w-1/2 md:col-start-3">
            <span class="text-sm font-bold">Producto:</span>
            <span class="text-sm">
                {{ $pruebaanticoagulantes->lotes->productos->nombre }}
            </span>
        </div>
    </div>

    @php
    $fecha = date("d-m-Y",strtotime($pruebaanticoagulantes->lotes->fecha_produccion));
    @endphp
    <div class="flex flex-wrap">
        <div class="w-full md:w-1/2 md:col-start-3">
            <span class="text-sm font-bold">Fecha Producción:</span>
            <span class="text-sm">
                {{ $fecha }}
            </span>
        </div>
    </div>

    @php
    $fecha = date("d-m-Y",strtotime($pruebaanticoagulantes->lotes->fecha_vencimiento));
    @endphp
    <div class="flex flex-wrap">
        <div class="w-full md:w-1/2 md:col-start-3">
            <span class="text-sm font-bold">Fecha Vencimiento:</span>
            <span class="text-sm">
                {{ $fecha }}
            </span>
        </div>
    </div>

    <div class="flex flex-wrap">
        <div class="w-full md:w-1/2 md:col-start-3">
            <span class="text-sm font-bold">PH:</span>
            <span class="text-sm">
                {{ number_format($pruebaanticoagulantes->ph, 2, ',', '') }}
            </span>
        </div>
    </div>

    <div class="flex flex-wrap">
        <div class="w-full md:w-1/2 md:col-start-3">
            <div class="form-group">
                <span class="text-sm font-bold">Tubo:</span>
                <span class="text-sm">
                    {{ number_format($pruebaanticoagulantes->tubo, 2, ',', '') }}
                </span>
            </div>
        </div>
    </div>

</div>
</div>
