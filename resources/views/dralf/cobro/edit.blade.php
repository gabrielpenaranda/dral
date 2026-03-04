@extends('dralf.layouts.base')

@section('title', 'Editar Cobro')



@section('content')
    @include('dralf.cobro._form', [ 'factura' => $factura, 'cobro' => $cobro ])
@endsection

