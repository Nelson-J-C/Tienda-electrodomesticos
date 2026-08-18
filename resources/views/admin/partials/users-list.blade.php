@extends('layouts.admin')

@section('title', 'Admin Users')

@section('page-title', 'Admin Users')

@section('content')
    <div class="electro-page-grid">

        <!--    Users Section     -->
        @include('components.shared.users.users-list', ['role' => auth()->user()->role])

    </div>
@endsection
