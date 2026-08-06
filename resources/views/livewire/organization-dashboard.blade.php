<div class="app-shell">
    <x-sidebar />

    <main>
        <header class="topbar">
            <label class="mobile-menu" for="mobile-menu-toggle" aria-label="Abrir menú">☰</label>
            <div class="search"><span>⌕</span><input wire:model.live.debounce.250ms="search" aria-label="Buscar personas o cargos" placeholder="Buscar persona o cargo..."></div>
            <div class="top-actions"><button class="icon-button" aria-label="Notificaciones">◌<span></span></button><div class="today"><small>Hoy</small><strong>{{ now()->locale('es')->translatedFormat('d M Y') }}</strong></div></div>
        </header>

        <div class="content">
            <section class="page-heading">
                <div><p class="eyebrow">PERSONAS / VISTA GENERAL</p><h1>Así está tu empresa hoy</h1><p>Una vista clara de tus equipos, desde la oficina hasta cada obra.</p></div>
                <button class="primary-button" wire:click="expandAll"><span>+ </span> Desplegar todo</button>
            </section>

            @php
                $all = \App\Models\Employee::all();
                $assigned = $all->whereNotNull('cost_center_id')->count();
                $field = $this->centers->filter(fn($c) => str_starts_with($c->code, 'CC-O'))->flatMap->employees->count();
            @endphp
            <section class="stats-grid" aria-label="Resumen de dotación">
                <article class="stat-card"><div class="stat-icon navy">◈</div><div><span>Dotación total</span><strong>{{ $all->count() }}</strong><small><b>+5</b> este mes</small></div></article>
                <article class="stat-card"><div class="stat-icon green">✓</div><div><span>Personal asignado</span><strong>{{ $assigned }}</strong><small>En {{ $this->centers->count() }} centros de coste</small></div></article>
                <article class="stat-card"><div class="stat-icon blue">⌂</div><div><span>En obras</span><strong>{{ $field }}</strong><small>Distribuidos en 2 obras</small></div></article>
                <a class="stat-card stat-link" href="{{ route('people.available') }}"><div class="stat-icon amber">✦</div><div><span>Disponibles</span><strong>{{ $all->whereNull('cost_center_id')->count() }}</strong><small>Listos para asignar →</small></div></a>
            </section>

            <section class="org-section">
                <div class="section-title"><div><h2>Organigrama por centro de coste</h2><p>Selecciona un centro y luego una persona para abrir su ficha</p></div></div>
                <div class="scroll-hint"><span>↔</span> Desplázate horizontalmente para ver todo el organigrama</div>
                <div class="org-scroll" tabindex="0" role="region" aria-label="Organigrama desplazable horizontalmente">
                @php
                    $centerCount = max($this->centers->count(), 1);
                @endphp
                <div class="org-canvas" style="--center-count: {{ $centerCount }}; --branch-inset: calc({{ 50 / $centerCount }}% - {{ 7 * ($centerCount - 1) / $centerCount }}px)">
                <div class="company-root"><div class="root-icon">N</div><div><small>EMPRESA</small><strong>Constructora Nexo</strong><span>{{ $assigned }} asignadas · {{ $this->centers->count() }} centros de coste</span></div></div>
                <div class="trunk"></div>

                <div class="centers-grid">
                    @foreach($this->centers as $center)
                        @php
                            $employees = $center->employees; $isOpen = $expandedCenters[$center->id] ?? false; $roleGroups = $employees->groupBy('role');
                            $matches = trim($search) === '' || str_contains(mb_strtolower($center->name.' '.$employees->pluck('name')->join(' ').' '.$employees->pluck('role')->join(' ')), mb_strtolower($search));
                        @endphp
                        @if($matches)
                        <article class="center-branch {{ $isOpen ? 'open' : '' }}" wire:key="center-{{ $center->id }}">
                            <button class="center-card" wire:click="toggleCenter({{ $center->id }})" aria-expanded="{{ $isOpen ? 'true' : 'false' }}">
                                <span class="center-accent {{ $center->color }}"></span>
                                <span class="center-main"><span class="center-code">{{ $center->code }}</span><strong>{{ $center->name }}</strong><small>{{ $center->location }}</small></span>
                                <span class="headcount"><b>{{ $employees->count() }}</b><small>personas</small></span><span class="chevron">{{ $isOpen ? '−' : '+' }}</span>
                            </button>
                            @if($isOpen)
                            <div class="org-tree">
                                @forelse($employees->whereNull('supervisor_id') as $rootPerson)
                                    <x-org-person-node :person="$rootPerson" :expanded-people="$expandedPeople" />
                                @empty
                                    <p class="org-empty">Este centro aún no tiene una jefatura principal.</p>
                                @endforelse
                            </div>
                            @endif
                        </article>
                        @endif
                    @endforeach
                </div>
                </div>
                </div>
            </section>
        </div>
    </main>
</div>
