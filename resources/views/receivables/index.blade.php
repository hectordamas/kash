<x-layout title="Cuentas por Cobrar (CxC)">
    <x-slot:actions>
        <x-button variant="primary" onclick="openModal('createReceivableModal')">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            <span>Nueva cuenta por cobrar</span>
        </x-button>
    </x-slot:actions>

    <x-card>
        @if($receivables->isEmpty())
            <x-empty-state title="No hay cuentas por cobrar pendientes" description="Registra las facturas emitidas a tus clientes para dar seguimiento al saldo pendiente de cobro.">
                <x-slot:action>
                    <x-button variant="primary" onclick="openModal('createReceivableModal')">Crear primera CxC</x-button>
                </x-slot:action>
            </x-empty-state>
        @else
            <x-table>
                <x-slot:headers>
                    <th>Cliente</th>
                    <th>Nº Factura</th>
                    <th>Emisión</th>
                    <th>Vencimiento</th>
                    <th>Monto Total</th>
                    <th>Pagado</th>
                    <th>Saldo Pendiente</th>
                    <th>Estado</th>
                    <th style="text-align: right;">Acciones</th>
                </x-slot:headers>

                @foreach($receivables as $r)
                    <tr>
                        <td style="font-weight: 600;">{{ $r->customer->name ?? 'N/A' }}</td>
                        <td style="font-family: monospace; font-size: 0.85rem;">{{ $r->document_number }}</td>
                        <td style="color: var(--text-muted);">{{ $r->issue_date ? $r->issue_date->format('d/m/Y') : '' }}</td>
                        <td style="color: var(--text-muted);">{{ $r->due_date ? $r->due_date->format('d/m/Y') : '' }}</td>
                        <td style="font-weight: 600;">${{ number_format($r->total_amount, 2) }}</td>
                        <td style="color: var(--income-green);">${{ number_format($r->paid_amount, 2) }}</td>
                        <td style="font-weight: 700; color: {{ $r->balance > 0 ? 'var(--warning-amber)' : 'var(--income-green)' }};">
                            ${{ number_format($r->balance, 2) }}
                        </td>
                        <td>
                            <x-badge :type="$r->status">
                                {{ match($r->status) { 'paid' => 'Pagada', 'partial' => 'Parcial', 'pending' => 'Pendiente', 'overdue' => 'Vencida', default => $r->status } }}
                            </x-badge>
                        </td>
                        <td style="text-align: right;">
                            @if($r->balance > 0)
                                <button class="btn btn-primary btn-sm" onclick="openPaymentModal({{ json_encode($r) }})">Registrar ingreso</button>
                            @else
                                <span style="font-size: 0.8rem; color: var(--income-green); font-weight: 600;">✓ Liquidada</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <div style="margin-top: 1.25rem;">
                {{ $receivables->links() }}
            </div>
        @endif
    </x-card>

    <!-- Create Receivable Modal -->
    <x-modal id="createReceivableModal" title="Nueva Cuenta por Cobrar">
        <form action="{{ route('receivables.store') }}" method="POST">
            @csrf
            <x-select label="Cliente" name="customer_id" required>
                <option value="">-- Seleccionar cliente --</option>
                @foreach($customers as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </x-select>

            <x-input label="Número de Factura / Documento" name="document_number" required placeholder="Ej. FAC-00231" />

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <x-input label="Fecha de emisión" name="issue_date" type="date" value="{{ date('Y-m-d') }}" required />
                <x-input label="Fecha de vencimiento" name="due_date" type="date" value="{{ date('Y-m-d', strtotime('+30 days')) }}" required />
            </div>

            <x-input label="Monto total de la factura" name="total_amount" type="number" step="0.01" required placeholder="2500.00" />
            <x-input label="Notas adicionales" name="notes" placeholder="Ej. Proyecto de consultoría Q3" />

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem;">
                <x-button type="button" variant="secondary" onclick="closeModal('createReceivableModal')">Cancelar</x-button>
                <x-button type="submit" variant="primary">Guardar CxC</x-button>
            </div>
        </form>
    </x-modal>

    <!-- Register Payment Modal -->
    <x-modal id="registerPaymentModal" title="Registrar Cobro / Ingreso a CxC">
        <form id="paymentForm" method="POST">
            @csrf
            <div style="background: var(--bg-surface); padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.25rem;">
                <div style="font-size: 0.8rem; color: var(--text-muted);">Saldo pendiente de cobro:</div>
                <div style="font-size: 1.5rem; font-weight: 700; color: var(--warning-amber);" id="modalPendingBalance">$0.00</div>
            </div>

            <x-input label="Monto a abonar/cobrar" name="amount" id="modalPaymentAmount" type="number" step="0.01" required />
            <x-input label="Fecha de pago" name="payment_date" type="date" value="{{ date('Y-m-d') }}" required />
            
            <x-select label="Cuenta de destino de fondos" name="account_id">
                <option value="">-- Sin asignar cuenta --</option>
                @foreach($accounts as $acc)
                    <option value="{{ $acc->id }}">{{ $acc->name }} (${{ number_format($acc->current_balance, 2) }})</option>
                @endforeach
            </x-select>

            <x-select label="Categoría de ingreso" name="category_id">
                <option value="">-- Seleccionar categoría --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </x-select>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem;">
                <x-button type="button" variant="secondary" onclick="closeModal('registerPaymentModal')">Cancelar</x-button>
                <x-button type="submit" variant="primary">Confirmar cobro</x-button>
            </div>
        </form>
    </x-modal>

    <script>
        function openPaymentModal(r) {
            document.getElementById('paymentForm').action = '/receivables/' + r.id + '/payment';
            document.getElementById('modalPendingBalance').innerText = '$' + Number(r.balance).toFixed(2);
            document.getElementById('modalPaymentAmount').value = Number(r.balance).toFixed(2);
            openModal('registerPaymentModal');
        }
    </script>
</x-layout>
