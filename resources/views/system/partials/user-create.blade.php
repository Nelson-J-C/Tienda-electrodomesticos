@extends('layouts.system')

@section('title', 'System Create User')

@section('page-title', 'System Create User')

@section('content')

    <div class="electro-page-grid">

        <!--    Users Section     -->
        @include('components.shared.users.create', ['role' => auth()->user()->role])

    </div>
@endsection
