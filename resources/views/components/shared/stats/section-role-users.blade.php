<div class="electro-stat-user-section">
    <div class="electro-stat-user-section-title">
        <h3 class="electro-stat-card__value">Usuarios por rol</h3>
    </div>
    <div class="electro-stat-user-section-cards">

        @if (auth()->user()->role === 'system')
            <form action="{{ route(session('viewRoute') . '.users.filter') }}" method="POST">
                @csrf
                @method('POST')
                <input type="hidden" name="filterUserRole" value="system">
                <button type="submit" class="electro-stat-card-link">
                    <x-ui.card>
                        <div class="electro-stat-card">
                            <div class="electro-stat-card__icon">
                                <i class="bi bi-shield-lock-fill"></i>
                            </div>
                            <div>
                                <p class="electro-stat-card__label">Usuarios System</p>
                                <h3 class="electro-stat-card__value">
                                    {{ auth()->user()->usersCountByRole('system') }}
                                </h3>
                            </div>
                        </div>
                    </x-ui.card>
                </button>
            </form>
        @endif

        @if (auth()->user()->role === 'system' || auth()->user()->role === 'admin')
            <form action="{{ route(session('viewRoute') . '.users.filter') }}" method="POST">
                @csrf
                @method('POST')
                <input type="hidden" name="filterUserRole" value="admin">
                <button type="submit" class="electro-stat-card-link">
                    <x-ui.card>
                        <div class="electro-stat-card">
                            <div class="electro-stat-card__icon">
                                <i class="bi bi-gear-fill"></i>
                            </div>
                            <div>
                                <p class="electro-stat-card__label">Usuarios Admin</p>
                                <h3 class="electro-stat-card__value">
                                    {{ auth()->user()->usersCountByRole('admin') }}
                                </h3>
                            </div>
                        </div>
                    </x-ui.card>
                </button>
            </form>

            <form action="{{ route(session('viewRoute') . '.users.filter') }}" method="POST">
                @csrf
                @method('POST')
                <input type="hidden" name="filterUserRole" value="seller">
                <button type="submit" class="electro-stat-card-link">
                    <x-ui.card>
                        <div class="electro-stat-card">
                            <div class="electro-stat-card__icon">
                                <i class="bi bi-cart-fill"></i>
                            </div>
                            <div>
                                <p class="electro-stat-card__label">Usuarios Seller</p>
                                <h3 class="electro-stat-card__value">
                                    {{ auth()->user()->usersCountByRole('seller') }}
                                </h3>
                            </div>
                        </div>
                    </x-ui.card>
                </button>
            </form>
        @endif
    </div>
</div>
