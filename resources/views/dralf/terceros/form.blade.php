@extends('dralf.layouts.base')

@section('title')
    {{ $titulo }}
@endsection



@section('content')
    @include('dralf.terceros._form', ['ciudades' => $ciudades])
@endsection

