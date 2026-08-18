@extends('layouts.seller')

@section('title', 'Vendedor Categorias')

@section('page-title', 'Vendedor Categorias')

@section('content')
    <div class="electro-page-grid">

        <!--    Componente de categorías    -->
        @include('components.shared.categories.categories')

    </div>
@endsection
