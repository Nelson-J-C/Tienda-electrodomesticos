@extends('layouts.admin')

@section('title', 'Admin Categorias')

@section('page-title', 'Admin Categorias')

@section('content')
    <div class="electro-page-grid">

        <!--    Componente de categorías    -->
        @include('components.shared.categories.categories')

    </div>
@endsection
