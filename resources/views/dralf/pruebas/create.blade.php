@extends('dralf.layouts.base')

@section('title', 'Crear Prueba')



@section('content')
    @include('dralf.prueba._form', ['prueba' => $prueba, 'lote' => $lote])
@endsection

