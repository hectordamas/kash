<x-layout title="Dashboard Financiero">
    <x-slot:actions>
        <a href="{{ route('movements.index') }}" class="btn btn-primary">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            <span>Nuevo movimiento</span>
        </a>
    </x-slot:actions>

    <!-- KPI Summary Grid -->
    <div class="kpi-grid">
        <div class="kpi-card" style="grid-column: span 2; background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(168, 85, 247, 0.05)); border-color: rgba(99, 102, 241, 0.3);">
            <div class="kpi-header">
                <span class="kpi-title" style="color: var(--brand-primary); font-weight: 700;">Balance Actual Disponible (USD)</span>
                <div class="kpi-icon balance">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
            </div>
            <div class="kpi-value" style="font-size: 2.2rem; color: var(--text-primary);">
                ${{ number_format($netBalance, 2) }}
            </div>
            <div style="font-size: 0.9rem; color: var(--text-secondary); margin-top: 0.3rem;">
                ≈ Bs. {{ number_format($totalEquivVes, 2) }} (a {{ number_format($currentRate, 2) }} Bs/USD)
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-header">
                <span class="kpi-title">Ingresos Total (USD)</span>
                <div class="kpi-icon income">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.5 10.5L12 3m0 0l7.5 7.5M12 3v18" /></svg>
                </div>
            </div>
            <div class="kpi-value" style="color: var(--income-green);">${{ number_format($totalIncome, 2) }}</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-header">
                <span class="kpi-title">Gastos Total (USD)</span>
                <div class="kpi-icon expense">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 13.5L12 21m0 0l-7.5-7.5M12 21V3" /></svg>
                </div>
            </div>
            <div class="kpi-value" style="color: var(--expense-red);">${{ number_format($totalExpense, 2) }}</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-header">
                <span class="kpi-title">Por Cobrar (CxC USD)</span>
                <div class="kpi-icon cxc">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
                </div>
            </div>
            <div class="kpi-value">${{ number_format($pendingCxc, 2) }}</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-header">
                <span class="kpi-title">Por Pagar (CxP USD)</span>
                <div class="kpi-icon cxp">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5h16.5a1.5 1.5 0 011.5 1.5v9a1.5 1.5 0 01-1.5 1.5H3.75a1.5 1.5 0 01-1.5-1.5v-9a1.5 1.5 0 011.5-1.5z" /></svg>
                </div>
            </div>
            <div class="kpi-value">${{ number_format($pendingCxp, 2) }}</div>
        </div>
    </div>

    <!-- Chart & Recent Activity Grid -->
    <div style="display: grid; grid-template-columns: 2.2fr 1fr; gap: 1.5rem;">
        <!-- Income vs Expense Chart Card -->
        <x-card title="Ingresos vs Gastos ($ USD)" subtitle="Valoración histórica equivalente en dólares">
            <x-slot:actions>
                <form action="{{ route('dashboard') }}" method="GET">
                    <select name="period" class="form-control" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;" onchange="this.form.submit()">
                        <option value="month" {{ $period === 'month' ? 'selected' : '' }}>Este mes</option>
                        <option value="week" {{ $period === 'week' ? 'selected' : '' }}>Esta semana</option>
                        <option value="today" {{ $period === 'today' ? 'selected' : '' }}>Hoy</option>
                        <option value="all" {{ $period === 'all' ? 'selected' : '' }}>Histórico</option>
                    </select>
                </form>
            </x-slot:actions>

            <div style="position: relative; height: 360px; width: 100%;">
                <canvas id="financialChart"></canvas>
            </div>
        </x-card>

        <!-- Recent Activity Feed -->
        <x-card title="Actividad Reciente" subtitle="Últimas operaciones en VES / USD">
            @if($recentMovements->isEmpty())
                <p style="color: var(--text-muted); font-size: 0.85rem; text-align: center; padding: 2rem 0;">No hay movimientos recientes</p>
            @else
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    @foreach($recentMovements as $rm)
                        <div style="display: flex; align-items: center; justify-content: space-between; font-size: 0.85rem;">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <div style="width: 34px; height: 34px; border-radius: 8px; background: {{ $rm->type === 'income' ? 'var(--income-bg)' : 'var(--expense-bg)' }}; color: {{ $rm->type === 'income' ? 'var(--income-green)' : 'var(--expense-red)' }}; display: flex; align-items: center; justify-content: center;">
                                    @if($rm->type === 'income')
                                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.5 10.5L12 3m0 0l7.5 7.5M12 3v18" /></svg>
                                    @else
                                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 13.5L12 21m0 0l-7.5-7.5M12 21V3" /></svg>
                                    @endif
                                </div>
                                <div>
                                    <div style="font-weight: 600;">{{ $rm->customer->name ?? $rm->supplier->name ?? $rm->description }}</div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">
                                        {{ $rm->type === 'income' ? 'Ingreso' : 'Gasto' }} · {{ $rm->date ? $rm->date->format('d M') : '' }}
                                    </div>
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-weight: 700; color: {{ $rm->type === 'income' ? 'var(--income-green)' : 'var(--expense-red)' }};">
                                    {{ $rm->currency === 'VES' ? 'Bs. ' : '$' }}{{ number_format($rm->amount, 2) }}
                                </div>
                                @if($rm->currency === 'VES')
                                    <div style="font-size: 0.75rem; color: var(--text-secondary);">
                                        (${{ number_format($rm->amount_usd, 2) }} @ {{ number_format($rm->exchange_rate, 2) }})
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-card>
    </div>

    <!-- Chart JS Setup -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const ctx = document.getElementById('financialChart').getContext('2d');
            
            const incomeGradient = ctx.createLinearGradient(0, 0, 0, 300);
            incomeGradient.addColorStop(0, 'rgba(16, 185, 129, 0.4)');
            incomeGradient.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

            const expenseGradient = ctx.createLinearGradient(0, 0, 0, 300);
            expenseGradient.addColorStop(0, 'rgba(244, 63, 94, 0.4)');
            expenseGradient.addColorStop(1, 'rgba(244, 63, 94, 0.0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartLabels) !!},
                    datasets: [
                        {
                            label: 'Ingresos ($ USD)',
                            data: {!! json_encode($incomeSeries) !!},
                            borderColor: '#10b981',
                            backgroundColor: incomeGradient,
                            borderWidth: 2,
                            fill: true,
                            tension: 0.3,
                            pointBackgroundColor: '#10b981'
                        },
                        {
                            label: 'Gastos ($ USD)',
                            data: {!! json_encode($expenseSeries) !!},
                            borderColor: '#f43f5e',
                            backgroundColor: expenseGradient,
                            borderWidth: 2,
                            fill: true,
                            tension: 0.3,
                            pointBackgroundColor: '#f43f5e'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: { color: '#94a3b8', font: { family: 'Inter', size: 12 } }
                        }
                    },
                    scales: {
                        x: {
                            grid: { color: 'rgba(255, 255, 255, 0.05)' },
                            ticks: { color: '#64748b', font: { family: 'Inter', size: 11 } }
                        },
                        y: {
                            grid: { color: 'rgba(255, 255, 255, 0.05)' },
                            ticks: { color: '#64748b', font: { family: 'Inter', size: 11 } }
                        }
                    }
                }
            });
        });
    </script>
</x-layout>
