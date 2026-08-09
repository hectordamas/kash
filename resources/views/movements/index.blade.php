<x-layout title="Movimientos Financieros">
    <x-slot:actions>
        <x-button variant="secondary" onclick="openModal('uploadDocumentModal')">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 01-6.364-6.364l10.94-10.94A3 3 0 1119.5 7.372L8.552 18.32m.009-.01l-.01.01m5.699-9.941l-7.81 7.81a1.5 1.5 0 002.112 2.13" /></svg>
            <span>Analizar comprobante (IA)</span>
        </x-button>
        <x-button variant="primary" onclick="openModal('createMovementModal')">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            <span>Nuevo movimiento</span>
        </x-button>
    </x-slot:actions>

    <!-- Summary Metrics Grid for Selected Account / Scope -->
    <div class="kpi-grid" style="grid-template-columns: repeat(4, 1fr); gap: 1.25rem; margin-bottom: 1.5rem;">
        <!-- Card 1: Saldo Disponible del Banco / Cuentas -->
        <div class="kpi-card" style="background: var(--brand-light); border-color: rgba(99, 102, 241, 0.3);">
            <div class="kpi-header">
                <span class="kpi-title" style="color: var(--brand-primary); font-weight: 700;">
                    {{ $selectedAccount ? 'Saldo en ' . $selectedAccount->name : 'Saldo Total Disponible' }}
                </span>
                <div class="kpi-icon balance">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
            </div>
            <div class="kpi-value" style="color: var(--text-primary);">
                ${{ number_format($availableBalanceUsd, 2) }} <span style="font-size: 0.85rem; font-weight: 500; color: var(--text-muted);">USD</span>
            </div>
            <div style="font-size: 0.8rem; color: var(--text-secondary); margin-top: 0.2rem;">
                @if($selectedAccount && $selectedAccount->currency === 'VES')
                    Monto real: <strong>Bs. {{ number_format($availableBalanceNative, 2) }} VES</strong>
                @elseif($selectedAccount)
                    Cuenta en <strong>USD ($ Dólares)</strong>
                @else
                    Suma total disponible en todas las cuentas
                @endif
            </div>
        </div>

        <!-- Card 2: Ingresos del Período / Banco -->
        <div class="kpi-card">
            <div class="kpi-header">
                <span class="kpi-title">Ingresos Filtrados</span>
                <div class="kpi-icon income">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.5 10.5L12 3m0 0l7.5 7.5M12 3v18" /></svg>
                </div>
            </div>
            <div class="kpi-value" style="color: var(--income-green);">${{ number_format($filteredIncomeUsd, 2) }}</div>
            <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.2rem;">Suma equivalente en USD</div>
        </div>

        <!-- Card 3: Gastos del Período / Banco -->
        <div class="kpi-card">
            <div class="kpi-header">
                <span class="kpi-title">Gastos Filtrados</span>
                <div class="kpi-icon expense">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 13.5L12 21m0 0l-7.5-7.5M12 21V3" /></svg>
                </div>
            </div>
            <div class="kpi-value" style="color: var(--expense-red);">${{ number_format($filteredExpenseUsd, 2) }}</div>
            <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.2rem;">Suma equivalente en USD</div>
        </div>

        <!-- Card 4: Flujo Neto -->
        <div class="kpi-card">
            <div class="kpi-header">
                <span class="kpi-title">Flujo Neto del Período</span>
                <div class="kpi-icon balance">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25A2.25 2.25 0 0113.5 8.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" /></svg>
                </div>
            </div>
            <div class="kpi-value" style="color: {{ $filteredNetUsd >= 0 ? 'var(--income-green)' : 'var(--expense-red)' }};">
                {{ $filteredNetUsd >= 0 ? '+' : '' }}${{ number_format($filteredNetUsd, 2) }}
            </div>
            <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.2rem;">Diferencia (Ingresos - Gastos)</div>
        </div>
    </div>

    <x-card>
        <!-- Filter Controls -->
        <div style="display: flex; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem; justify-content: space-between; align-items: center;">
            <form action="{{ route('movements.index') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 0.75rem; flex: 1;">
                <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por descripción, referencia o cliente..." class="form-control" style="max-width: 280px;">
                
                <select name="account_id" class="form-control" style="max-width: 220px;" onchange="this.form.submit()">
                    <option value="">Todas las cuentas / bancos</option>
                    @foreach($accounts as $acc)
                        <option value="{{ $acc->id }}" {{ $accountId == $acc->id ? 'selected' : '' }}>
                            {{ $acc->name }} ({{ $acc->currency }})
                        </option>
                    @endforeach
                </select>

                <select name="type" class="form-control" style="max-width: 150px;" onchange="this.form.submit()">
                    <option value="">Todos los tipos</option>
                    <option value="income" {{ $type === 'income' ? 'selected' : '' }}>Ingresos</option>
                    <option value="expense" {{ $type === 'expense' ? 'selected' : '' }}>Gastos</option>
                </select>

                <select name="period" class="form-control" style="max-width: 150px;" onchange="this.form.submit()">
                    <option value="month" {{ $period === 'month' ? 'selected' : '' }}>Este mes</option>
                    <option value="week" {{ $period === 'week' ? 'selected' : '' }}>Esta semana</option>
                    <option value="today" {{ $period === 'today' ? 'selected' : '' }}>Hoy</option>
                    <option value="all" {{ $period === 'all' ? 'selected' : '' }}>Todo el historial</option>
                </select>
                
                <x-button type="submit" variant="secondary">Filtrar</x-button>
            </form>
        </div>

        @if($movements->isEmpty())
            <x-empty-state title="No hay movimientos registrados" description="Puedes registrar un movimiento manualmente en USD/VES o subir un comprobante.">
                <x-slot:action>
                    <div style="display: flex; gap: 0.75rem; justify-content: center;">
                        <x-button variant="primary" onclick="openModal('createMovementModal')">Nuevo movimiento manual</x-button>
                        <x-button variant="secondary" onclick="openModal('uploadDocumentModal')">Analizar comprobante</x-button>
                    </div>
                </x-slot:action>
            </x-empty-state>
        @else
            <x-table>
                <x-slot:headers>
                    <th>Fecha</th>
                    <th>Descripción / Tercero</th>
                    <th>Tipo</th>
                    <th>Monto Original</th>
                    <th>Equiv. Histórico USD</th>
                    <th>Tasa Aplicada</th>
                    <th>Categoría</th>
                    <th>Cuenta</th>
                    <th>Estado</th>
                    <th style="text-align: right;">Acciones</th>
                </x-slot:headers>

                @foreach($movements as $m)
                    <tr>
                        <td style="white-space: nowrap; color: var(--text-muted);">{{ $m->date ? $m->date->format('d M Y') : 'N/A' }}</td>
                        <td style="font-weight: 600;">
                            <div>{{ $m->description }}</div>
                            <div style="font-size: 0.75rem; color: var(--text-muted);">
                                {{ $m->customer->name ?? $m->supplier->name ?? '' }}
                            </div>
                        </td>
                        <td>
                            <x-badge :type="$m->type">
                                {{ $m->type === 'income' ? 'Ingreso' : 'Gasto' }}
                            </x-badge>
                        </td>
                        <td style="font-weight: 700; white-space: nowrap; color: {{ $m->type === 'income' ? 'var(--income-green)' : 'var(--expense-red)' }};">
                            {{ $m->currency === 'VES' ? 'Bs. ' : '$' }}{{ number_format($m->amount, 2) }} {{ $m->currency }}
                        </td>
                        <td style="font-weight: 700; white-space: nowrap; color: var(--text-primary);">
                            ${{ number_format($m->amount_usd, 2) }}
                        </td>
                        <td style="font-size: 0.8rem; color: var(--text-muted);">
                            @if($m->currency === 'VES')
                                {{ number_format($m->exchange_rate, 2) }} Bs/USD
                                <span style="font-size: 0.7rem; color: var(--brand-primary); display: block;">
                                    ({{ $m->exchange_rate_source === 'custom' ? 'Personalizada' : 'Del día' }})
                                </span>
                            @else
                                <span style="color: var(--text-muted);">1.00 (USD)</span>
                            @endif
                        </td>
                        <td>{{ $m->category->name ?? 'Sin categoría' }}</td>
                        <td>{{ $m->account->name ?? 'Sin cuenta' }}</td>
                        <td>
                            <x-badge :type="$m->status">
                                {{ match($m->status) { 'confirmed' => 'Confirmado', 'draft' => 'Preliminar', 'cancelled' => 'Cancelado', default => $m->status } }}
                            </x-badge>
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            @if($m->status !== 'cancelled')
                                <form action="{{ route('movements.cancel', $m) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('¿Cancelar este movimiento?');">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm" title="Cancelar movimiento">Anular</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <div style="margin-top: 1.25rem;">
                {{ $movements->links() }}
            </div>
        @endif
    </x-card>

    <!-- Manual Movement Creation Modal -->
    <x-modal id="createMovementModal" title="Nuevo Movimiento Manual">
        <form action="{{ route('movements.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <x-select label="Tipo de movimiento" name="type" id="manual_type" required onchange="togglePartySelect()">
                    <option value="income">Ingreso</option>
                    <option value="expense" selected>Gasto</option>
                </x-select>

                <x-select label="Moneda" name="currency" id="manual_currency" required onchange="toggleExchangeRateFields('manual')">
                    <option value="USD" selected>USD ($ - Dólares)</option>
                    <option value="VES">VES (Bs. - Bolívares)</option>
                </x-select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <x-input label="Monto original" name="amount" id="manual_amount" type="number" step="0.01" required placeholder="0.00" oninput="recalculateUsdPreview('manual')" />
                <x-input label="Fecha" name="date" id="manual_date" type="date" value="{{ date('Y-m-d') }}" required />
            </div>

            <!-- Rate Section for VES -->
            <div id="manual_rate_section" style="display: none; background: var(--bg-surface); padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.25rem;">
                <label class="form-label" style="font-weight: 600;">Tasa de cambio aplicada</label>
                <div style="display: flex; gap: 1.5rem; margin-bottom: 0.75rem; font-size: 0.85rem;">
                    <label style="display: flex; align-items: center; gap: 0.4rem; cursor: pointer;">
                        <input type="radio" name="rate_option" value="daily" checked onchange="toggleRateOption('manual')">
                        <span>Usar tasa del día ({{ number_format($dailyRate, 2) }} Bs/USD)</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 0.4rem; cursor: pointer;">
                        <input type="radio" name="rate_option" value="custom" onchange="toggleRateOption('manual')">
                        <span>Usar tasa personalizada</span>
                    </label>
                </div>

                <div id="manual_custom_rate_group" style="display: none;">
                    <x-input label="Tasa personalizada (Bs / USD)" name="custom_exchange_rate" id="manual_custom_rate" type="number" step="0.01" placeholder="{{ number_format($dailyRate, 2) }}" oninput="recalculateUsdPreview('manual')" />
                </div>

                <div style="font-size: 0.85rem; font-weight: 700; color: var(--income-green); margin-top: 0.5rem;" id="manual_usd_preview">
                    Equivalente estimado: $0.00 USD
                </div>
            </div>

            <x-input label="Descripción" name="description" required placeholder="Ej. Pago de factura o proveedor" />

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div id="customerSelectGroup" style="display: none;">
                    <x-select label="Cliente" name="customer_id">
                        <option value="">-- Seleccionar cliente --</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </x-select>
                </div>

                <div id="supplierSelectGroup">
                    <x-select label="Proveedor" name="supplier_id">
                        <option value="">-- Seleccionar proveedor --</option>
                        @foreach($suppliers as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </x-select>
                </div>

                <x-select label="Categoría" name="category_id">
                    <option value="">-- Seleccionar categoría --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->type === 'income' ? 'Ingreso' : 'Gasto' }})</option>
                    @endforeach
                </x-select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <x-select label="Cuenta de fondos" name="account_id">
                    <option value="">-- Sin asignar cuenta --</option>
                    @foreach($accounts as $acc)
                        <option value="{{ $acc->id }}">{{ $acc->name }} ({{ $acc->currency }} ${{ number_format($acc->current_balance, 2) }})</option>
                    @endforeach
                </x-select>

                <x-input label="Número de referencia / Factura" name="reference" placeholder="Ej. FAC-00231" />
            </div>

            <x-input label="Comprobante adjunto (Opcional)" name="document" type="file" />

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem;">
                <x-button type="button" variant="secondary" onclick="closeModal('createMovementModal')">Cancelar</x-button>
                <x-button type="submit" variant="primary">Guardar movimiento</x-button>
            </div>
        </form>
    </x-modal>

    <!-- Upload Document & AI Analysis Assistant Modal -->
    <x-modal id="uploadDocumentModal" title="Analizar Comprobante con IA">
        <div id="uploadStep">
            <div class="dropzone" id="dropzone" onclick="document.getElementById('receiptFileInput').click();">
                <input type="file" id="receiptFileInput" accept=".pdf,.jpg,.jpeg,.png" style="display: none;" onchange="handleFileSelect(this.files[0])">
                <div class="dropzone-icon">📄</div>
                <h4 class="dropzone-title">Arrastra tu comprobante aquí</h4>
                <p class="dropzone-desc">o haz clic para seleccionar un archivo (PDF, JPG o PNG hasta 10MB)</p>
            </div>
        </div>

        <!-- AI Loading Skeleton -->
        <div id="aiLoadingStep" style="display: none; text-align: center; padding: 2.5rem 1rem;">
            <div style="width: 48px; height: 48px; border: 4px solid var(--border-color); border-top-color: var(--brand-primary); border-radius: 50%; animation: spin 1s linear infinite; margin: 0 auto 1.25rem;"></div>
            <h4 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 0.25rem;">Analizando comprobante...</h4>
            <p style="font-size: 0.85rem; color: var(--text-muted);">Extrayendo montos, moneda (VES/USD), fechas y emisor...</p>
        </div>

        <!-- AI Result Review Assistant Form -->
        <div id="aiReviewStep" style="display: none;">
            <div style="background: var(--brand-light); border: 1px solid var(--brand-primary); border-radius: var(--radius-md); padding: 1rem; margin-bottom: 1.25rem; display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <span style="font-weight: 700; color: var(--brand-primary); font-size: 0.9rem;">✨ Movimiento detectado por IA</span>
                    <div style="font-size: 0.75rem; color: var(--text-secondary);">Verifica la moneda y la tasa antes de confirmar</div>
                </div>
                <div style="font-size: 0.8rem; font-weight: 700; color: var(--income-green); background: var(--income-bg); padding: 0.2rem 0.6rem; border-radius: 999px;" id="aiConfidenceBadge">
                    94% Confianza
                </div>
            </div>

            <div id="duplicateWarningBox" style="display: none; margin-bottom: 1.25rem;"></div>

            <form id="aiConfirmForm">
                <input type="hidden" id="ai_document_id" name="document_id">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <x-select label="Tipo de movimiento" name="type" id="ai_type" required>
                        <option value="income">Ingreso</option>
                        <option value="expense">Gasto</option>
                    </x-select>

                    <x-select label="Moneda" name="currency" id="ai_currency" required onchange="toggleExchangeRateFields('ai')">
                        <option value="USD">USD ($ - Dólares)</option>
                        <option value="VES">VES (Bs. - Bolívares)</option>
                    </x-select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <x-input label="Monto original" name="amount" id="ai_amount" type="number" step="0.01" required oninput="recalculateUsdPreview('ai')" />
                    <x-input label="Fecha" name="date" id="ai_date" type="date" required />
                </div>

                <!-- Rate Section for VES (AI Modal) -->
                <div id="ai_rate_section" style="display: none; background: var(--bg-surface); padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.25rem;">
                    <label class="form-label" style="font-weight: 600;">Tasa de cambio</label>
                    <div style="display: flex; gap: 1.5rem; margin-bottom: 0.75rem; font-size: 0.85rem;">
                        <label style="display: flex; align-items: center; gap: 0.4rem; cursor: pointer;">
                            <input type="radio" name="ai_rate_option" value="daily" checked onchange="toggleRateOption('ai')">
                            <span>Usar tasa del día ({{ number_format($dailyRate, 2) }} Bs/USD)</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 0.4rem; cursor: pointer;">
                            <input type="radio" name="ai_rate_option" value="custom" onchange="toggleRateOption('ai')">
                            <span>Tasa personalizada</span>
                        </label>
                    </div>

                    <div id="ai_custom_rate_group" style="display: none;">
                        <x-input label="Tasa personalizada (Bs / USD)" name="custom_exchange_rate" id="ai_custom_rate" type="number" step="0.01" placeholder="{{ number_format($dailyRate, 2) }}" oninput="recalculateUsdPreview('ai')" />
                    </div>

                    <div style="font-size: 0.85rem; font-weight: 700; color: var(--income-green); margin-top: 0.5rem;" id="ai_usd_preview">
                        Equivalente estimado: $0.00 USD
                    </div>
                </div>

                <x-input label="Descripción" name="description" id="ai_description" required />

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div id="aiCustomerGroup">
                        <x-select label="Cliente" name="customer_id" id="ai_customer_id">
                            <option value="">-- Seleccionar cliente --</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </x-select>
                    </div>

                    <div id="aiSupplierGroup">
                        <x-select label="Proveedor" name="supplier_id" id="ai_supplier_id">
                            <option value="">-- Seleccionar proveedor --</option>
                            @foreach($suppliers as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                            @endforeach
                        </x-select>
                    </div>

                    <x-select label="Categoría sugerida" name="category_id" id="ai_category_id">
                        <option value="">-- Seleccionar categoría --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </x-select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <x-select label="Cuenta a afectar" name="account_id" id="ai_account_id">
                        <option value="">-- Sin asignar --</option>
                        @foreach($accounts as $acc)
                            <option value="{{ $acc->id }}">{{ $acc->name }} ({{ $acc->currency }} ${{ number_format($acc->current_balance, 2) }})</option>
                        @endforeach
                    </x-select>

                    <x-input label="Número de referencia" name="reference" id="ai_reference" />
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem;">
                    <x-button type="button" variant="secondary" onclick="closeModal('uploadDocumentModal')">Cancelar</x-button>
                    <x-button type="button" variant="primary" onclick="submitAiConfirmation()">Confirmar movimiento</x-button>
                </div>
            </form>
        </div>
    </x-modal>

    <script>
        const DAILY_RATE = {{ $dailyRate }};

        function togglePartySelect() {
            const type = document.getElementById('manual_type').value;
            if (type === 'income') {
                document.getElementById('customerSelectGroup').style.display = 'block';
                document.getElementById('supplierSelectGroup').style.display = 'none';
            } else {
                document.getElementById('customerSelectGroup').style.display = 'none';
                document.getElementById('supplierSelectGroup').style.display = 'block';
            }
        }
        togglePartySelect();

        function toggleExchangeRateFields(prefix) {
            const currency = document.getElementById(prefix + '_currency').value;
            const rateSection = document.getElementById(prefix + '_rate_section');
            if (currency === 'VES') {
                rateSection.style.display = 'block';
            } else {
                rateSection.style.display = 'none';
            }
            recalculateUsdPreview(prefix);
        }

        function toggleRateOption(prefix) {
            const isCustom = document.querySelector(`input[name="${prefix === 'manual' ? 'rate_option' : 'ai_rate_option'}"]:checked`).value === 'custom';
            document.getElementById(prefix + '_custom_rate_group').style.display = isCustom ? 'block' : 'none';
            recalculateUsdPreview(prefix);
        }

        function recalculateUsdPreview(prefix) {
            const currency = document.getElementById(prefix + '_currency').value;
            const amount = parseFloat(document.getElementById(prefix + '_amount').value) || 0;
            const previewEl = document.getElementById(prefix + '_usd_preview');

            if (currency === 'USD') {
                if (previewEl) previewEl.innerText = `Equivalente: $${amount.toFixed(2)} USD`;
                return;
            }

            const radio = document.querySelector(`input[name="${prefix === 'manual' ? 'rate_option' : 'ai_rate_option'}"]:checked`);
            let rate = DAILY_RATE;

            if (radio && radio.value === 'custom') {
                const customVal = parseFloat(document.getElementById(prefix + '_custom_rate').value);
                if (customVal && customVal > 0) rate = customVal;
            }

            const usdEquiv = rate > 0 ? (amount / rate).toFixed(2) : '0.00';
            if (previewEl) previewEl.innerText = `Equivalente histórico: $${usdEquiv} USD (a ${rate.toFixed(2)} Bs/USD)`;
        }

        // Drag and drop handlers
        const dropzone = document.getElementById('dropzone');
        if (dropzone) {
            ['dragenter', 'dragover'].forEach(eventName => {
                dropzone.addEventListener(eventName, (e) => { e.preventDefault(); dropzone.classList.add('dragover'); }, false);
            });
            ['dragleave', 'drop'].forEach(eventName => {
                dropzone.addEventListener(eventName, (e) => { e.preventDefault(); dropzone.classList.remove('dragover'); }, false);
            });
            dropzone.addEventListener('drop', (e) => {
                const dt = e.dataTransfer;
                if (dt.files && dt.files[0]) handleFileSelect(dt.files[0]);
            });
        }

        function handleFileSelect(file) {
            if (!file) return;

            document.getElementById('uploadStep').style.display = 'none';
            document.getElementById('aiLoadingStep').style.display = 'block';

            const formData = new FormData();
            formData.append('document', file);

            fetch('/documents/upload', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                document.getElementById('aiLoadingStep').style.display = 'none';

                if (data.success) {
                    const ext = data.extracted;
                    document.getElementById('ai_document_id').value = data.document_id;
                    document.getElementById('ai_type').value = ext.type === 'income' ? 'income' : 'expense';
                    document.getElementById('ai_currency').value = ext.currency === 'VES' ? 'VES' : 'USD';
                    document.getElementById('ai_amount').value = ext.amount || '';
                    document.getElementById('ai_date').value = ext.date || '{{ date("Y-m-d") }}';
                    document.getElementById('ai_description').value = ext.description || (ext.party ? 'Compra en ' + ext.party : 'Movimiento por comprobante');
                    document.getElementById('ai_reference').value = ext.reference || '';
                    document.getElementById('aiConfidenceBadge').innerText = (ext.confidence || 90) + '% Confianza';

                    if (ext.suggested_customer_id) document.getElementById('ai_customer_id').value = ext.suggested_customer_id;
                    if (ext.suggested_supplier_id) document.getElementById('ai_supplier_id').value = ext.suggested_supplier_id;
                    if (ext.suggested_category_id) document.getElementById('ai_category_id').value = ext.suggested_category_id;

                    toggleExchangeRateFields('ai');

                    const dupBox = document.getElementById('duplicateWarningBox');
                    if (data.duplicates && data.duplicates.length > 0) {
                        const topDup = data.duplicates[0];
                        dupBox.style.display = 'block';
                        dupBox.innerHTML = `
                            <div style="background: var(--warning-bg); border: 1px solid var(--warning-amber); border-radius: var(--radius-md); padding: 1rem; color: var(--warning-amber);">
                                <div style="font-weight: 700; font-size: 0.9rem; margin-bottom: 0.3rem;">⚠ Posible movimiento duplicado detectado</div>
                                <div style="font-size: 0.8rem; opacity: 0.9;">
                                    Encontramos un movimiento existente que coincide con esta información:
                                    <strong style="display:block; margin-top:0.2rem;">${topDup.movement.party} · ${topDup.movement.amount} (${topDup.movement.date}) - Ref: ${topDup.movement.reference}</strong>
                                    <span style="font-size: 0.75rem;">Razones: ${topDup.reasons.join(', ')}</span>
                                </div>
                            </div>
                        `;
                    } else {
                        dupBox.style.display = 'none';
                    }

                    document.getElementById('aiReviewStep').style.display = 'block';
                } else {
                    alert('Ocurrió un error analizando el archivo.');
                    document.getElementById('uploadStep').style.display = 'block';
                }
            })
            .catch(err => {
                console.error(err);
                alert('Error al conectar con el servidor.');
                document.getElementById('aiLoadingStep').style.display = 'none';
                document.getElementById('uploadStep').style.display = 'block';
            });
        }

        function submitAiConfirmation() {
            const isCustom = document.querySelector('input[name="ai_rate_option"]:checked')?.value === 'custom';
            const payload = {
                document_id: document.getElementById('ai_document_id').value,
                type: document.getElementById('ai_type').value,
                currency: document.getElementById('ai_currency').value,
                amount: document.getElementById('ai_amount').value,
                date: document.getElementById('ai_date').value,
                rate_option: isCustom ? 'custom' : 'daily',
                custom_exchange_rate: document.getElementById('ai_custom_rate').value || null,
                description: document.getElementById('ai_description').value,
                customer_id: document.getElementById('ai_customer_id').value || null,
                supplier_id: document.getElementById('ai_supplier_id').value || null,
                category_id: document.getElementById('ai_category_id').value || null,
                account_id: document.getElementById('ai_account_id').value || null,
                reference: document.getElementById('ai_reference').value || null,
            };

            fetch('/movements/confirm-ai', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    window.location.href = data.redirect;
                } else {
                    alert(data.message || 'Error al guardar el movimiento.');
                }
            });
        }
    </script>
</x-layout>
