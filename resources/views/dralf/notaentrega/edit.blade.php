@extends('dralf.layouts.base')

@section('title', 'Editar Factura')



@section('content')
    @include('dralf.factura._form', [ 'factura' => $factura , 'cliente' => $cliente ])
@endsection

