@props(['person', 'expandedPeople'])
@php
    $reports = $person->directReports;
    $isOpen = $expandedPeople[$person->id] ?? false;
@endphp
<div class="org-person-node" wire:key="org-person-{{ $person->id }}">
    <div class="org-person-card">
        <a href="{{ route('people.show', $person) }}" class="org-person-profile">
            <span class="person-avatar">{{ collect(explode(' ', $person->name))->map(fn($w) => mb_substr($w, 0, 1))->take(2)->join('') }}</span>
            <span><strong>{{ $person->name }}</strong><small>{{ $person->role }} · {{ $person->specialty }}</small></span>
            <i class="status {{ str($person->status)->lower() }}" title="{{ $person->status }}"></i>
        </a>
        @if($reports->isNotEmpty())
            <button class="org-expand" wire:click="togglePerson({{ $person->id }})" aria-expanded="{{ $isOpen ? 'true' : 'false' }}" aria-label="{{ $isOpen ? 'Ocultar' : 'Mostrar' }} {{ $reports->count() }} dependientes">
                <b>{{ $reports->count() }}</b> {{ $reports->count() === 1 ? 'dependiente' : 'dependientes' }} <span>{{ $isOpen ? '−' : '+' }}</span>
            </button>
        @endif
    </div>
    @if($isOpen && $reports->isNotEmpty())
        <div class="org-children">
            @foreach($reports as $report)
                <x-org-person-node :person="$report" :expanded-people="$expandedPeople" />
            @endforeach
        </div>
    @endif
</div>
