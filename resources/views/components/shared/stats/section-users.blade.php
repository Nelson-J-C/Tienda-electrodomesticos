<div class="electro-stat-user-section">
    <div class="electro-stat-user-section-title">
        <h3 class="electro-stat-card__value">Usuarios</h3>
    </div>
    <div class="electro-stat-user-section-cards">
        @if (auth()->user()->role === 'system' || auth()->user()->role === 'admin')
            <form action="{{ route(session('viewRoute') . '.users.filter') }}" method="POST">
                @csrf
                @method('POST')
                <input type="hidden" name="filter" value="all">
                <button type="submit" class="electro-stat-card-link">
                    <x-ui.card>
                        <div class="electro-stat-card">
                            <div class="electro-stat-card__icon">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div>
                                <p class="electro-stat-card__label">Total Usuarios</p>
                                <h3 class="electro-stat-card__value">
                                    {{ auth()->user()->countUsers($role) }}
                                </h3>
                            </div>
                        </div>
                    </x-ui.card>
                </button>
            </form>

            <form action="{{ route(session('viewRoute') . '.users.filter') }}" method="POST">
                @csrf
                @method('POST')
                <input type="hidden" name="filter" value="active">
                <button type="submit" class="electro-stat-card-link">
                    <x-ui.card>
                        <div class="electro-stat-card">
                            <div class="electro-stat-card__icon">
                                <i class="bi bi-person-check-fill" style="color: rgb(0, 255, 76)"></i>
                            </div>
                            <div>
                                <p class="electro-stat-card__label">Usuarios Activos</p>
                                <h3 class="electro-stat-card__value">
                                    {{ auth()->user()->activeUsersCount($role) }}
                                </h3>
                            </div>
                        </div>
                    </x-ui.card>
                </button>
            </form>

            <form action="{{ route(session('viewRoute') . '.users.filter') }}" method="POST">
                @csrf
                @method('POST')
                <input type="hidden" name="filter" value="inactive">
                <button type="submit" class="electro-stat-card-link">
                    <x-ui.card>
                        <div class="electro-stat-card">
                            <div class="electro-stat-card__icon">
                                <i class="bi bi-person-x-fill" style="color: rgb(255, 23, 23)"></i>
                            </div>
                            <div>
                                <p class="electro-stat-card__label">Usuarios Inactivos</p>
                                <h3 class="electro-stat-card__value">
                                    {{ auth()->user()->inactiveUsersCount($role) }}
                                </h3>
                            </div>
                        </div>
                    </x-ui.card>
                </button>
            </form>
        @endif
    </div>
</div>
