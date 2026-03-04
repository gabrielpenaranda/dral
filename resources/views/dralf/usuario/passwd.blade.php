@extends('admin.index')

@section('title', 'Cambiar Contraseña')


@section('content')
    @include('admin.usuario._formpasswd', ['usuario' => $usuario])
@endsection

