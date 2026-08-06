<div class="app-shell"><x-sidebar /><main><x-topbar />
<div class="content module-page">
    <section class="page-heading"><div><p class="eyebrow">PERSONAS / DISPONIBILIDAD</p><h1>Personal disponible</h1><p>Personas sin centro de coste, listas para una nueva asignación.</p></div><span class="available-count"><b>{{ $this->people->count() }}</b><small>disponibles ahora</small></span></section>
    <section class="toolbar"><div class="search inner-search"><span>⌕</span><input wire:model.live.debounce.250ms="search" placeholder="Buscar por nombre, cargo o especialidad..."></div></section>
    <section class="available-grid">
        @forelse($this->people as $person)<a class="available-card" href="{{ route('people.show', $person) }}" wire:key="available-{{ $person->id }}"><div class="person-avatar hero small-hero">{{ collect(explode(' ', $person->name))->map(fn($w)=>mb_substr($w,0,1))->take(2)->join('') }}</div><div class="availability-dot"><i></i>Disponible</div><h3>{{ $person->name }}</h3><p>{{ $person->role }}</p><span>{{ $person->specialty }}</span><div class="available-footer"><small>Ver ficha y asignar</small><b>→</b></div></a>
        @empty<div class="data-card empty-state">No hay personal disponible con esa búsqueda.</div>@endforelse
    </section>
</div></main></div>
