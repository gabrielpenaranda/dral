@extends('dralf.layouts.base')

@section('title', 'Crear de Entrega de Producto')



@section('content')
  @include('dralf.entrega._formdelivery', ['entrega' => $entrega, 'detallefactura' => $detallefactura, 'modulo' => $modulo])
@endsection

