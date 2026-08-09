<x-layout title="Cuentas por Pagar (CxP)">
    <x-slot:actions>
        <x-button variant="primary" onclick="openModal('createPayableModal')">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            <span>Nueva cuenta por pagar</span>
        </x-button>
    </x-slot:actions>

    <x-card>
        @if($payables->isEmpty())
            <x-empty-state title="No hay cuentas por pagar registradas" description="Registra las facturas recibidas de tus proveedores para controlar los vencimientos y pagos pendientes.">
                <x-slot:action>
                    <x-button variant="primary" onclick="openModal('createPayableModal')">Crear primera CxP</x-button>
                </x-slot:action>
            </x-empty-state>
        @else
            <x-table>
                <x-slot:headers>
                    <th>Proveedor</th>
                    <th>Nº Factura / Doc</th>
                    <th>Emisión</th>
                    <th>Vencimiento</th>
                    <th>Monto Total</th>
                    <th>Pagado</th>
                    <th>Saldo Pendiente</th>
                    <th>Estado</th>
                    <th style="text-align: right;">Acciones</th>
                </x-slot:headers>

                @foreach($payables as $p)
                    <tr>
                        <td style="font-weight: 600;">{{ $p->supplier->name ?? 'N/A' }}</td>
                        <td style="font-family: monospace; font-size: 0.85rem;">{{ $p->document_number }}</td>
                        <td style="color: var(--text-muted);">{{ $p->issue_date ? $p->issue_date->format('d/m/Y') : '' }}</td>
                        <td style="color: var(--text-muted);">{{ $p->due_date ? $p->due_date->format('d/m/Y') : '' }}</td>
                        <td style="font-weight: 600;">${{ number_format($p->total_amount, 2) }}</td>
                        <td style="color: var(--income-green);">${{ number_format($p->paid_amount, 2) }}</td>
                        <td style="font-weight: 700; color: {{ $p->balance > 0 ? 'var(--expense-red)' : 'var(--income-green)' }};">
                            ${{ number_format($p->balance, 2) }}
                        </td>
                        <td>
                            <x-badge :type="$p->status">
                                {{ match($p->status) { 'paid' => 'Pagada', 'partial' => 'Parcial', 'pending' => 'Pendiente', 'overdue' => 'Vencida', default => $p->status } }}
                            </x-badge>
                        </td>
                        <td style="text-align: right;">
                            @if($p->balance > 0)
                                <button class="btn btn-primary btn-sm" onclick="openPaymentModal({{ json_encode($p) }})">Registrar pago</button>
                            @else
                                <span style="font-size: 0.8rem; color: var(--income-green); font-weight: 600;">✓ Liquidada</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <div style="margin-top: 1.25rem;">
                {{ $payables->links() }}
            </div>
        @endif
    </x-card>

    <!-- Create Payable Modal -->
    <x-modal id="createPayableModal" title="Nueva Cuenta por Pagar">
        <form action="{{ route('payables.store') }}" method="POST">
            @csrf
            <x-select label="Proveedor" name="supplier_id" required>
                <option value="">-- Seleccionar proveedor --</option>
                @foreach($suppliers as $s)
                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                @endforeach
            </x-select>

            <x-input label="Número de Factura / Documento" name="document_number" required placeholder="Ej. BILL-9081" />

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <x-input label="Fecha de emisión" name="issue_date" type="date" value="{{ date('Y-m-d') }}" required />
                <x-input label="Fecha de vencimiento" name="due_date" type="date" value="{{ date('Y-m-d', strtotime('+15 days')) }}" required />
            </div>

            <x-input label="Monto total a pagar" name="total_amount" type="number" step="0.01" required placeholder="1850.00" />
            <x-input label="Notas adicionales" name="notes" placeholder="Ej. Mobiliario de oficina" />

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem;">
                <x-button type="button" variant="secondary" onclick="closeModal('createPayableModal')">Cancelar</x-button>
                <x-button type="submit" variant="primary">Guardar CxP</x-button>
            </div>
        </form>
    </x-modal>

    <!-- Register Payment Modal -->
    <x-modal id="registerPaymentModal" title="Registrar Pago a Proveedor">
        <form id="paymentForm" method="POST">
            @csrf
            <div style="background: var(--bg-surface); padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.25rem;">
                <div style="font-size: 0.8rem; color: var(--text-muted);">Saldo pendiente a pagar:</div>
                <div style="font-size: 1.5rem; font-weight: 700; color: var(--expense-red);" id="modalPendingBalance">$0.00</div>
            </div>

            <x-input label="Monto a pagar" name="amount" id="modalPaymentAmount" type="number" step="0.01" required />
            <x-input label="Fecha de pago" name="payment_date" type="date" value="{{ date('Y-m-d') }}" required />
            
            <x-select label="Cuenta de origen de fondos" name="account_id">
                <option value="">-- Sin asignar cuenta --</option>
                @foreach($accounts as $acc)
                    <option value="{{ $acc->id }}">{{ $acc->name }} (${{ number_format($acc->current_balance, 2) }})</option>
                @endforeach
            </x-select>

            <x-select label="Categoría de gasto" name="category_id">
                <option value="">-- Seleccionar categoría --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </x-select>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem;">
                <x-button type="button" variant="secondary" onclick="closeModal('registerPaymentModal')">Cancelar</x-button>
                <x-button type="submit" variant="primary">Confirmar pago</x-button>
            </div>
        </form>
    </x-modal>

    <script>
        function openPaymentModal(p) {
            document.getElementById('paymentForm').action = '/payables/' + p.id + '/payment';
            document.getElementById('modalPendingBalance').innerText = '$' + Number(p.balance).toFixed(2);
            document.getElementById('modalPaymentAmount').value = Number(p.balance).toFixed(2);
            openModal('registerPaymentModal');
        }
    </script>
</x-layout>
