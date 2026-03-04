@extends('dralf.layouts.base')

@section('title')
    {{ $titulo }}
@endsection



@section('content')
    @include('dralf.ciudades._form', ['ciudades' => $ciudades, 'estados' => $estados])
@endsection

