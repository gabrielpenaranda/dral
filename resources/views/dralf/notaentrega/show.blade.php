@extends('dralf.layouts.base')

@section('title', 'Ver Nota de Entrega')



@section('content')
    @include('dralf.notaentrega._show', ['factura' => $factura , 'detallefactura' => $detallefactura, 'modulo' => $modulo])
@endsection

