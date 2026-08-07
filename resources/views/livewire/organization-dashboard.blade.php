<div class="app-shell">
    <x-sidebar />

    <main>
        <header class="topbar">
            <label class="mobile-menu" for="mobile-menu-toggle" aria-label="Abrir menú">☰</label>
            <div class="search global-people-search">
                <span>⌕</span>
                <input wire:model.live.debounce.250ms="search" aria-label="Buscar personas" placeholder="Buscar por nombre, RUT, cargo o especialidad..." autocomplete="off">
                @if($search !== '')<button wire:click="clearSearch" class="search-clear" aria-label="Limpiar búsqueda">×</button>@endif
                <span class="search-loading" wire:loading wire:target="search">Buscando...</span>
                @if(mb_strlen(trim($search)) >= 2)
                <div class="people-search-results" role="listbox" aria-label="Resultados de personas">
                    @forelse($this->searchResults as $person)
                    <a href="{{ route('people.show', $person) }}" class="people-search-result" role="option" wire:key="search-person-{{ $person->id }}">
                        <span class="person-avatar">{{ collect(explode(' ', $person->name))->map(fn($word) => mb_substr($word, 0, 1))->take(2)->join('') }}</span>
                        <span class="search-person-copy"><strong>{{ $person->name }}</strong><small>{{ $person->role }} · {{ $person->specialty }}</small><em>{{ $person->costCenter?->name ?? 'Disponible · Sin asignación' }}</em></span>
                        <span class="search-arrow">→</span>
                    </a>
                    @empty
                    <div class="search-empty"><b>Sin resultados</b><span>No encontramos personas para “{{ $search }}”.</span></div>
                    @endforelse
                    <a class="search-all-link" href="{{ route('people.index', ['search' => $search]) }}">Ver listado completo de personas →</a>
                </div>
                @endif
            </div>
            <div class="top-actions"><button class="icon-button" aria-label="Notificaciones">◌<span></span></button><div class="today"><small>Hoy</small><strong>{{ now()->locale('es')->translatedFormat('d M Y') }}</strong></div></div>
        </header>

        <div class="content">
            <section class="page-heading">
                <div><p class="eyebrow">PERSONAS / VISTA GENERAL</p><h1>Así está Constructora Nexo hoy</h1><p>Una vista clara de tus equipos, desde la oficina hasta cada obra.</p></div>
                <a class="primary-button" href="{{ route('people.index') }}">Ver personas</a>
            </section>

            @php
                $all = \App\Models\Employee::all();
                $assigned = $all->whereNotNull('cost_center_id')->count();
                $field = $this->centers->filter(fn($c) => str_starts_with($c->code, 'CC-O'))->flatMap->employees->count();
                $assignedMachines = $this->centers->sum(fn($center) => $center->machineries->count());
                $assignedVehicles = $this->centers->sum(fn($center) => $center->vehicles->count());
            @endphp
            <section class="stats-grid" aria-label="Resumen de dotación">
                <article class="stat-card"><div class="stat-icon navy">◈</div><div><span>Dotación total</span><strong>{{ $all->count() }}</strong><small><b>+5</b> este mes</small></div></article>
                <article class="stat-card"><div class="stat-icon green">✓</div><div><span>Personal asignado</span><strong>{{ $assigned }}</strong><small>En {{ $this->centers->count() }} centros de coste</small></div></article>
                <article class="stat-card"><div class="stat-icon blue">⌂</div><div><span>En obras</span><strong>{{ $field }}</strong><small>Estructura preparada para 5 obras</small></div></article>
                <a class="stat-card stat-link" href="{{ route('resources.index', ['tab' => 'personas']) }}"><div class="stat-icon amber">✦</div><div><span>Sin centro de coste</span><strong>{{ $all->whereNull('cost_center_id')->count() }}</strong><small>Ver en el inventario →</small></div></a>
            </section>

            <section class="org-section hierarchy-section">
                <div class="section-title"><div><h2>Organigrama jerárquico</h2><p>Las obras muestran el total acumulado; Administración de Obra y cada cuadrilla muestran solo sus recursos propios. Haz clic en un número para ver el detalle.</p></div><div class="hierarchy-controls"><label class="role-filter">Cargo<select wire:model.live="roleFilter"><option>Todos</option>@foreach($this->roles as $role)<option>{{ $role }}</option>@endforeach</select></label><div class="metric-legend"><span>P Personas</span><span>V Vehículos</span><span>MM Maquinaria mayor</span><span>Mm Maquinaria menor</span></div></div></div>
                <div class="scroll-hint"><span>↔</span> Desplázate horizontalmente para recorrer todas las obras y cuadrillas</div>
                <div class="hierarchy-scroll" tabindex="0" role="region" aria-label="Organigrama jerárquico desplazable">
                    <div class="hierarchy-canvas">@foreach($this->organizationTree as $rootUnit)<x-org-unit-node :unit="$rootUnit" :dashboard="$this" :level="0" wire:key="root-unit-{{ $rootUnit->id }}" />@endforeach</div>
                </div>
            </section>

            @if($showDetail)<div class="org-modal-backdrop" wire:click.self="closeDetail"><section class="org-detail-modal" role="dialog" aria-modal="true" aria-labelledby="detail-title">
                <div class="org-detail-head"><div><p class="eyebrow">DETALLE DEL ORGANIGRAMA</p><h2 id="detail-title">{{ $detailTitle }}</h2><span>{{ count($detailItems) }} {{ count($detailItems) === 1 ? 'registro' : 'registros' }}</span></div><button wire:click="closeDetail" aria-label="Cerrar">×</button></div>
                <div class="org-detail-list">@forelse($detailItems as $item)<a href="{{ $item['url'] }}"><span class="detail-item-icon">{{ $detailType === 'people' ? 'P' : ($detailType === 'vehicles' ? 'V' : 'M') }}</span><span><strong>{{ $item['name'] }}</strong><small>{{ $item['meta'] }}</small></span><i>→</i></a>@empty<div class="modal-empty"><b>No hay registros en esta unidad</b><span>La cifra se actualizará automáticamente cuando se realice una asignación.</span></div>@endforelse</div>
            </section></div>@endif
        </div>
    </main>
</div>
