@extends('layouts.error')

@section('title', 'Acceso denegado | ElectroStore')

@section('content')
    @include('errors.partials.error-content', [
        'code' => '403',
        'icon' => 'bi bi-shield-lock-fill',
        'title' => 'Acceso denegado',
        'description' => 'No tienes permisos para acceder a este recurso del sistema.',
    ])
@endsection
