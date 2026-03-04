@extends('dralf.layouts.base')

@section('title', 'Prueba Diluente')



@section('content')
    @include('dralf.pruebadiluentes._show', ['pruebadiluentes' => $pruebadiluentes])
@endsection

