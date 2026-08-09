@props(['title' => 'No hay datos registrados', 'description' => 'Aún no se han creado registros en este módulo.', 'action' => null])

<div class="empty-state">
    <div class="empty-icon">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m6 4.125l2.25 2.25m0 0l2.25 2.25M12 13.875l2.25-2.25M12 13.875l-2.25 2.25M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" /></svg>
    </div>
    <h4 class="empty-title">{{ $title }}</h4>
    <p class="empty-desc">{{ $description }}</p>
    @if($action)
        <div>{{ $action }}</div>
    @endif
</div>
