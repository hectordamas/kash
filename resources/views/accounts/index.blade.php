<x-layout title="Cuentas Financieras">
    <x-slot:actions>
        <x-button variant="primary" onclick="openModal('createAccountModal')">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            <span>Nueva cuenta</span>
        </x-button>
    </x-slot:actions>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.25rem; margin-bottom: 2rem;">
        @foreach($accounts as $acc)
            <div class="card" style="margin-bottom: 0;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                    <div>
                        <span style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600; letter-spacing: 0.05em;">
                            {{ match($acc->type) { 'bank' => 'Cuenta Bancaria', 'cash' => 'Caja / Efectivo', 'card' => 'Tarjeta de Crédito', default => 'Otra Cuenta' } }}
                        </span>
                        <h3 style="font-size: 1.1rem; font-weight: 700; margin-top: 0.2rem;">{{ $acc->name }}</h3>
                    </div>
                    <x-badge :type="$acc->is_active ? 'income' : 'neutral'">
                        {{ $acc->currency }}
                    </x-badge>
                </div>

                <div style="margin-bottom: 1rem;">
                    <div style="font-size: 0.8rem; color: var(--text-secondary);">Saldo actual disponible</div>
                    <div style="font-size: 1.75rem; font-weight: 700; color: {{ $acc->current_balance >= 0 ? 'var(--income-green)' : 'var(--expense-red)' }};">
                        ${{ number_format($acc->current_balance, 2) }}
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border-color); pt-3; margin-top: 1rem; padding-top: 0.75rem; font-size: 0.8rem; color: var(--text-muted);">
                    <span>Saldo inicial: ${{ number_format($acc->initial_balance, 2) }}</span>
                    <button class="btn btn-secondary btn-sm" onclick="editAccount({{ json_encode($acc) }})">Editar</button>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Create Account Modal -->
    <x-modal id="createAccountModal" title="Nueva Cuenta Financiera">
        <form action="{{ route('accounts.store') }}" method="POST">
            @csrf
            <x-input label="Nombre de la cuenta" name="name" required placeholder="Ej. Santander USD Principal" />
            <x-select label="Tipo de cuenta" name="type" required>
                <option value="bank">Banco</option>
                <option value="cash">Caja / Efectivo</option>
                <option value="card">Tarjeta de Crédito</option>
                <option value="other">Otra</option>
            </x-select>
            <x-input label="Moneda" name="currency" value="USD" required placeholder="USD, MXN, EUR" />
            <x-input label="Saldo inicial" name="initial_balance" type="number" step="0.01" value="0.00" required />

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem;">
                <x-button type="button" variant="secondary" onclick="closeModal('createAccountModal')">Cancelar</x-button>
                <x-button type="submit" variant="primary">Guardar cuenta</x-button>
            </div>
        </form>
    </x-modal>

    <!-- Edit Account Modal -->
    <x-modal id="editAccountModal" title="Editar Cuenta Financiera">
        <form id="editAccountForm" method="POST">
            @csrf
            @method('PUT')
            <x-input label="Nombre de la cuenta" name="name" id="edit_acc_name" required />
            <x-select label="Tipo de cuenta" name="type" id="edit_acc_type" required>
                <option value="bank">Banco</option>
                <option value="cash">Caja / Efectivo</option>
                <option value="card">Tarjeta de Crédito</option>
                <option value="other">Otra</option>
            </x-select>
            <x-input label="Moneda" name="currency" id="edit_acc_currency" required />
            <x-input label="Saldo inicial" name="initial_balance" id="edit_acc_initial" type="number" step="0.01" required />
            <x-select label="Estado" name="is_active" id="edit_acc_active" required>
                <option value="1">Activa</option>
                <option value="0">Inactiva</option>
            </x-select>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem;">
                <x-button type="button" variant="secondary" onclick="closeModal('editAccountModal')">Cancelar</x-button>
                <x-button type="submit" variant="primary">Actualizar cuenta</x-button>
            </div>
        </form>
    </x-modal>

    <script>
        function editAccount(acc) {
            document.getElementById('editAccountForm').action = '/accounts/' + acc.id;
            document.getElementById('edit_acc_name').value = acc.name || '';
            document.getElementById('edit_acc_type').value = acc.type || 'bank';
            document.getElementById('edit_acc_currency').value = acc.currency || 'USD';
            document.getElementById('edit_acc_initial').value = acc.initial_balance || 0;
            document.getElementById('edit_acc_active').value = acc.is_active ? '1' : '0';
            openModal('editAccountModal');
        }
    </script>
</x-layout>
