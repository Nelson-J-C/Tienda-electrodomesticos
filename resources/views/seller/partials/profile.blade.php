@extends('layouts.seller')

@section('title', 'Seller Profile')

@section('page-title', 'Seller Profile')

@section('content')
    <div class="electro-page-grid">

        <!--    Profile Section     -->
        @include('components.shared.profile.profile')

    </div>
@endsection
