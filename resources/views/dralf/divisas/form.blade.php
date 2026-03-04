@extends('dralf.layouts.base')

@section('title')
    {{ $titulo }}
@endsection



@section('content')
    @include('dralf.divisas._form', ['divisas' => $divisas])
@endsection

