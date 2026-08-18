@extends('layouts.system')

@section('title', 'System Profile')

@section('page-title', 'System Profile')

@section('content')
    <div class="electro-page-grid">

        <!--    Profile Section     -->
        @include('components.shared.profile.profile')

    </div>
@endsection
