<div class="app-shell"><x-sidebar /><main><x-topbar />
<div class="content module-page">
    <section class="page-heading"><div><p class="eyebrow">OPERACIONES / INVENTARIO</p><h1>Vehículos</h1><p>Administra la flota, su ubicación, responsables, kilometraje y próximas mantenciones.</p></div><button class="primary-button" wire:click="create">+ Nuevo vehículo</button></section>
    @if(session('success'))<div class="success-message">{{ session('success') }}</div>@endif

    <section class="machinery-stats" aria-label="Resumen de vehículos">
        <article><span>Total flota</span><strong>{{ $this->summary['total'] }}</strong><small>vehículos registrados</small></article>
        <article><span>Operativos</span><strong>{{ $this->summary['operativos'] }}</strong><small>en funcionamiento</small></article>
        <article><span>En mantención</span><strong>{{ $this->summary['mantencion'] }}</strong><small>en taller o revisión</small></article>
        <article><span>Sin asignar</span><strong>{{ $this->summary['disponibles'] }}</strong><small>disponibles para mover</small></article>
    </section>

    @if($showForm)<section class="data-card machinery-form">
        <div class="form-heading"><h2>{{ $editingId ? 'Editar vehículo' : 'Agregar vehículo' }}</h2><button wire:click="resetForm" aria-label="Cerrar">×</button></div>
        <form wire:submit="save"><div class="machinery-form-grid">
            <label>Patente<input wire:model="plate" placeholder="ABCD-12">@error('plate')<small class="error">{{ $message }}</small>@enderror</label>
            <label>Nombre interno<input wire:model="name" placeholder="Camioneta supervisión 1">@error('name')<small class="error">{{ $message }}</small>@enderror</label>
            <label>Tipo<select wire:model="type"><option>Camioneta</option><option>Camión</option><option>Furgón</option><option>Automóvil</option><option>Bus</option><option>Otro</option></select></label>
            <label>Estado<select wire:model="status"><option>Operativo</option><option>Disponible</option><option>Mantención</option><option>Fuera de servicio</option></select></label>
            <label>Marca<input wire:model="brand" placeholder="Toyota"></label><label>Modelo<input wire:model="model" placeholder="Hilux"></label>
            <label>Año<input type="number" wire:model="year" placeholder="2024"></label><label>Kilometraje<input type="number" wire:model="mileage" min="0"></label>
            <label>Centro de coste<select wire:model="cost_center_id"><option value="">Sin asignar</option>@foreach($this->centers as $center)<option value="{{ $center->id }}">{{ $center->name }}</option>@endforeach</select></label>
            <label>Persona asignada<select wire:model="employee_id"><option value="">Sin persona asignada</option>@foreach($this->employees as $person)<option value="{{ $person->id }}">{{ $person->name }} · {{ $person->role }} ({{ $person->costCenter?->code ?? 'Disponible' }})</option>@endforeach</select><small class="field-help">Al asignar una persona, el vehículo seguirá su centro de coste.</small></label>
            <label>Responsable<input wire:model="responsible" placeholder="Nombre del conductor o encargado"></label>
            <label>Próxima mantención<input type="date" wire:model="next_maintenance_at"></label>
            <label>Notas<input wire:model="notes" placeholder="Observaciones"></label>
        </div><div class="form-actions"><button type="button" wire:click="resetForm">Cancelar</button><button class="primary-button" type="submit">Guardar vehículo</button></div></form>
    </section>@endif

    <section class="machinery-toolbar"><div class="search inner-search"><span>⌕</span><input wire:model.live.debounce.250ms="search" placeholder="Buscar por patente, nombre, tipo o responsable..."></div>
        <select wire:model.live="statusFilter"><option>Todos</option><option>Operativo</option><option>Disponible</option><option>Mantención</option><option>Fuera de servicio</option></select>
        <select wire:model.live="centerFilter"><option>Todos</option><option>Sin asignar</option>@foreach($this->centers as $center)<option value="{{ $center->id }}">{{ $center->name }}</option>@endforeach</select>
        <span class="result-pill">{{ $this->vehicles->count() }} resultados</span>
    </section>
    <section class="data-card table-wrap"><table><thead><tr><th>Vehículo</th><th>Tipo</th><th>Estado</th><th>Ubicación actual</th><th>Persona asignada</th><th>Kilometraje</th><th>Acciones</th></tr></thead><tbody>
        @forelse($this->vehicles as $vehicle)<tr wire:key="vehicle-{{ $vehicle->id }}">
            <td><strong>{{ $vehicle->name }}</strong><small>{{ $vehicle->plate }} · {{ collect([$vehicle->brand, $vehicle->model, $vehicle->year])->filter()->join(' ') }}</small></td>
            <td>{{ $vehicle->type }}</td><td><span class="vehicle-status {{ str($vehicle->status)->slug() }}"><i></i>{{ $vehicle->status }}</span></td>
            <td><strong>{{ $vehicle->costCenter?->name ?? 'Sin asignar' }}</strong><small>{{ $vehicle->costCenter?->code ?? 'Disponible para asignación' }}</small></td>
            <td>@if($vehicle->employee)<a class="vehicle-person" href="{{ route('people.show', $vehicle->employee) }}"><strong>{{ $vehicle->employee->name }}</strong><small>{{ $vehicle->employee->role }}</small></a>@else Sin persona asignada @endif<small>Mantención: {{ $vehicle->next_maintenance_at?->locale('es')->translatedFormat('d M Y') ?? 'sin fecha' }}</small></td>
            <td>{{ number_format($vehicle->mileage, 0, ',', '.') }} km</td>
            <td><button class="row-action" wire:click="edit({{ $vehicle->id }})">Editar</button><button class="row-action danger-link" wire:click="delete({{ $vehicle->id }})" wire:confirm="¿Eliminar este vehículo?">Eliminar</button></td>
        </tr>@empty<tr><td colspan="7" class="empty-state">No hay vehículos que coincidan con los filtros.</td></tr>@endforelse
    </tbody></table></section>
</div></main></div>
