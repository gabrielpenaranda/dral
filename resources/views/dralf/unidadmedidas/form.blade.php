@extends('dralf.layouts.base')

@section('title')
    {{ $titulo }}
@endsection



@section('content')
    @include('dralf.unidadmedidas._form', ['unidadmedidas' => $unidadmedidas])
@endsection

