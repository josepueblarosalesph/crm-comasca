<div class="app-shell"><x-sidebar /><main><x-topbar />
<div class="content module-page">
    <section class="page-heading"><div><p class="eyebrow">OPERACIONES / INVENTARIO</p><h1>Maquinaria</h1><p>Controla la maquinaria mayor y menor, su estado y el lugar donde está asignada.</p></div><button class="primary-button" wire:click="create">+ Nueva maquinaria</button></section>

    @if(session('success'))<div class="success-message">{{ session('success') }}</div>@endif

    <section class="machinery-stats" aria-label="Resumen de maquinaria">
        <article><span>Total inventario</span><strong>{{ $this->summary['total'] }}</strong><small>equipos registrados</small></article>
        <article><span>Maquinaria mayor</span><strong>{{ $this->summary['mayor'] }}</strong><small>equipos pesados</small></article>
        <article><span>Maquinaria menor</span><strong>{{ $this->summary['menor'] }}</strong><small>herramientas y equipos</small></article>
        <article><span>Sin asignar</span><strong>{{ $this->summary['disponible'] }}</strong><small>disponibles para mover</small></article>
    </section>

    @if($showForm)
    <section class="data-card machinery-form">
        <div class="form-heading"><h2>{{ $editingId ? 'Editar maquinaria' : 'Agregar maquinaria' }}</h2><button wire:click="resetForm" aria-label="Cerrar">×</button></div>
        <form wire:submit="save">
            <div class="machinery-form-grid">
                <label>Código<input wire:model="code" placeholder="MQ-001">@error('code')<small class="error">{{ $message }}</small>@enderror</label>
                <label>Nombre<input wire:model="name" placeholder="Excavadora principal">@error('name')<small class="error">{{ $message }}</small>@enderror</label>
                <label>Categoría<select wire:model="category"><option>Mayor</option><option>Menor</option></select>@error('category')<small class="error">{{ $message }}</small>@enderror</label>
                <label>Tipo<input wire:model="type" placeholder="Excavadora, taladro...">@error('type')<small class="error">{{ $message }}</small>@enderror</label>
                <label>Marca<input wire:model="brand" placeholder="Caterpillar"></label>
                <label>Modelo<input wire:model="model" placeholder="320 GC"></label>
                <label>Estado<select wire:model="status"><option>Operativa</option><option>Disponible</option><option>Mantención</option><option>Detenida</option></select></label>
                <label>Responsable<input wire:model="responsible" placeholder="Nombre del encargado"></label>
                <label>Centro de coste<select wire:model="cost_center_id"><option value="">Sin asignar</option>@foreach($this->centers as $center)<option value="{{ $center->id }}">{{ $center->name }}</option>@endforeach</select></label>
                <label>Próxima mantención<input type="date" wire:model="next_maintenance_at"></label>
                <label class="wide">Notas<input wire:model="notes" placeholder="Observaciones del equipo"></label>
            </div>
            <div class="form-actions"><button type="button" wire:click="resetForm">Cancelar</button><button class="primary-button" type="submit">Guardar maquinaria</button></div>
        </form>
    </section>
    @endif

    <section class="machinery-toolbar">
        <div class="search inner-search"><span>⌕</span><input wire:model.live.debounce.250ms="search" placeholder="Buscar por nombre, código, tipo o marca..."></div>
        <select wire:model.live="categoryFilter"><option>Todas</option><option>Mayor</option><option>Menor</option></select>
        <select wire:model.live="statusFilter"><option>Todos</option><option>Operativa</option><option>Disponible</option><option>Mantención</option><option>Detenida</option></select>
        <select wire:model.live="centerFilter"><option>Todos</option><option>Sin asignar</option>@foreach($this->centers as $center)<option value="{{ $center->id }}">{{ $center->name }}</option>@endforeach</select>
        <span class="result-pill">{{ $this->machines->count() }} resultados</span>
    </section>

    <section class="data-card table-wrap">
        <table><thead><tr><th>Equipo</th><th>Categoría / tipo</th><th>Estado</th><th>Ubicación actual</th><th>Responsable</th><th>Próxima mantención</th><th>Acciones</th></tr></thead>
        <tbody>@forelse($this->machines as $machine)
            <tr wire:key="machine-{{ $machine->id }}">
                <td><strong>{{ $machine->name }}</strong><small>{{ $machine->code }} · {{ collect([$machine->brand, $machine->model])->filter()->join(' ') ?: 'Sin marca/modelo' }}</small></td>
                <td><span class="machine-category {{ strtolower($machine->category) }}">{{ $machine->category }}</span><small>{{ $machine->type }}</small></td>
                <td><span class="machine-status {{ str($machine->status)->slug() }}"><i></i>{{ $machine->status }}</span></td>
                <td><strong>{{ $machine->costCenter?->name ?? 'Sin asignar' }}</strong><small>{{ $machine->costCenter?->code ?? 'Disponible para asignación' }}</small></td>
                <td>{{ $machine->responsible ?: 'Sin responsable' }}</td>
                <td>{{ $machine->next_maintenance_at?->locale('es')->translatedFormat('d M Y') ?? 'Sin fecha' }}</td>
                <td><button class="row-action" wire:click="edit({{ $machine->id }})">Editar</button><button class="row-action danger-link" wire:click="delete({{ $machine->id }})" wire:confirm="¿Eliminar esta maquinaria del inventario?">Eliminar</button></td>
            </tr>
        @empty<tr><td colspan="7" class="empty-state">No hay maquinaria que coincida con los filtros.</td></tr>@endforelse</tbody></table>
    </section>
</div></main></div>
