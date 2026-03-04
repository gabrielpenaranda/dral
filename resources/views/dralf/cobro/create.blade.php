@extends('dralf.layouts.base')

@section('title', 'Crear Cobro')



@section('content')
    @include('dralf.cobro._form', [ 'factura' => $factura, 'cobro' => $cobro, 'modulo' => $modulo ])
@endsection

