{{-- entregas --}}

<div class="container">
<div class="flex flex-wrap">
  <div class="w-full md:w-7/12 md:col-start-3">
    @if ($entregas->exists)
    <h4>Edición de Entregas</h4>
    <form action="{{ route('entregas.update', ['entregas' => $entregas->id]) }}" method="POST">
      {{ method_field('PUT') }}
      @else
      @if ($modulo == 'factura')
      <h4>Nueva entrega a Factura Nº {{ $facturas->numero }}</h4>
      @else
      <h4>Nueva entrega a Nota de entregas Nº {{ $facturas->numero }}</h4>
      @endif
      <form action="{{ route('entregas.store', ['modulo' => $modulo]) }}" method="POST">
        @endif

        {{ csrf_field() }}
      </div>
      <div class="w-full md:w-1/3">
        @if ($modulo == 'factura')
        <a class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded" href="{{ route('facturas.index', ['modulo' => $modulo]) }}">Regresar</a>
        @else
        <a class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded" href="{{ route('notaentregas.index', ['modulo' => $modulo]) }}">Regresar</a>
        @endif
      </div>
    </div>

    <div class="flex flex-wrap">
      <div class="w-full md:w-5/6 md:col-start-2">
        <div class="mb-4">
          <label for="numero_entregas">Número entregas:</label>
          <input type="text" name="numero_entregas" class="w-full border border-gray-300 rounded px-3 py-2" value="{{ $entregas->numero_entregas or old('numero_entregas')}}" />
        </div>
      </div>
    </div>

    <div class="flex flex-wrap">
      <div class="w-full md:w-5/6 md:col-start-2">
        @if ($entregas->exists)
        @php
        $fecha = date("d-m-Y",strtotime($entregas->fecha_entregas));
        @endphp
        @else
        @php
        $fecha = $entregas->fecha_entregas;
        @endphp
        @endif
        <div class="mb-4">
          <label for="fecha_entregas">Fecha :</label>
          <input type="text" name="fecha_entregas" id="datepicker" class="w-full border border-gray-300 rounded px-3 py-2" value="{{ $fecha or old('fecha_entregas')}}" />
        </div>
      </div>
    </div>

    <input type="hidden" name="factura_id" value="{{ $facturas->id }}">
    <input type="hidden" name="ffactura" value="{{ $facturas->fecha }}">

    <br>
    <div class="flex flex-wrap">
      <div class="w-full md:w-5/6 md:col-start-2">
        <div class="mb-4">
          <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Grabar</button>
        </div>
      </div>
    </div>

  </form>
</div>
</div>
