<div class="app-shell"><x-sidebar /><main><x-topbar />
<div class="content module-page detail-page">
    <a class="back-link" href="{{ route('people.index') }}">← Volver a personas</a>
    <section class="profile-header"><div class="person-avatar hero">{{ collect(explode(' ', $employee->name))->map(fn($w)=>mb_substr($w,0,1))->take(2)->join('') }}</div><div><p class="eyebrow">FICHA DE PERSONA</p><h1>{{ $employee->name }}</h1><p>{{ $employee->role }} · {{ $employee->specialty }}</p></div><span class="status-label {{ str($employee->status)->lower() }}"><i></i>{{ $employee->status }}</span></section>
    @if($saved)<div class="success-message" wire:transition>Los cambios se guardaron correctamente.</div>@endif
    <div class="detail-grid">
        <section class="data-card info-card"><h2>Información personal</h2><dl><div><dt>RUT</dt><dd>{{ $employee->rut ?? '—' }}</dd></div><div><dt>Teléfono</dt><dd>{{ $employee->phone ?? '—' }}</dd></div><div><dt>Correo</dt><dd>{{ $employee->email ?? '—' }}</dd></div><div><dt>Fecha de ingreso</dt><dd>{{ $employee->started_at?->locale('es')->translatedFormat('d M Y') ?? '—' }}</dd></div><div><dt>Contrato</dt><dd>{{ $employee->contract_type }}</dd></div><div><dt>Antigüedad</dt><dd>{{ $employee->started_at?->diffForHumans(['parts'=>2, 'syntax'=>true]) ?? '—' }}</dd></div></dl></section>
        <section class="data-card edit-card"><h2>Situación actual</h2><p>Cambia el estado o reasigna a esta persona.</p><form wire:submit="save"><label>Estado<select wire:model="status"><option>Activo</option><option>Ausente</option><option>Licencia</option></select></label><label>Asignación<select wire:model="costCenterId"><option value="">Disponible · Sin centro asignado</option>@foreach($centers as $center)<option value="{{ $center->id }}">{{ $center->name }} ({{ $center->code }})</option>@endforeach</select></label><button class="primary-button" type="submit">Guardar cambios</button></form></section>
    </div>
</div></main></div>
