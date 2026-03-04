@extends('dralf.layouts.base')

@section('title')
    {{ $titulo }}
@endsection



@section('content')
    @include('dralf.tipopersonas._form', ['tipopersonas' => $tipopersonas])
@endsection

