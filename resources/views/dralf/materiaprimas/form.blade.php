@extends('dralf.layouts.base')

@section('title')
    {{ $titulo }}
@endsection



@section('content')
    @include('dralf.materiaprimas._form', ['materiaprimas' => $materiaprimas, 'unidadmedidas' => $unidadmedidas])
@endsection

