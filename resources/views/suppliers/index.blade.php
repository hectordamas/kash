<x-layout title="Proveedores">
    <x-slot:actions>
        <x-button variant="primary" onclick="openModal('createSupplierModal')">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            <span>Nuevo proveedor</span>
        </x-button>
    </x-slot:actions>

    <x-card>
        <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem; justify-content: space-between;">
            <form action="{{ route('suppliers.index') }}" method="GET" style="display: flex; gap: 0.5rem; flex: 1; max-width: 400px;">
                <input type="text" name="search" value="{{ $search }}" placeholder="Buscar proveedor por nombre, RFC o email..." class="form-control">
                <x-button type="submit" variant="secondary">Buscar</x-button>
            </form>
        </div>

        @if($suppliers->isEmpty())
            <x-empty-state title="No hay proveedores registrados" description="Agrega tus proveedores frecuentes para asociar gastos y compras fácilmente.">
                <x-slot:action>
                    <x-button variant="primary" onclick="openModal('createSupplierModal')">Crear primer proveedor</x-button>
                </x-slot:action>
            </x-empty-state>
        @else
            <x-table>
                <x-slot:headers>
                    <th>Nombre / Empresa</th>
                    <th>Tax ID / RFC</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Estado</th>
                    <th style="text-align: right;">Acciones</th>
                </x-slot:headers>

                @foreach($suppliers as $supplier)
                    <tr>
                        <td style="font-weight: 600;">{{ $supplier->name }}</td>
                        <td style="color: var(--text-muted);">{{ $supplier->tax_id ?: 'N/A' }}</td>
                        <td>{{ $supplier->email ?: 'N/A' }}</td>
                        <td>{{ $supplier->phone ?: 'N/A' }}</td>
                        <td>
                            <x-badge :type="$supplier->status">
                                {{ $supplier->status === 'active' ? 'Activo' : 'Inactivo' }}
                            </x-badge>
                        </td>
                        <td style="text-align: right;">
                            <button class="btn btn-secondary btn-sm" onclick="editSupplier({{ json_encode($supplier) }})">Editar</button>
                            <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('¿Eliminar proveedor?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <div style="margin-top: 1.25rem;">
                {{ $suppliers->links() }}
            </div>
        @endif
    </x-card>

    <!-- Create Supplier Modal -->
    <x-modal id="createSupplierModal" title="Nuevo Proveedor">
        <form action="{{ route('suppliers.store') }}" method="POST">
            @csrf
            <x-input label="Nombre o Razón Social" name="name" required placeholder="Ej. Office Depot" />
            <x-input label="Identificación / Tax ID / RFC" name="tax_id" placeholder="Ej. ODP920311" />
            <x-input label="Correo electrónico" name="email" type="email" placeholder="facturas@officedepot.com" />
            <x-input label="Teléfono" name="phone" placeholder="+1 800 555 1234" />
            <x-input label="Dirección" name="address" placeholder="Dirección completa" />

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem;">
                <x-button type="button" variant="secondary" onclick="closeModal('createSupplierModal')">Cancelar</x-button>
                <x-button type="submit" variant="primary">Guardar proveedor</x-button>
            </div>
        </form>
    </x-modal>

    <!-- Edit Supplier Modal -->
    <x-modal id="editSupplierModal" title="Editar Proveedor">
        <form id="editSupplierForm" method="POST">
            @csrf
            @method('PUT')
            <x-input label="Nombre o Razón Social" name="name" id="edit_supplier_name" required />
            <x-input label="Identificación / Tax ID / RFC" name="tax_id" id="edit_supplier_tax_id" />
            <x-input label="Correo electrónico" name="email" id="edit_supplier_email" type="email" />
            <x-input label="Teléfono" name="phone" id="edit_supplier_phone" />
            <x-input label="Dirección" name="address" id="edit_supplier_address" />
            
            <x-select label="Estado" name="status" id="edit_supplier_status" required>
                <option value="active">Activo</option>
                <option value="inactive">Inactivo</option>
            </x-select>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem;">
                <x-button type="button" variant="secondary" onclick="closeModal('editSupplierModal')">Cancelar</x-button>
                <x-button type="submit" variant="primary">Actualizar proveedor</x-button>
            </div>
        </form>
    </x-modal>

    <script>
        function editSupplier(supplier) {
            document.getElementById('editSupplierForm').action = '/suppliers/' + supplier.id;
            document.getElementById('edit_supplier_name').value = supplier.name || '';
            document.getElementById('edit_supplier_tax_id').value = supplier.tax_id || '';
            document.getElementById('edit_supplier_email').value = supplier.email || '';
            document.getElementById('edit_supplier_phone').value = supplier.phone || '';
            document.getElementById('edit_supplier_address').value = supplier.address || '';
            document.getElementById('edit_supplier_status').value = supplier.status || 'active';
            openModal('editSupplierModal');
        }
    </script>
</x-layout>
