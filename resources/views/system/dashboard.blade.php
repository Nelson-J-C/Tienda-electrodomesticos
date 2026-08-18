@extends('layouts.system')

@section('title', 'System Dashboard')

@section('page-title', 'System Dashboard')

@section('content')
    <div class="electro-page-grid">

        <!--    Cards User Section      -->
        @include('components.shared.stats.section-users', ['role' => auth()->user()->role])

        <!--    Cards User Role Section      -->
        @include('components.shared.stats.section-role-users', ['role' => auth()->user()->role])

    </div>
@endsection
