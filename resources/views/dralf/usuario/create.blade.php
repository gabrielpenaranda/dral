@extends('admin.index')

@section('title', 'Crear Usuario')


@section('content')
    @include('admin.usuario._form', ['usuario' => $usuario])
@endsection

