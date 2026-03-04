@extends('dralf.layouts.base')

@section('title', 'Prueba')



@section('content')
    @include('dralf.prueba._show', ['prueba' => $prueba])
@endsection

