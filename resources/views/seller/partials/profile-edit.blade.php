@extends('layouts.seller')

@section('title', 'Editar perfil Vendedor')

@section('page-title', 'Editar perfil Vendedor')

@section('content')
    <div class="electro-page-grid">

        <!--    Profile Section     -->
        @include('components.shared.profile.profile-edit')

    </div>
@endsection
