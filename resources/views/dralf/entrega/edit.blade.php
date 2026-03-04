@extends('dralf.layouts.base')

@section('title', 'Editar de Entrega')



@section('content')
    @include('dralf.entrega._form', ['factura' => $factura, 'entrega' => $entrega])
@endsection


