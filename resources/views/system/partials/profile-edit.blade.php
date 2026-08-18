@extends('layouts.system')

@section('title', 'Editar perfil System')

@section('page-title', 'Editar perfil System')

@section('content')
    <div class="electro-page-grid">

        <!--    Profile Section     -->
        @include('components.shared.profile.profile-edit')

    </div>
@endsection
