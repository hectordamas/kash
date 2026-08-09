<x-layout title="Gestión de Usuarios">
    <x-slot:actions>
        <x-button variant="primary" onclick="openModal('createUserModal')">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
            <span>Nuevo usuario</span>
        </x-button>
    </x-slot:actions>

    <x-card>
        <!-- Filter Controls -->
        <div style="display: flex; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem; justify-content: space-between; align-items: center;">
            <form action="{{ route('users.index') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 0.75rem; flex: 1;">
                <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por nombre o correo electrónico..." class="form-control" style="max-width: 340px;">
                
                <select name="role" class="form-control" style="max-width: 180px;" onchange="this.form.submit()">
                    <option value="">Todos los roles</option>
                    <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Administrador</option>
                    <option value="operator" {{ $role === 'operator' ? 'selected' : '' }}>Operador</option>
                </select>

                <x-button type="submit" variant="secondary">Filtrar</x-button>
            </form>
        </div>

        @if($users->isEmpty())
            <x-empty-state title="No hay usuarios registrados" description="Puedes añadir un nuevo usuario para dar acceso a tu equipo a la plataforma.">
                <x-slot:action>
                    <x-button variant="primary" onclick="openModal('createUserModal')">Nuevo usuario</x-button>
                </x-slot:action>
            </x-empty-state>
        @else
            <x-table>
                <x-slot:headers>
                    <th>Usuario</th>
                    <th>Correo Electrónico</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Fecha Registro</th>
                    <th style="text-align: right;">Acciones</th>
                </x-slot:headers>

                @foreach($users as $u)
                    <tr>
                        <td style="font-weight: 600;">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <div style="width: 34px; height: 34px; border-radius: 50%; background: var(--brand-light); color: var(--brand-primary); font-weight: 700; display: flex; align-items: center; justify-content: center; font-size: 0.85rem;">
                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div>{{ $u->name }}</div>
                                    @if($u->id === auth()->id())
                                        <span style="font-size: 0.7rem; color: var(--brand-primary); font-weight: 600;">(Tú sesión actual)</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td style="color: var(--text-secondary);">{{ $u->email }}</td>
                        <td>
                            <x-badge :type="$u->role === 'admin' ? 'income' : 'neutral'">
                                {{ $u->role === 'admin' ? 'Administrador' : 'Operador' }}
                            </x-badge>
                        </td>
                        <td>
                            <x-badge :type="$u->is_active ? 'income' : 'neutral'">
                                {{ $u->is_active ? 'Activo' : 'Inactivo' }}
                            </x-badge>
                        </td>
                        <td style="color: var(--text-muted); font-size: 0.85rem;">
                            {{ $u->created_at ? $u->created_at->format('d M Y') : 'N/A' }}
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <x-button variant="secondary" class="btn-sm" onclick="openModal('editUserModal_{{ $u->id }}')">Editar</x-button>

                            @if($u->id !== auth()->id())
                                <form action="{{ route('users.destroy', $u) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('¿Eliminar este usuario de la plataforma?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <div style="margin-top: 1.25rem;">
                {{ $users->links() }}
            </div>
        @endif
    </x-card>

    <!-- Create User Modal -->
    <x-modal id="createUserModal" title="Nuevo Usuario de la Plataforma">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <x-input label="Nombre completo" name="name" required placeholder="Ej. Carlos Mendoza" />
            <x-input label="Correo electrónico" name="email" type="email" required placeholder="carlos@empresa.com" />

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <x-input label="Contraseña" name="password" type="password" required placeholder="Mínimo 6 caracteres" />
                
                <x-select label="Rol del usuario" name="role" required>
                    <option value="admin" selected>Administrador (Acceso total)</option>
                    <option value="operator">Operador (Acceso limitado)</option>
                </x-select>
            </div>

            <div style="margin-top: 1rem;">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; font-size: 0.875rem;">
                    <input type="checkbox" name="is_active" value="1" checked style="width: 16px; height: 16px; accent-color: var(--brand-primary);">
                    <span>Usuario activo en el sistema</span>
                </label>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem;">
                <x-button type="button" variant="secondary" onclick="closeModal('createUserModal')">Cancelar</x-button>
                <x-button type="submit" variant="primary">Crear usuario</x-button>
            </div>
        </form>
    </x-modal>

    <!-- Edit User Modals -->
    @foreach($users as $u)
        <x-modal id="editUserModal_{{ $u->id }}" title="Editar Usuario: {{ $u->name }}">
            <form action="{{ route('users.update', $u) }}" method="POST">
                @csrf
                @method('PUT')
                
                <x-input label="Nombre completo" name="name" value="{{ $u->name }}" required />
                <x-input label="Correo electrónico" name="email" type="email" value="{{ $u->email }}" required />

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <x-input label="Nueva Contraseña (Opcional)" name="password" type="password" placeholder="Dejar en blanco para conservar la actual" />
                    
                    <x-select label="Rol del usuario" name="role" required>
                        <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Administrador (Acceso total)</option>
                        <option value="operator" {{ $u->role === 'operator' ? 'selected' : '' }}>Operador (Acceso limitado)</option>
                    </x-select>
                </div>

                <div style="margin-top: 1rem;">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; font-size: 0.875rem;">
                        <input type="checkbox" name="is_active" value="1" {{ $u->is_active ? 'checked' : '' }} style="width: 16px; height: 16px; accent-color: var(--brand-primary);">
                        <span>Usuario activo en el sistema</span>
                    </label>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem;">
                    <x-button type="button" variant="secondary" onclick="closeModal('editUserModal_{{ $u->id }}')">Cancelar</x-button>
                    <x-button type="submit" variant="primary">Guardar cambios</x-button>
                </div>
            </form>
        </x-modal>
    @endforeach
</x-layout>
