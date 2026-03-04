@extends('dralf.layouts.base')

@section('title')
    {{ $titulo }}
@endsection



@section('content')
    @include('dralf.pruebadiluentes._form', ['pruebadiluentes' => $pruebadiluentes, 'lotes' => $lotes])
@endsection

