@extends('layouts.system')

@section('title', 'System View Users')

@section('page-title', 'System View Users')

@section('content')

    <div class="electro-page-grid">

        <!--    Users Section     -->
        @include('components.shared.users.view', ['role' => auth()->user()->role])

    </div>
@endsection
