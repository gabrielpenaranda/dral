@extends('dralf.layouts.base')

@section('title')
    {{ $titulo }}
@endsection



@section('content')
    @include('dralf.pruebaanticoagulantes._form', ['pruebaanticoagulantes' => $pruebaanticoagulantes, 'lotes' => $lotes])
@endsection

