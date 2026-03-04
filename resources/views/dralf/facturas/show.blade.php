@extends('dralf.layouts.base')

@section('title')
    {{ $titulo ?? '' }}
@endsection



@section('content')
    @include('dralf.facturas._show', [ 'facturas' => $facturas , 'detallefacturas' => $detallefacturas, 'modulo' => $modulo])
@endsection

