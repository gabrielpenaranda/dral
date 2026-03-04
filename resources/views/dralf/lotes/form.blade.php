@extends('dralf.layouts.base')

@section('title')
    {{ $titulo }}
@endsection



@section('content')
    @include('dralf.lotes._form', [ 'lotes' => $lotes, 'productos' => $productos, 'depositos' => $depositos ])
@endsection

