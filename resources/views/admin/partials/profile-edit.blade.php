@extends('layouts.admin')

@section('title', 'Editar perfil admin')

@section('page-title', 'Editar perfil admin')

@section('content')
    <div class="electro-page-grid">

        <!--    Profile Section     -->
        @include('components.shared.profile.profile-edit')

    </div>
@endsection
