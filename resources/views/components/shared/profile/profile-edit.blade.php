{{-- Profile Edit --}}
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

        {{-- ── Columna derecha: Formulario de edición ── --}}
        <div class="electro-profile-data-card">

            <div class="electro-profile-data-card__header">
                <h5 class="electro-profile-data-card__title">
                    <i class="bi bi-pencil-square"></i>
                    Editar perfil
                </h5>
                <!--
                <a href="{ route($user->role . '.profile') }}" class="electro-pedit-cancel-btn">
                    <i class="bi bi-arrow-left"></i>
                    Cancelar
                </a>
                -->
            </div>

            <div class="electro-profile-data-card__body">

                {{-- Alertas de errores de validación --}}
                @if ($errors->any())
                    <div class="electro-alert electro-alert--error" role="alert">
                        <i class="bi bi-exclamation-triangle-fill electro-alert__icon"></i>
                        <div>
                            <span class="electro-alert__title">Por favor, corrige los errores:</span>
                            <ul class="electro-alert__list">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                {{-- Alerta de éxito --}}
                @if (session('success'))
                    <div class="electro-alert electro-alert--success" role="alert">
                        <i class="bi bi-check-circle-fill electro-alert__icon electro-alert__icon--success"></i>
                        <div>
                            <span class="electro-alert__title">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                {{-- Formulario --}}
                <form id="profile-edit-form" action="{{ route($user->role . '.profile.update', Crypt::encryptString($user->id)) }}" method="POST" class="electro-pedit-form" novalidate>
                    @csrf
                    @method('PUT')

                    {{-- ── Fila 1: Nombre + Apellido ── --}}
                    <div class="electro-pedit-row">

                        {{-- Nombre --}}
                        <div class="electro-pedit-field">
                            <label for="pedit-name" class="electro-pedit-label">
                                Nombre
                            </label>
                            <div class="electro-pedit-input-wrap">
                                <i class="bi bi-person-fill electro-pedit-input-icon"></i>
                                <input type="text" id="pedit-name" name="name" class="electro-pedit-input @error('name') electro-pedit-input--invalid @enderror" value="{{ old('name', $user->name) }}" placeholder="Ingresa tu nombre" autocomplete="given-name" required>
                            </div>
                            @error('name')
                                <span class="electro-pedit-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        {{-- Apellido --}}
                        <div class="electro-pedit-field">
                            <label for="pedit-last-name" class="electro-pedit-label">
                                Apellido
                            </label>
                            <div class="electro-pedit-input-wrap">
                                <i class="bi bi-person-fill electro-pedit-input-icon"></i>
                                <input type="text" id="pedit-last-name" name="last_name" class="electro-pedit-input @error('last_name') electro-pedit-input--invalid @enderror" value="{{ old('last_name', $user->last_name) }}" placeholder="Ingresa tu apellido" autocomplete="family-name" required>
                            </div>
                            @error('last_name')
                                <span class="electro-pedit-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                    </div>{{-- /fila 1 --}}

                    {{-- ── Fila 2: Username + Teléfono ── --}}
                    <div class="electro-pedit-row">

                        {{-- Username --}}
                        <div class="electro-pedit-field">
                            <label for="pedit-username" class="electro-pedit-label">
                                Nombre de usuario
                            </label>
                            <div class="electro-pedit-input-wrap">
                                <i class="bi bi-at electro-pedit-input-icon"></i>
                                <input type="text" id="pedit-username" name="username" class="electro-pedit-input @error('username') electro-pedit-input--invalid @enderror" value="{{ old('username', $user->username) }}" placeholder="nombre_de_usuario" autocomplete="username" required>
                            </div>
                            @error('username')
                                <span class="electro-pedit-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        {{-- Teléfono --}}
                        <div class="electro-pedit-field">
                            <label for="pedit-phone" class="electro-pedit-label">
                                Teléfono
                                <span class="electro-pedit-label__optional">(opcional)</span>
                            </label>
                            <div class="electro-pedit-input-wrap">
                                <i class="bi bi-telephone-fill electro-pedit-input-icon"></i>
                                <input type="tel" id="pedit-phone" name="phone" class="electro-pedit-input @error('phone') electro-pedit-input--invalid @enderror" value="{{ old('phone', $user->phone) }}" placeholder="+58 412 000 0000" autocomplete="tel">
                            </div>
                            @error('phone')
                                <span class="electro-pedit-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                    </div>{{-- /fila 2 --}}

                    {{-- ── Email (ancho completo) ── --}}
                    <div class="electro-pedit-field electro-pedit-field--full">
                        <label for="pedit-email" class="electro-pedit-label">
                            Correo electrónico
                        </label>
                        <div class="electro-pedit-input-wrap">
                            <i class="bi bi-envelope-fill electro-pedit-input-icon"></i>
                            <input type="email" id="pedit-email" name="email" class="electro-pedit-input @error('email') electro-pedit-input--invalid @enderror" value="{{ old('email', $user->email) }}" placeholder="correo@ejemplo.com" autocomplete="email" required>
                        </div>
                        @error('email')
                            <span class="electro-pedit-error">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    {{-- ── Divisor de sección contraseña ── --}}
                    <div class="electro-pedit-divider">
                        <span class="electro-pedit-divider__label">
                            <i class="bi bi-lock-fill"></i>
                            Cambiar contraseña
                        </span>
                        <span class="electro-pedit-divider__hint">Deja en blanco para mantener la contraseña actual</span>
                    </div>

                    {{-- ── Fila 3: Nueva contraseña + Confirmar ── --}}
                    <div class="electro-pedit-row">

                        {{-- Nueva contraseña --}}
                        <div class="electro-pedit-field">
                            <label for="pedit-password" class="electro-pedit-label">
                                Nueva contraseña
                            </label>
                            <div class="electro-pedit-input-wrap">
                                <i class="bi bi-lock-fill electro-pedit-input-icon"></i>
                                <input type="password" id="pedit-password" name="password" class="electro-pedit-input @error('password') electro-pedit-input--invalid @enderror" placeholder="••••••••" autocomplete="new-password">
                                <button type="button" class="electro-pedit-toggle-pw" aria-label="Mostrar u ocultar contraseña" data-target="pedit-password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <span class="electro-pedit-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        {{-- Confirmar contraseña --}}
                        <div class="electro-pedit-field">
                            <label for="pedit-password-confirm" class="electro-pedit-label">
                                Confirmar contraseña
                            </label>
                            <div class="electro-pedit-input-wrap">
                                <i class="bi bi-lock-fill electro-pedit-input-icon"></i>
                                <input type="password" id="pedit-password-confirm" name="password_confirmation" class="electro-pedit-input" placeholder="••••••••" autocomplete="new-password">
                                <button type="button" class="electro-pedit-toggle-pw" aria-label="Mostrar u ocultar confirmación" data-target="pedit-password-confirm">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                    </div>{{-- /fila 3 --}}

                    {{-- ── Acciones del formulario ── --}}
                    <div class="electro-pedit-actions">
                        <a href="{{ route($user->role . '.profile') }}" class="electro-pedit-cancel-btn electro-pedit-cancel-btn--lg">
                            <i class="bi bi-x-lg"></i>
                            Cancelar
                        </a>
                        <button type="submit" class="electro-pedit-submit-btn">
                            <i class="bi bi-check-lg electro-pedit-submit-btn__icon"></i>
                            Guardar cambios
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>
