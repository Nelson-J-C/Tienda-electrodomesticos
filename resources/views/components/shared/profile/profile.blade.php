<!-- Profile -->
<div class="electro-page-grid__item">
    <div class="electro-profile-grid">

        {{-- ── Columna izquierda: Avatar + info básica ── --}}
        <div class="electro-profile-avatar-card">

            <div class="electro-profile-avatar-card__header">
                <div class="electro-profile-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <p class="electro-profile-avatar__name">
                        {{ $user->name }} {{ $user->last_name }}
                    </p>
                    <p class="electro-profile-avatar__username">&#64;{{ $user->username }}</p>
                </div>
            </div>

            <div class="electro-profile-avatar-card__body">

                {{-- Badge de rol --}}
                @php
                    $roleLabels = [
                        'system' => ['label' => 'System', 'icon' => 'bi-shield-lock-fill', 'mod' => 'system'],
                        'admin' => ['label' => 'Administrador', 'icon' => 'bi-person-badge-fill', 'mod' => 'admin'],
                        'seller' => ['label' => 'Vendedor', 'icon' => 'bi-bag-check-fill', 'mod' => 'seller'],
                    ];
                    $roleInfo = $roleLabels[$user->role] ?? ['label' => $user->role, 'icon' => 'bi-person-fill', 'mod' => 'seller'];
                @endphp

                <span class="electro-profile-role-badge electro-profile-role-badge--{{ $roleInfo['mod'] }}">
                    <i class="bi {{ $roleInfo['icon'] }}"></i>
                    {{ $roleInfo['label'] }}
                </span>

                {{-- Estado activo / inactivo --}}
                <div class="electro-profile-status">
                    <span class="electro-profile-status__dot {{ $user->status ? '' : 'electro-profile-status__dot--inactive' }}"></span>
                    {{ $user->status ? 'Cuenta activa' : 'Cuenta inactiva' }}
                </div>

            </div>
        </div>

        {{-- ── Columna derecha: Datos del perfil ── --}}
        <div class="electro-profile-data-card">

            <div class="electro-profile-data-card__header">
                <h5 class="electro-profile-data-card__title">
                    <i class="bi bi-person-lines-fill"></i>
                    Información del perfil
                </h5>
                <a href="{{ route($user->role . '.profile.edit', Crypt::encryptString($user->id)) }}" class="electro-profile-edit-btn">
                    <i class="bi bi-pencil-square"></i>
                    Editar perfil
                </a>
            </div>

            <div class="electro-profile-data-card__body">
                <div class="electro-profile-form">

                    {{-- Nombre --}}
                    <div class="electro-profile-form__field">
                        <span class="electro-profile-form__label">Nombre</span>
                        <div class="electro-profile-form__value">
                            <i class="bi bi-person-fill"></i>
                            {{ $user->name }}
                        </div>
                    </div>

                    {{-- Apellido --}}
                    <div class="electro-profile-form__field">
                        <span class="electro-profile-form__label">Apellido</span>
                        <div class="electro-profile-form__value">
                            <i class="bi bi-person-fill"></i>
                            {{ $user->last_name }}
                        </div>
                    </div>

                    {{-- Username --}}
                    <div class="electro-profile-form__field">
                        <span class="electro-profile-form__label">Usuario</span>
                        <div class="electro-profile-form__value">
                            <i class="bi bi-at"></i>
                            {{ $user->username }}
                        </div>
                    </div>

                    {{-- Teléfono --}}
                    <div class="electro-profile-form__field">
                        <span class="electro-profile-form__label">Teléfono</span>
                        <div class="electro-profile-form__value">
                            <i class="bi bi-telephone-fill"></i>
                            {{ $user->phone ?? '—' }}
                        </div>
                    </div>

                    {{-- Email (ancho completo) --}}
                    <div class="electro-profile-form__field electro-profile-form__field--full">
                        <span class="electro-profile-form__label">Correo electrónico</span>
                        <div class="electro-profile-form__value">
                            <i class="bi bi-envelope-fill"></i>
                            {{ $user->email }}
                        </div>
                    </div>

                    {{-- Fecha de registro (ancho completo) --}}
                    <div class="electro-profile-form__field electro-profile-form__field--full">
                        <span class="electro-profile-form__label">Miembro desde</span>
                        <div class="electro-profile-form__value">
                            <i class="bi bi-calendar3"></i>
                            {{ \Carbon\Carbon::parse($user->created_at)->translatedFormat('d \d\e F \d\e Y') }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
