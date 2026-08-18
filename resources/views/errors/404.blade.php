@extends('layouts.error')

@section('title', 'Página no encontrada | ElectroStore')

@section('content')

    @include('errors.partials.error-content', [
        'code' => '404',
        'icon' => 'bi bi-search',
        'title' => 'Página no encontrada',
        'description' => 'La página que intentas visitar no existe, fue movida o la dirección es incorrecta.',
    ])
@endsection
