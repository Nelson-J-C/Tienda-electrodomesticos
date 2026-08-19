{{-- User Create --}}
<div class="electro-page-grid__item">
    <div class="electro-ucreate-layout">

        {{-- ── Columna izquierda: Panel informativo ── --}}
        <div class="electro-ucreate-side-panel">

            <div class="electro-ucreate-side-panel__header">
                <div class="electro-ucreate-side-avatar">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <div>
                    <p class="electro-ucreate-side-panel__title">Nuevo Usuario</p>
                    <p class="electro-ucreate-side-panel__subtitle">Completa el formulario para registrar un nuevo usuario en el sistema.</p>
                </div>
            </div>

            <div class="electro-ucreate-side-panel__body">

                {{-- Info de campos --}}
                <div class="electro-ucreate-info-block">
                    <div class="electro-ucreate-info-block__item">
                        <i class="bi bi-person-badge-fill"></i>
                        <span>Elige el <strong>rol</strong> adecuado según las funciones del usuario.</span>
                    </div>
                    <div class="electro-ucreate-info-block__item">
                        <i class="bi bi-shield-lock-fill"></i>
                        <span>La <strong>contraseña</strong> debe tener al menos 8 caracteres.</span>
                    </div>
                    <div class="electro-ucreate-info-block__item">
                        <i class="bi bi-cash-stack"></i>
                        <span>Selecciona el <strong>tipo de salario</strong> y el monto correspondiente.</span>
                    </div>
                    <div class="electro-ucreate-info-block__item">
                        <i class="bi bi-toggle-on"></i>
                        <span>El <strong>estado</strong> determina si el usuario podrá iniciar sesión.</span>
                    </div>
                </div>

                {{-- Roles disponibles --}}
                <div class="electro-ucreate-roles-preview">
                    <span class="electro-ucreate-roles-preview__label">Roles disponibles</span>
                    <div class="electro-ucreate-roles-preview__list">
                        @if (auth()->user()->role === 'system')
                            <span class="electro-ucreate-role-chip electro-ucreate-role-chip--system">
                                <i class="bi bi-shield-lock-fill"></i> System
                            </span>
                        @endif
                        <span class="electro-ucreate-role-chip electro-ucreate-role-chip--admin">
                            <i class="bi bi-person-badge-fill"></i> Admin
                        </span>
                        <span class="electro-ucreate-role-chip electro-ucreate-role-chip--seller">
                            <i class="bi bi-bag-check-fill"></i> Vendedor
                        </span>
                    </div>
                </div>

            </div>
        </div>

        {{-- ── Columna derecha: Formulario ── --}}
        <div class="electro-ucreate-form-card">

            <div class="electro-ucreate-form-card__header">
                <h5 class="electro-ucreate-form-card__title">
                    <i class="bi bi-person-plus-fill"></i>
                    Crear Usuario
                </h5>
                {{-- <a href="{{ route(session('viewRoute') . '.users') }}" class="electro-ucreate-cancel-btn">
                    <i class="bi bi-arrow-left"></i>
                    Volver
                </a> --}}
            </div>

            <div class="electro-ucreate-form-card__body">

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
                <form id="ucreate-form" action="{{ route(session('viewRoute') . '.user.store') }}" method="POST" class="electro-ucreate-form" novalidate>
                    @csrf

                    {{-- ── Sección: Información personal ── --}}
                    <div class="electro-ucreate-section-divider">
                        <span class="electro-ucreate-section-divider__label">
                            <i class="bi bi-person-fill"></i>
                            Información Personal
                        </span>
                    </div>

                    {{-- Fila 1: Nombre + Apellido --}}
                    <div class="electro-ucreate-row">

                        {{-- Nombre --}}
                        <div class="electro-ucreate-field">
                            <label for="ucreate-name" class="electro-ucreate-label">
                                Nombre <span class="electro-ucreate-label__required">*</span>
                            </label>
                            <div class="electro-ucreate-input-wrap">
                                <i class="bi bi-person-fill electro-ucreate-input-icon"></i>
                                <input type="text" id="ucreate-name" name="name" class="electro-ucreate-input @error('name') electro-ucreate-input--invalid @enderror" value="{{ old('name') }}" placeholder="Nombre (s)" autocomplete="given-name" required>
                            </div>
                            @error('name')
                                <span class="electro-ucreate-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        {{-- Apellido --}}
                        <div class="electro-ucreate-field">
                            <label for="ucreate-last-name" class="electro-ucreate-label">
                                Apellido <span class="electro-ucreate-label__required">*</span>
                            </label>
                            <div class="electro-ucreate-input-wrap">
                                <i class="bi bi-person-fill electro-ucreate-input-icon"></i>
                                <input type="text" id="ucreate-last-name" name="last_name" class="electro-ucreate-input @error('last_name') electro-ucreate-input--invalid @enderror" value="{{ old('last_name') }}" placeholder="Apellido (s)" autocomplete="family-name" required>
                            </div>
                            @error('last_name')
                                <span class="electro-ucreate-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                    </div>{{-- /fila 1 --}}

                    {{-- Fila 2: Username + Teléfono --}}
                    <div class="electro-ucreate-row">

                        {{-- Username --}}
                        <div class="electro-ucreate-field">
                            <label for="ucreate-username" class="electro-ucreate-label">
                                Nombre de usuario <span class="electro-ucreate-label__required">*</span>
                            </label>
                            <div class="electro-ucreate-input-wrap">
                                <i class="bi bi-at electro-ucreate-input-icon"></i>
                                <input type="text" id="ucreate-username" name="username" class="electro-ucreate-input @error('username') electro-ucreate-input--invalid @enderror" value="{{ old('username') }}" placeholder="nombre de usuario" autocomplete="username" required>
                            </div>
                            @error('username')
                                <span class="electro-ucreate-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        {{-- Teléfono --}}
                        <div class="electro-ucreate-field">
                            <label for="ucreate-phone" class="electro-ucreate-label">
                                Teléfono <span class="electro-ucreate-label__required">*</span>
                                {{-- <span class="electro-ucreate-label__optional">(opcional)</span> --}}
                            </label>
                            <div class="electro-ucreate-input-wrap">
                                <i class="bi bi-telephone-fill electro-ucreate-input-icon"></i>
                                <input type="text" id="ucreate-phone" name="phone" class="electro-ucreate-input @error('phone') electro-ucreate-input--invalid @enderror" value="{{ old('phone') }}" placeholder="+591 12345678" autocomplete="tel" required>
                            </div>
                            @error('phone')
                                <span class="electro-ucreate-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                    </div>{{-- /fila 2 --}}

                    {{-- Email (ancho completo) --}}
                    <div class="electro-ucreate-field electro-ucreate-field--full">
                        <label for="ucreate-email" class="electro-ucreate-label">
                            Correo electrónico <span class="electro-ucreate-label__required">*</span>
                        </label>
                        <div class="electro-ucreate-input-wrap">
                            <i class="bi bi-envelope-fill electro-ucreate-input-icon"></i>
                            <input type="email" id="ucreate-email" name="email" class="electro-ucreate-input @error('email') electro-ucreate-input--invalid @enderror" value="{{ old('email') }}" placeholder="correo@ejemplo.com" autocomplete="email" required>
                        </div>
                        @error('email')
                            <span class="electro-ucreate-error">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    {{-- ── Sección: Contraseña ── --}}
                    <div class="electro-ucreate-section-divider">
                        <span class="electro-ucreate-section-divider__label">
                            <i class="bi bi-lock-fill"></i>
                            Contraseña
                        </span>
                        <span class="electro-ucreate-section-divider__hint">Mínimo 8 caracteres</span>
                    </div>

                    {{-- Fila 3: Password + Confirmar --}}
                    <div class="electro-ucreate-row">

                        {{-- Contraseña --}}
                        <div class="electro-ucreate-field">
                            <label for="ucreate-password" class="electro-ucreate-label">
                                Contraseña <span class="electro-ucreate-label__required">*</span>
                            </label>
                            <div class="electro-ucreate-input-wrap">
                                <i class="bi bi-lock-fill electro-ucreate-input-icon"></i>
                                <input type="password" id="ucreate-password" name="password" class="electro-ucreate-input @error('password') electro-ucreate-input--invalid @enderror" placeholder="••••••••" autocomplete="new-password" required>
                                <button type="button" class="electro-ucreate-toggle-pw" aria-label="Mostrar u ocultar contraseña" data-target="ucreate-password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <span class="electro-ucreate-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        {{-- Confirmar contraseña --}}
                        <div class="electro-ucreate-field">
                            <label for="ucreate-password-confirm" class="electro-ucreate-label">
                                Confirmar contraseña <span class="electro-ucreate-label__required">*</span>
                            </label>
                            <div class="electro-ucreate-input-wrap">
                                <i class="bi bi-lock-fill electro-ucreate-input-icon"></i>
                                <input type="password" id="ucreate-password-confirm" name="password_confirmation" class="electro-ucreate-input" placeholder="••••••••" autocomplete="new-password" required>
                                <button type="button" class="electro-ucreate-toggle-pw" aria-label="Mostrar u ocultar confirmación" data-target="ucreate-password-confirm">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                    </div>{{-- /fila 3 --}}

                    {{-- ── Sección: Configuración de cuenta ── --}}
                    <div class="electro-ucreate-section-divider">
                        <span class="electro-ucreate-section-divider__label">
                            <i class="bi bi-gear-fill"></i>
                            Configuración de Cuenta
                        </span>
                    </div>

                    {{-- Fila 4: Rol + Estado --}}
                    <div class="electro-ucreate-row">

                        {{-- Rol --}}
                        <div class="electro-ucreate-field">
                            <label for="ucreate-role" class="electro-ucreate-label">
                                Rol <span class="electro-ucreate-label__required">*</span>
                            </label>
                            <div class="electro-ucreate-input-wrap electro-ucreate-input-wrap--select">
                                <i class="bi bi-person-badge-fill electro-ucreate-input-icon"></i>
                                <select id="ucreate-role" name="role" class="electro-ucreate-input electro-ucreate-select @error('role') electro-ucreate-input--invalid @enderror" required>
                                    <option value="" disabled {{ old('role') ? '' : 'selected' }}>Selecciona un rol</option>
                                    @if (auth()->user()->role === 'system')
                                        <option value="system" {{ old('role') === 'system' ? 'selected' : '' }}>System</option>
                                    @endif
                                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrador</option>
                                    <option value="seller" {{ old('role') === 'seller' ? 'selected' : '' }}>Vendedor</option>
                                </select>
                                <i class="bi bi-chevron-down electro-ucreate-select-arrow"></i>
                            </div>
                            @error('role')
                                <span class="electro-ucreate-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        {{-- Estado --}}
                        <div class="electro-ucreate-field">
                            <label for="ucreate-status" class="electro-ucreate-label">
                                Estado <span class="electro-ucreate-label__required">*</span>
                            </label>
                            <div class="electro-ucreate-input-wrap electro-ucreate-input-wrap--select">
                                <i class="bi bi-toggle-on electro-ucreate-input-icon"></i>
                                <select id="ucreate-status" name="status" class="electro-ucreate-input electro-ucreate-select @error('status') electro-ucreate-input--invalid @enderror" required>
                                    <option value="" disabled {{ old('status') !== null ? '' : 'selected' }}>Selecciona un estado</option>
                                    <option value="1" {{ old('status') === '1' ? 'selected' : '' }}>Activo</option>
                                    <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>Inactivo</option>
                                </select>
                                <i class="bi bi-chevron-down electro-ucreate-select-arrow"></i>
                            </div>
                            @error('status')
                                <span class="electro-ucreate-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                    </div>{{-- /fila 4 --}}

                    {{-- ── Sección: Salario ── --}}
                    <div class="electro-ucreate-section-divider">
                        <span class="electro-ucreate-section-divider__label">
                            <i class="bi bi-cash-stack"></i>
                            Información Salarial
                        </span>
                    </div>

                    {{-- Fila 5: Tipo de Salario + Monto --}}
                    <div class="electro-ucreate-row">

                        {{-- Tipo de Salario --}}
                        <div class="electro-ucreate-field">
                            <label for="ucreate-salary-type" class="electro-ucreate-label">
                                Tipo de Salario <span class="electro-ucreate-label__required">*</span>
                            </label>
                            <div class="electro-ucreate-input-wrap electro-ucreate-input-wrap--select">
                                <i class="bi bi-briefcase-fill electro-ucreate-input-icon"></i>
                                <select id="ucreate-salary-type" name="salary_type" class="electro-ucreate-input electro-ucreate-select @error('salary_type') electro-ucreate-input--invalid @enderror" required>
                                    <option value="" disabled {{ old('salary_type') ? '' : 'selected' }}>Selecciona el tipo</option>
                                    <option value="none" {{ old('salary_type') === 'none' ? 'selected' : '' }}>Ninguno</option>
                                    <option value="monthly" {{ old('salary_type') === 'monthly' ? 'selected' : '' }}>Por mes</option>
                                    <option value="daily" {{ old('salary_type') === 'daily' ? 'selected' : '' }}>Por día</option>
                                </select>
                                <i class="bi bi-chevron-down electro-ucreate-select-arrow"></i>
                            </div>
                            @error('salary_type')
                                <span class="electro-ucreate-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        {{-- Monto del Salario --}}
                        <div class="electro-ucreate-field">
                            <label for="ucreate-salary-amount" class="electro-ucreate-label">
                                Monto del Salario <span class="electro-ucreate-label__required">*</span>
                            </label>
                            <div class="electro-ucreate-input-wrap electro-ucreate-input-wrap--amount">
                                <span class="electro-ucreate-currency-badge">BOB</span>
                                <input type="number" id="ucreate-salary-amount" name="salary_amount" class="electro-ucreate-input electro-ucreate-input--amount @error('salary_amount') electro-ucreate-input--invalid @enderror" value="{{ old('salary_amount') }}" placeholder="0.00" min="0" step="0.01" autocomplete="off" required>
                            </div>
                            @error('salary_amount')
                                <span class="electro-ucreate-error">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                    </div>{{-- /fila 5 --}}

                    {{-- ── Acciones del formulario ── --}}
                    <div class="electro-ucreate-actions">
                        <a href="{{ route(session('viewRoute') . '.users') }}" class="electro-ucreate-cancel-btn electro-ucreate-cancel-btn--lg">
                            <i class="bi bi-x-lg"></i>
                            Cancelar
                        </a>
                        <button type="submit" class="electro-ucreate-submit-btn" id="ucreate-submit-btn">
                            <i class="bi bi-person-check-fill electro-ucreate-submit-btn__icon"></i>
                            Crear Usuario
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>
