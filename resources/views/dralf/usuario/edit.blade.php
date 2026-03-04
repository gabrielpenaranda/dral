@extends('admin.index')

@section('title', 'Editar Usuario')


@section('content')
    @include('admin.usuario._form', ['usuario' => $usuario])
@endsection

