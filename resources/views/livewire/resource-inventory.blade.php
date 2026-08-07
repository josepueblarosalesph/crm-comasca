<div class="app-shell"><x-sidebar /><main><x-topbar />
<div class="content module-page resource-page">
    <section class="page-heading"><div><p class="eyebrow">OPERACIONES / RECURSOS</p><h1>Inventario de Recursos</h1><p>Personas, vehículos y maquinaria reunidos en un solo lugar.</p></div><span class="result-pill">{{ $this->counts['personas'] + $this->counts['vehiculos'] + $this->counts['mayor'] + $this->counts['menor'] }} recursos</span></section>

    <nav class="resource-tabs" aria-label="Tipos de recursos">
        <button class="{{ $tab === 'personas' ? 'active' : '' }}" wire:click="selectTab('personas')"><span>Personas</span><b>{{ $this->counts['personas'] }}</b></button>
        <button class="{{ $tab === 'vehiculos' ? 'active' : '' }}" wire:click="selectTab('vehiculos')"><span>Vehículos</span><b>{{ $this->counts['vehiculos'] }}</b></button>
        <button class="{{ $tab === 'mayor' ? 'active' : '' }}" wire:click="selectTab('mayor')"><span>Maquinaria Mayor</span><b>{{ $this->counts['mayor'] }}</b></button>
        <button class="{{ $tab === 'menor' ? 'active' : '' }}" wire:click="selectTab('menor')"><span>Maquinaria Menor</span><b>{{ $this->counts['menor'] }}</b></button>
        <button class="{{ $tab === 'movimientos' ? 'active' : '' }}" wire:click="selectTab('movimientos')"><span>Movimientos</span><b>{{ $this->counts['movimientos'] }}</b></button>
    </nav>

    <section class="resource-toolbar"><div class="search inner-search"><span>⌕</span><input wire:model.live.debounce.250ms="search" placeholder="Buscar en esta pestaña..."></div>
        @if($tab === 'movimientos')<span class="log-range">Últimos 30 días · Solo lectura</span>
        @elseif($tab === 'personas')<a class="secondary-action" href="{{ route('people.index') }}">Ver fichas de personas →</a>
        @elseif($tab === 'vehiculos')<a class="secondary-action" href="{{ route('vehicles.index') }}">Administrar vehículos →</a>
        @else<a class="secondary-action" href="{{ route('machinery.index', ['categoryFilter' => $tab === 'mayor' ? 'Mayor' : 'Menor']) }}">Administrar maquinaria →</a>@endif
    </section>

    <section class="data-card table-wrap resource-table"><table>
        @if($tab === 'personas')
        <thead><tr><th>ID</th><th>Persona</th><th>Cargo</th><th>Centro de coste</th><th>Responsable directo</th><th>Estado actual</th><th></th></tr></thead><tbody>
        @forelse($this->resources as $person)<tr wire:key="resource-person-{{ $person->id }}"><td><b class="resource-id">PER-{{ str_pad($person->id, 4, '0', STR_PAD_LEFT) }}</b></td><td><a class="person-cell" href="{{ route('people.show', $person) }}"><span class="person-avatar large">{{ collect(explode(' ', $person->name))->map(fn($word) => mb_substr($word, 0, 1))->take(2)->join('') }}</span><span><strong>{{ $person->name }}</strong><small>{{ $person->rut }}</small></span></a></td><td>{{ $person->role }}<small>{{ $person->specialty }}</small></td><td>{{ $person->costCenter?->name ?? 'Disponible' }}<small>{{ $person->costCenter?->code ?? 'Sin CC' }}</small></td><td>{{ $person->supervisor?->name ?? 'Sin jefatura' }}</td><td><span class="status-label {{ str($person->status)->lower() }}"><i></i>{{ $person->status }}</span></td><td><a class="row-link" href="{{ route('people.show', $person) }}">Ver ficha →</a></td></tr>
        @empty<tr><td colspan="7" class="empty-state">No se encontraron personas.</td></tr>@endforelse</tbody>
        @elseif($tab === 'vehiculos')
        <thead><tr><th>ID</th><th>Vehículo</th><th>Centro de coste</th><th>Responsable</th><th>Estado actual</th><th>Kilometraje</th></tr></thead><tbody>
        @forelse($this->resources as $vehicle)<tr wire:key="resource-vehicle-{{ $vehicle->id }}"><td><b class="resource-id">{{ $vehicle->plate }}</b></td><td><strong>{{ $vehicle->name }}</strong><small>{{ $vehicle->type }} · {{ $vehicle->brand }} {{ $vehicle->model }}</small></td><td>{{ $vehicle->costCenter?->name ?? 'Sin asignar' }}<small>{{ $vehicle->costCenter?->code ?? 'Sin CC' }}</small></td><td><strong>{{ $vehicle->employee?->name ?? $vehicle->responsible ?? 'Sin responsable' }}</strong><small>{{ $vehicle->employee ? 'Persona asignada' : 'Encargado registrado' }}</small></td><td><span class="vehicle-status {{ str($vehicle->status)->slug() }}"><i></i>{{ $vehicle->status }}</span></td><td>{{ number_format($vehicle->mileage, 0, ',', '.') }} km</td></tr>
        @empty<tr><td colspan="6" class="empty-state">No se encontraron vehículos.</td></tr>@endforelse</tbody>
        @elseif(in_array($tab, ['mayor', 'menor']))
        <thead><tr><th>ID</th><th>Equipo</th><th>Centro de coste</th><th>Responsable</th><th>Estado actual</th><th>Próxima mantención</th></tr></thead><tbody>
        @forelse($this->resources as $machine)<tr wire:key="resource-machine-{{ $machine->id }}"><td><b class="resource-id">{{ $machine->code }}</b></td><td><strong>{{ $machine->name }}</strong><small>{{ $machine->type }} · {{ $machine->brand }} {{ $machine->model }}</small></td><td>{{ $machine->costCenter?->name ?? 'Sin asignar' }}<small>{{ $machine->costCenter?->code ?? 'Sin CC' }}</small></td><td>{{ $machine->responsible ?: 'Sin responsable' }}</td><td><span class="machine-status {{ str($machine->status)->slug() }}"><i></i>{{ $machine->status }}</span></td><td>{{ $machine->next_maintenance_at?->locale('es')->translatedFormat('d M Y') ?? 'Sin fecha' }}</td></tr>
        @empty<tr><td colspan="6" class="empty-state">No se encontró maquinaria {{ $tab === 'mayor' ? 'mayor' : 'menor' }}.</td></tr>@endforelse</tbody>
        @else
        <thead><tr><th>ID / código</th><th>Recurso</th><th>CC anterior</th><th>CC nuevo</th><th>Fecha</th></tr></thead><tbody>
        @forelse($this->resources as $movement)<tr wire:key="movement-{{ $movement->id }}"><td><b class="resource-id">{{ $movement->resource_code }}</b></td><td><strong>{{ $movement->resource_name }}</strong><small>{{ $movement->resource_type }}</small></td><td><span class="movement-cc previous">{{ $movement->previous_cost_center ?: 'Sin CC' }}</span></td><td><span class="movement-cc current">{{ $movement->new_cost_center ?: 'Sin CC' }}</span></td><td><strong>{{ $movement->moved_at->locale('es')->translatedFormat('d M Y') }}</strong><small>{{ $movement->moved_at->format('H:i') }} hrs.</small></td></tr>
        @empty<tr><td colspan="5" class="empty-state">No hay movimientos registrados en los últimos 30 días.</td></tr>@endforelse</tbody>
        @endif
    </table></section>
</div></main></div>
