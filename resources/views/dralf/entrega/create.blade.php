@extends('dralf.layouts.base')

@section('title', 'Crear Entrega')



@section('content')
@include('dralf.entrega._form', ['facturas' => $facturas, 'entregas' => $entregas, 'modulo' => $modulo])
@endsection

