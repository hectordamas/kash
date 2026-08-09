<x-layout title="Categorías">
    <x-slot:actions>
        <x-button variant="primary" onclick="openModal('createCategoryModal')">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            <span>Nueva categoría</span>
        </x-button>
    </x-slot:actions>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 1.5rem;">
        <!-- Income Categories -->
        <x-card title="Categorías de Ingreso" subtitle="Categorías para clasificar ventas y entradas de dinero">
            <x-table>
                <x-slot:headers>
                    <th>Categoría</th>
                    <th>Estado</th>
                    <th style="text-align: right;">Acciones</th>
                </x-slot:headers>

                @forelse($categories->where('type', 'income') as $category)
                    <tr>
                        <td style="font-weight: 600; display: flex; align-items: center; gap: 0.5rem;">
                            <span style="width: 12px; height: 12px; border-radius: 50%; background: {{ $category->color }}; display: inline-block;"></span>
                            {{ $category->name }}
                        </td>
                        <td>
                            <x-badge :type="$category->is_active ? 'income' : 'expense'">
                                {{ $category->is_active ? 'Activa' : 'Inactiva' }}
                            </x-badge>
                        </td>
                        <td style="text-align: right;">
                            <button class="btn btn-secondary btn-sm" onclick="editCategory({{ json_encode($category) }})">Editar</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" style="text-align: center; color: var(--text-muted);">Sin categorías de ingreso</td></tr>
                @endforelse
            </x-table>
        </x-card>

        <!-- Expense Categories -->
        <x-card title="Categorías de Gasto" subtitle="Categorías para clasificar gastos operativos y egresos">
            <x-table>
                <x-slot:headers>
                    <th>Categoría</th>
                    <th>Estado</th>
                    <th style="text-align: right;">Acciones</th>
                </x-slot:headers>

                @forelse($categories->where('type', 'expense') as $category)
                    <tr>
                        <td style="font-weight: 600; display: flex; align-items: center; gap: 0.5rem;">
                            <span style="width: 12px; height: 12px; border-radius: 50%; background: {{ $category->color }}; display: inline-block;"></span>
                            {{ $category->name }}
                        </td>
                        <td>
                            <x-badge :type="$category->is_active ? 'income' : 'expense'">
                                {{ $category->is_active ? 'Activa' : 'Inactiva' }}
                            </x-badge>
                        </td>
                        <td style="text-align: right;">
                            <button class="btn btn-secondary btn-sm" onclick="editCategory({{ json_encode($category) }})">Editar</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" style="text-align: center; color: var(--text-muted);">Sin categorías de gasto</td></tr>
                @endforelse
            </x-table>
        </x-card>
    </div>

    <!-- Create Category Modal -->
    <x-modal id="createCategoryModal" title="Nueva Categoría">
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            <x-input label="Nombre de la categoría" name="name" required placeholder="Ej. Licencias de Software" />
            <x-select label="Tipo de movimiento" name="type" required>
                <option value="income">Ingreso</option>
                <option value="expense" selected>Gasto</option>
            </x-select>
            <x-input label="Color distintivo" name="color" type="color" value="#6366f1" />

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem;">
                <x-button type="button" variant="secondary" onclick="closeModal('createCategoryModal')">Cancelar</x-button>
                <x-button type="submit" variant="primary">Guardar categoría</x-button>
            </div>
        </form>
    </x-modal>

    <!-- Edit Category Modal -->
    <x-modal id="editCategoryModal" title="Editar Categoría">
        <form id="editCategoryForm" method="POST">
            @csrf
            @method('PUT')
            <x-input label="Nombre de la categoría" name="name" id="edit_cat_name" required />
            <x-select label="Tipo de movimiento" name="type" id="edit_cat_type" required>
                <option value="income">Ingreso</option>
                <option value="expense">Gasto</option>
            </x-select>
            <x-input label="Color distintivo" name="color" id="edit_cat_color" type="color" />
            <x-select label="Estado" name="is_active" id="edit_cat_active" required>
                <option value="1">Activa</option>
                <option value="0">Inactiva</option>
            </x-select>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem;">
                <x-button type="button" variant="secondary" onclick="closeModal('editCategoryModal')">Cancelar</x-button>
                <x-button type="submit" variant="primary">Actualizar categoría</x-button>
            </div>
        </form>
    </x-modal>

    <script>
        function editCategory(category) {
            document.getElementById('editCategoryForm').action = '/categories/' + category.id;
            document.getElementById('edit_cat_name').value = category.name || '';
            document.getElementById('edit_cat_type').value = category.type || 'expense';
            document.getElementById('edit_cat_color').value = category.color || '#6366f1';
            document.getElementById('edit_cat_active').value = category.is_active ? '1' : '0';
            openModal('editCategoryModal');
        }
    </script>
</x-layout>
