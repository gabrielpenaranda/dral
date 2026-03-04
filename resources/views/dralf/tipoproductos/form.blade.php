@extends('dralf.layouts.base')

@section('title')
    {{ $titulo }}
@endsection



@section('content')
    @include('dralf.tipoproductos._form', ['tipoproductos' => $tipoproductos])
@endsection

