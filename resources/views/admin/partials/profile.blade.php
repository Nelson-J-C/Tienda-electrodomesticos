@extends('layouts.admin')

@section('title', 'Admin Profile')

@section('page-title', 'Admin Profile')

@section('content')
    <div class="electro-page-grid">

        <!--    Profile Section     -->
        @include('components.shared.profile.profile')

    </div>
@endsection
