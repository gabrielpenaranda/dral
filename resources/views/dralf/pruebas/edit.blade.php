@extends('dralf.layouts.base')

@section('title', 'Editar Prueba')



@section('content')
    @include('dralf.prueba._form', ['prueba' => $prueba, 'lote' => $lote])
@endsection

