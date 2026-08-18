@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('page-title', 'Admin Dashboard')

@section('content')
    <div class="electro-page-grid">

        <!--    Cards User Section      -->
        @include('components.shared.stats.section-users', ['role' => auth()->user()->role])

        <!--    Cards User Role Section      -->
        @include('components.shared.stats.section-role-users', ['role' => auth()->user()->role])

    </div>
@endsection
