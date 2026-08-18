@extends('layouts.admin')

@section('title', 'Admin View Users')

@section('page-title', 'Admin View Users')

@section('content')

    <div class="electro-page-grid">

        <!--    Users Section     -->
        @include('components.shared.users.view', ['role' => auth()->user()->role])

    </div>
@endsection
