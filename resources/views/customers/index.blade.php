<x-layout title="Clientes">
    <x-slot:actions>
        <x-button variant="primary" onclick="openModal('createCustomerModal')">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            <span>Nuevo cliente</span>
        </x-button>
    </x-slot:actions>

    <x-card>
        <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem; justify-content: space-between;">
            <form action="{{ route('customers.index') }}" method="GET" style="display: flex; gap: 0.5rem; flex: 1; max-width: 400px;">
                <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por nombre, identificación o email..." class="form-control">
                <x-button type="submit" variant="secondary">Buscar</x-button>
            </form>
        </div>

        @if($customers->isEmpty())
            <x-empty-state title="No hay clientes registrados" description="Comienza agregando los clientes a los que les emites facturas o cobras servicios.">
                <x-slot:action>
                    <x-button variant="primary" onclick="openModal('createCustomerModal')">Crear primer cliente</x-button>
                </x-slot:action>
            </x-empty-state>
        @else
            <x-table>
                <x-slot:headers>
                    <th>Nombre</th>
                    <th>Identificación / Tax ID</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Estado</th>
                    <th style="text-align: right;">Acciones</th>
                </x-slot:headers>

                @foreach($customers as $customer)
                    <tr>
                        <td style="font-weight: 600;">{{ $customer->name }}</td>
                        <td style="color: var(--text-muted);">{{ $customer->tax_id ?: 'N/A' }}</td>
                        <td>{{ $customer->email ?: 'N/A' }}</td>
                        <td>{{ $customer->phone ?: 'N/A' }}</td>
                        <td>
                            <x-badge :type="$customer->status">
                                {{ $customer->status === 'active' ? 'Activo' : 'Inactivo' }}
                            </x-badge>
                        </td>
                        <td style="text-align: right;">
                            <button class="btn btn-secondary btn-sm" onclick="editCustomer({{ json_encode($customer) }})">Editar</button>
                            <form action="{{ route('customers.destroy', $customer) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('¿Eliminar cliente?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <div style="margin-top: 1.25rem;">
                {{ $customers->links() }}
            </div>
        @endif
    </x-card>

    <!-- Create Customer Modal -->
    <x-modal id="createCustomerModal" title="Nuevo Cliente">
        <form action="{{ route('customers.store') }}" method="POST">
            @csrf
            <x-input label="Nombre o Razón Social" name="name" required placeholder="Ej. ACME Corp" />
            <x-input label="Identificación / Tax ID / RFC" name="tax_id" placeholder="Ej. ABC123456789" />
            <x-input label="Correo electrónico" name="email" type="email" placeholder="contacto@acme.corp" />
            <x-input label="Teléfono" name="phone" placeholder="+1 555 0192" />
            <x-input label="Dirección" name="address" placeholder="Dirección completa" />

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem;">
                <x-button type="button" variant="secondary" onclick="closeModal('createCustomerModal')">Cancelar</x-button>
                <x-button type="submit" variant="primary">Guardar cliente</x-button>
            </div>
        </form>
    </x-modal>

    <!-- Edit Customer Modal -->
    <x-modal id="editCustomerModal" title="Editar Cliente">
        <form id="editCustomerForm" method="POST">
            @csrf
            @method('PUT')
            <x-input label="Nombre o Razón Social" name="name" id="edit_name" required />
            <x-input label="Identificación / Tax ID / RFC" name="tax_id" id="edit_tax_id" />
            <x-input label="Correo electrónico" name="email" id="edit_email" type="email" />
            <x-input label="Teléfono" name="phone" id="edit_phone" />
            <x-input label="Dirección" name="address" id="edit_address" />
            
            <x-select label="Estado" name="status" id="edit_status" required>
                <option value="active">Activo</option>
                <option value="inactive">Inactivo</option>
            </x-select>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem;">
                <x-button type="button" variant="secondary" onclick="closeModal('editCustomerModal')">Cancelar</x-button>
                <x-button type="submit" variant="primary">Actualizar cliente</x-button>
            </div>
        </form>
    </x-modal>

    <script>
        function editCustomer(customer) {
            document.getElementById('editCustomerForm').action = '/customers/' + customer.id;
            document.getElementById('edit_name').value = customer.name || '';
            document.getElementById('edit_tax_id').value = customer.tax_id || '';
            document.getElementById('edit_email').value = customer.email || '';
            document.getElementById('edit_phone').value = customer.phone || '';
            document.getElementById('edit_address').value = customer.address || '';
            document.getElementById('edit_status').value = customer.status || 'active';
            openModal('editCustomerModal');
        }
    </script>
</x-layout>
