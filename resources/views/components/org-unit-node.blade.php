@props(['unit', 'dashboard', 'level' => 0])
@php($metrics = $dashboard->unitMetrics($unit))
<div class="hierarchy-node level-{{ $level }}">
    <article class="hierarchy-card">
        <span class="center-accent {{ $unit->color }}"></span>
        <div class="hierarchy-card-head"><span>{{ $unit->unit_type }}</span><small>{{ $unit->code }}</small></div>
        <h3>{{ $unit->name }}</h3><p>{{ $unit->location }}</p>
        <div class="unit-metrics">
            <button wire:click="openDetail({{ $unit->id }}, 'people')"><b>{{ $metrics['people'] }}</b><span>Personas</span></button>
            <button wire:click="openDetail({{ $unit->id }}, 'vehicles')"><b>{{ $metrics['vehicles'] }}</b><span>Vehículos</span></button>
            <button wire:click="openDetail({{ $unit->id }}, 'major')"><b>{{ $metrics['major'] }}</b><span>Maq. mayor</span></button>
            <button wire:click="openDetail({{ $unit->id }}, 'minor')"><b>{{ $metrics['minor'] }}</b><span>Maq. menor</span></button>
        </div>
    </article>
    @if($unit->children->isNotEmpty())
    <div class="hierarchy-children">
        @foreach($unit->children as $child)<x-org-unit-node :unit="$child" :dashboard="$dashboard" :level="$level + 1" wire:key="org-unit-{{ $child->id }}" />@endforeach
    </div>
    @endif
</div>
