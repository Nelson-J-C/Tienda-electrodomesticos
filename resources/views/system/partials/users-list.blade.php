@extends('layouts.system')

@section('title', 'System Users')

@section('page-title', 'System Users')

@section('content')

    <div class="electro-page-grid">
        <!--    Users Section     -->

        @include('components.shared.users.users-list', ['role' => auth()->user()->role])

    </div>
@endsection
