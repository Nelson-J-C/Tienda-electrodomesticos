@props(['role'])
<aside class="electro-sidebar" id="electroSidebar">
    <div class="electro-sidebar__brand">
        <img src="{{ asset('images/logo.png') }}" alt="ElectroStore" class="electro-sidebar__logo">
        <div>
            <h2 class="electro-sidebar__title">ElectroStore</h2>
            <p class="electro-sidebar__subtitle">Rol: {{ strtoupper($role) }} </p>
        </div>
    </div>
    <nav class="electro-sidebar__nav">
        @if ($role === 'system')
            <a href="{{ route('system.profile') }}" class="electro-sidebar__link">
                <i class="bi bi-person-fill"></i>
                <span>Profile</span>
            </a>
            <a href="{{ route('system.dashboard') }}" class="electro-sidebar__link">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('system.users') }}" class="electro-sidebar__link">
                <i class="bi bi-people-fill"></i>
                <span>Usuarios</span>
            </a>
            <a href="#" class="electro-sidebar__link">
                <i class="bi bi-shield-lock-fill"></i>
                <span>Auditoría</span>
            </a>
        @elseif($role === 'admin')
            <a href="{{ route('admin.profile') }}" class="electro-sidebar__link">
                <i class="bi bi-person-fill"></i>
                <span>Profile</span>
            </a>
            <a href="{{ route('admin.dashboard') }}" class="electro-sidebar__link">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.categories') }}" class="electro-sidebar__link">
                <i class="bi bi-tags-fill"></i>
                <span>Categorías</span>
            </a>
            <a href="#" class="electro-sidebar__link">
                <i class="bi bi-box-seam-fill"></i>
                <span>Productos</span>
            </a>
            <a href="#" class="electro-sidebar__link">
                <i class="bi bi-receipt-cutoff"></i>
                <span>Ventas</span>
            </a>
            <a href="#" class="electro-sidebar__link">
                <i class="bi bi-cash-stack"></i>
                <span>Gastos</span>
            </a>
            <a href="{{ route('admin.users') }}" class="electro-sidebar__link">
                <i class="bi bi-people-fill"></i>
                <span>Usuarios</span>
            </a>
        @elseif($role === 'seller')
            <a href="{{ route('seller.profile') }}" class="electro-sidebar__link">
                <i class="bi bi-person-fill"></i>
                <span>Profile</span>
            </a>
            <a href="{{ route('seller.dashboard') }}" class="electro-sidebar__link">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('seller.categories') }}" class="electro-sidebar__link">
                <i class="bi bi-tags-fill"></i>
                <span>Categorías</span>
            </a>
            <a href="#" class="electro-sidebar__link">
                <i class="bi bi-box-seam-fill"></i>
                <span>Productos</span>
            </a>
            <a href="#" class="electro-sidebar__link">
                <i class="bi bi-cart-check-fill"></i>
                <span>Mis Ventas</span>
            </a>
            <a href="#" class="electro-sidebar__link">
                <i class="bi bi-currency-dollar"></i>
                <span>Comisiones</span>
            </a>
            <a href="#" class="electro-sidebar__link">
                <i class="bi bi-calendar-check-fill"></i>
                <span>Asistencia</span>
            </a>
        @endif
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="electro-logout-button">
                <i class="bi bi-box-arrow-right"></i>
                <span>Cerrar Sesión</span>
            </button>
        </form>
    </nav>
</aside>
