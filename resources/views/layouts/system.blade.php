<!DOCTYPE html>
<html lang="es" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ElectroStore - System')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>

<body class="electro-app-layout">
    @php
        session(['viewRoute' => ($role = auth()->user()->role)]);
    @endphp

    <div class="electro-app-shell">
        {{-- Mobile overlay --}}
        <div class="electro-sidebar-overlay" id="electroSidebarOverlay"></div>

        {{-- Sidebar --}}
        <x-app.sidebar role="system" />

        <div class="electro-app-shell__content">

            {{-- Mobile / Tablet header --}}
            <header class="electro-mobile-header">
                <div class="electro-mobile-header__left">
                    <button class="electro-sidebar-toggle" id="electroSidebarToggle" type="button" aria-label="Open sidebar menu">
                        <i class="bi bi-list"></i>
                    </button>
                    <span class="electro-mobile-header__title">
                        ElectroStore
                    </span>
                </div>
                <div class="electro-mobile-header__right">
                    @include('components.theme-switcher')
                </div>

            </header>

            {{-- Header --}}
            <x-app.header />

            {{-- Content --}}
            <main class="electro-app-main">
                @yield('content')
            </main>
        </div>

    </div>

    @vite(['resources/js/app.js', 'resources/js/theme.js', 'resources/js/components/app-sidebar.js', 'resources/js/components/password-show-hidden.js', 'resources/js/components/user-create-password-toggle.js'])

</body>

</html>
