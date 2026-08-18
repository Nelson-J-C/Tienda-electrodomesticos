<header class="electro-app-header">

    <div class="electro-app-header__left">
        <h1 class="electro-app-header__title">
            @yield('page-title', 'Dashboard')
        </h1>
    </div>

    <div class="electro-app-header__right">
        <div class="electro-user-menu">
            <div class="electro-user-menu__info">
                <span class="electro-user-menu__name">
                    {{ auth()->user()->name . ' ' . auth()->user()->last_name }}
                </span>
            </div>
        </div>
        @include('components.theme-switcher')
    </div>

</header>
