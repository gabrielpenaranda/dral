@extends('dralf.layouts.base')

@section('title', 'Prueba Diluente')



@section('content')
    @include('dralf.pruebalisantes._show', ['pruebalisantes' => $pruebalisantes])
@endsection

