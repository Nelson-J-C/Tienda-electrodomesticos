<!-- Users List -->
<div class="electro-page-grid__item">

    {{-- ── Header: título + conteo ── --}}
    <div class="electro-users-header">
        <div class="electro-users-header__left">
            <h5 class="electro-users-header__title">
                <i class="bi bi-people-fill"></i>
                Nro. Usuarios
                @if ($filter == 'active')
                    Activos
                @elseif($filter == 'inactive')
                    Inactivos
                @endif
            </h5>
            <span class="electro-users-header__count">{{ $users->count() }}</span>
        </div>
        <div class="electro-users-header__right">
            <a href="{{ route(session('viewRoute') . '.user.create') }}" class="electro-users-btn electro-users-btn--add" title="Crear usuario">
                <i class="bi bi-plus-circle-fill"></i> Crear Usuario
            </a>
        </div>
    </div>

    {{-- ── Tabla de usuarios ── --}}
    <div class="electro-users-card">
        <div class="electro-users-table-wrapper">
            <table class="electro-users-table">

                <thead class="electro-users-table__head">
                    <tr>
                        <th class="electro-users-table__th">Usuario(s)</th>
                        <th class="electro-users-table__th electro-users-table__th--email">Correo</th>
                        <th class="electro-users-table__th electro-users-table__th--phone">Teléfono</th>
                        <th class="electro-users-table__th electro-users-table__th--role">Rol</th>
                        <th class="electro-users-table__th electro-users-table__th--status">Estado</th>
                        <th class="electro-users-table__th electro-users-table__th--date">Registro</th>
                        <th class="electro-users-table__th">Acciones</th>
                    </tr>
                </thead>

                <tbody class="electro-users-table__body">
                    @foreach ($users as $user)
                        @php
                            $roleMap = [
                                'system' => ['label' => 'System', 'icon' => 'bi-shield-lock-fill', 'mod' => 'system'],
                                'admin' => ['label' => 'Admin', 'icon' => 'bi-person-badge-fill', 'mod' => 'admin'],
                                'seller' => ['label' => 'Vendedor', 'icon' => 'bi-bag-check-fill', 'mod' => 'seller'],
                            ];
                            $roleInfo = $roleMap[$user->role] ?? ['label' => $user->role, 'icon' => 'bi-person-fill', 'mod' => 'seller'];

                            $initials = strtoupper(substr($user->name, 0, 1) . substr($user->last_name, 0, 1));
                        @endphp

                        <tr class="electro-users-table__row">

                            {{-- Avatar + nombre + username --}}
                            <td class="electro-users-table__td">
                                <div class="electro-users-table__avatar-cell">
                                    <div class="electro-users-table__avatar">{{ $initials }}</div>
                                    <div class="electro-users-table__user-info">
                                        <span class="electro-users-table__user-name">
                                            {{ $user->name }} {{ $user->last_name }}
                                        </span>
                                        <span class="electro-users-table__user-handle">&#64;{{ $user->username }}</span>
                                    </div>
                                </div>
                            </td>

                            {{-- Email --}}
                            <td class="electro-users-table__td electro-users-table__td--email">{{ $user->email }}</td>

                            {{-- Teléfono (oculto en móvil) --}}
                            <td class="electro-users-table__td electro-users-table__td--phone">
                                {{ $user->phone ?? '—' }}
                            </td>

                            {{-- Rol --}}
                            <td class="electro-users-table__td electro-users-table__th--role">
                                <span class="electro-users-role-badge electro-users-role-badge--{{ $roleInfo['mod'] }}">
                                    <i class="bi {{ $roleInfo['icon'] }}"></i>
                                    {{ $roleInfo['label'] }}
                                </span>
                            </td>

                            {{-- Estado --}}
                            <td class="electro-users-table__td electro-users-table__th--status">
                                @if ($user->status)
                                    <span class="electro-users-status-badge electro-users-status-badge--active">
                                        <span class="electro-users-status-badge__dot"></span>
                                        Activo
                                    </span>
                                @else
                                    <span class="electro-users-status-badge electro-users-status-badge--inactive">
                                        <span class="electro-users-status-badge__dot"></span>
                                        Inactivo
                                    </span>
                                @endif
                            </td>

                            {{-- Fecha de registro (oculto en tablet) --}}
                            <td class="electro-users-table__td electro-users-table__td--date">
                                {{ \Carbon\Carbon::parse($user->created_at)->format('d/m/Y') }}
                            </td>

                            {{-- Acciones --}}
                            <td class="electro-users-table__td">
                                @if (auth()->user()->id != $user->id)
                                    @if ($user->status && $role === 'admin')
                                        <div class="electro-users-actions">
                                            <a href="{{ route(session('viewRoute') . '.user.view', Crypt::encryptString($user->id)) }}" class="electro-users-btn electro-users-btn--view" title="Ver usuario">
                                                <i class="bi bi-eye-fill"></i> Ver
                                            </a>
                                        </div>
                                    @elseif ($role === 'system')
                                        <div class="electro-users-actions">
                                            <a href="{{ route(session('viewRoute') . '.user.view', Crypt::encryptString($user->id)) }}" class="electro-users-btn electro-users-btn--view" title="Ver usuario">
                                                <i class="bi bi-eye-fill"></i> Ver
                                            </a>
                                        </div>
                                    @endif
                                @else
                                    <div class="electro-users-actions">
                                        <span class="electro-users-btn electro-users-btn--current-session" title="Sesión actual">
                                            <i class="bi bi-person-fill"></i> Sesión actual
                                        </span>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>

    <br>

    @if ((isset($filter['status']) && $filter['status'] !== 'all' && $filter['status'] !== '') || (isset($filter['role']) && $filter['role'] !== 'all' && $filter['role'] !== ''))
        <!-- Filter all -->
        <form action="{{ route($role . '.users.filter') }}" method="POST">
            @csrf
            @method('POST')
            <input type="hidden" name="filter" value="all">
            <button type="submit" class="electro-profile-edit-btn">
                Mostrar todos los usuarios
            </button>
        </form>
    @endif

</div>
