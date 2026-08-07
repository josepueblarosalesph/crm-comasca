<div class="app-shell"><x-sidebar /><main><x-topbar />
<div class="content module-page movements-page">
    <section class="page-heading"><div><p class="eyebrow">HISTORIAL / RECURSOS</p><h1>Movimientos</h1><p>Registro de cambios de centro de coste durante los últimos 30 días.</p></div><span class="result-pill">{{ $this->movements->count() }} movimientos</span></section>
    <section class="resource-toolbar"><div class="search inner-search"><span>⌕</span><input wire:model.live.debounce.250ms="search" placeholder="Buscar por ID, recurso o centro de coste..."></div><select wire:model.live="type" aria-label="Filtrar por tipo"><option>Todos</option>@foreach($this->types as $resourceType)<option>{{ $resourceType }}</option>@endforeach</select><span class="log-range">Últimos 30 días · Solo lectura</span></section>
    <section class="data-card table-wrap resource-table"><table><thead><tr><th>ID / código</th><th>Recurso</th><th>CC anterior</th><th>CC nuevo</th><th>Fecha</th></tr></thead><tbody>
        @forelse($this->movements as $movement)<tr wire:key="movement-{{ $movement->id }}"><td><b class="resource-id">{{ $movement->resource_code }}</b></td><td><strong>{{ $movement->resource_name }}</strong><small>{{ $movement->resource_type }}</small></td><td><span class="movement-cc previous">{{ $movement->previous_cost_center ?: 'Sin CC' }}</span></td><td><span class="movement-cc current">{{ $movement->new_cost_center ?: 'Sin CC' }}</span></td><td><strong>{{ $movement->moved_at->locale('es')->translatedFormat('d M Y') }}</strong></td></tr>
        @empty<tr><td colspan="5" class="empty-state">No hay movimientos registrados en los últimos 30 días.</td></tr>@endforelse
    </tbody></table></section>
</div></main></div>
