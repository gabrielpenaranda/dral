@extends('dralf.layouts.base')

@section('title', 'Editar Item de Factura')



@section('content')
    @include('dralf.detallefactura._form', [ 'lote' => $lote, 'factura' => $factura , 'detallefactura' => $detallefactura ])
@endsection

