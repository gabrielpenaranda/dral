@extends('dralf.layouts.base')

@section('title', 'Prueba Rinse')



@section('content')
    @include('dralf.pruebarinses._show', ['pruebarinses' => $pruebarinses])
@endsection

