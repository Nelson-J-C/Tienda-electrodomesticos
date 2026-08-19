@extends('layouts.admin')

@section('title', 'Admin Create User')

@section('page-title', 'Admin Create User')

@section('content')

    <div class="electro-page-grid">

        <!--    Users Section     -->
        @include('components.shared.users.create', ['role' => auth()->user()->role])

    </div>
@endsection
