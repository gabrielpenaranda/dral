@extends('dralf.layouts.base')

@section('title')
    {{ $titulo }}
@endsection



@section('content')
    @include('dralf.productos._form', ['productos' => $productos, 'unidadmedidas' => $unidadmedidas, 'tipoproductos' => $tipoproductos, 'prueba' => $prueba])
@endsection

