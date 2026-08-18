@extends('layouts.auth')

@section('title', 'Login | ElectroStore')

@section('content')

    <main class="electro-auth-layout">

        <section class="electro-auth-card">

            {{-- Header --}}
            <header class="electro-auth-card__header">

                <img src="{{ asset('images/logo.png') }}" alt="ElectroStore Logo" class="electro-auth-card__logo">
                <h1 class="electro-auth-card__title">ElectroStore</h1>
                <p class="electro-auth-card__subtitle">
                    Appliance Management System
                </p>
            </header>

            {{-- Content --}}
            <div class="electro-auth-card__body">

                {{-- Error messages --}}
                @if ($errors->any())
                    <div class="electro-alert electro-alert--error" role="alert">

                        <div class="electro-alert__icon">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>

                        <div class="electro-alert__content">
                            <strong class="electro-alert__title">
                                Authentication Error
                            </strong>
                            <ul class="electro-alert__list">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="electro-auth-form">
                    @csrf
                    {{-- Username --}}
                    <div class="electro-form-field">
                        <label for="username" class="electro-form-field__label">
                            Username
                        </label>

                        <div class="electro-input-wrapper">
                            <i class="bi bi-person-fill electro-input-wrapper__icon"></i>
                            <input id="username" name="username" type="text" value="{{ old('username') }}" class="electro-form-input" placeholder="Enter your username" autocomplete="username" required autofocus>
                        </div>
                    </div>

                    {{-- Password --}}
                    <div class="electro-form-field">
                        <label for="password" class="electro-form-field__label">
                            Password
                        </label>

                        <div class="electro-input-wrapper">
                            <i class="bi bi-lock-fill electro-input-wrapper__icon"></i>
                            <input id="password" name="password" type="password" class="electro-form-input @error('password') electro-form-input--invalid @enderror" placeholder="Enter your password" autocomplete="current-password" required>
                        </div>

                        @error('password')
                            <span class="electro-form-field__error">
                                <i class="bi bi-exclamation-circle"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    {{-- Options --}}
                    <div class="electro-auth-form__options">

                        <label class="electro-checkbox">
                            <input type="checkbox" name="remember" class="electro-checkbox__input">
                            <span class="electro-checkbox__box"></span>
                            <span class="electro-checkbox__label">
                                Keep me signed in
                            </span>
                        </label>

                        <a href="#" class="electro-auth-form__link">
                            Forgot password?
                        </a>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="electro-primary-button">
                        <i class="bi bi-box-arrow-in-right electro-primary-button__icon"></i>
                        Sign In
                    </button>
                </form>
            </div>
        </section>
    </main>
@endsection
