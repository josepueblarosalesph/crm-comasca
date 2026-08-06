<div class="app-shell"><x-sidebar /><main><x-topbar />
<div class="content module-page">
    <section class="page-heading"><div><p class="eyebrow">PERSONAS / LISTADO</p><h1>Todo el personal</h1><p>Consulta la información y situación actual de cada integrante.</p></div><span class="result-pill">{{ $this->people->count() }} personas</span></section>
    <section class="toolbar"><div class="search inner-search"><span>⌕</span><input wire:model.live.debounce.250ms="search" placeholder="Buscar por nombre, cargo o RUT..."></div><select wire:model.live="status" aria-label="Filtrar por estado"><option>Todos</option><option>Activo</option><option>Ausente</option><option>Licencia</option></select></section>
    <section class="data-card"><div class="table-wrap"><table><thead><tr><th>Persona</th><th>Cargo</th><th>Centro de coste</th><th>Estado</th><th></th></tr></thead><tbody>
        @forelse($this->people as $person)<tr wire:key="person-{{ $person->id }}"><td><a class="person-cell" href="{{ route('people.show', $person) }}"><span class="person-avatar large">{{ collect(explode(' ', $person->name))->map(fn($w)=>mb_substr($w,0,1))->take(2)->join('') }}</span><span><strong>{{ $person->name }}</strong><small>{{ $person->rut }}</small></span></a></td><td><strong>{{ $person->role }}</strong><small>{{ $person->specialty }}</small></td><td>{{ $person->costCenter?->name ?? 'Disponible' }}</td><td><span class="status-label {{ str($person->status)->lower() }}"><i></i>{{ $person->status }}</span></td><td><a class="row-link" href="{{ route('people.show', $person) }}">Ver ficha →</a></td></tr>
        @empty<tr><td colspan="5" class="empty-state">No encontramos personas con esos filtros.</td></tr>@endforelse
    </tbody></table></div></section>
</div></main></div>
