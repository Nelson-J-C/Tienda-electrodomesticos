@extends('layouts.error')

@section('title', 'Error interno | ElectroStore')

@section('content')
    @include('errors.partials.error-content', [
        'code' => '500',
        'icon' => 'bi bi-cpu-fill',
        'title' => 'Error interno del servidor',
        'description' => 'Ocurrió un problema inesperado mientras procesábamos tu solicitud. Inténtalo nuevamente en unos minutos.',
    ])
@endsection
