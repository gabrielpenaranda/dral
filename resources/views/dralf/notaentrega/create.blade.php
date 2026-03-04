@extends('dralf.layouts.base')

@section('title', 'Crear Factura')



@section('content')
    @include('dralf.notaentrega._form', [ 'factura' => $factura , 'cliente' => $cliente, 'modulo' => $modulo ])
@endsection

