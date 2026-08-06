<div class="app-shell"><x-sidebar /><main><x-topbar />
<div class="content module-page projection-page">
    <section class="page-heading"><div><p class="eyebrow">PLANIFICACIÓN / DOTACIÓN</p><h1>Proyección de personal</h1><p>Dotación disponible y movimientos de las próximas 12 semanas.</p></div><button class="primary-button" wire:click="$toggle('showForm')">+ Agregar movimiento</button></section>

    <section class="projection-control data-card">
        <div class="analysis-date"><div><small>FECHA DE ANÁLISIS</small><strong>{{ today()->addDays($analysisOffset)->locale('es')->translatedFormat('d-m-Y') }}</strong><span>{{ $analysisOffset === 0 ? 'Hoy' : 'En '.$analysisOffset.' días' }}</span></div><div class="analysis-slider"><input type="range" min="0" max="84" step="1" wire:model.live="analysisOffset" aria-label="Fecha de análisis"><button wire:click="resetAnalysisDate">Hoy</button></div></div>
        <div class="projection-kpis"><div><b>{{ $this->baseHeadcount }}</b><span>Dotación hoy</span><small>según filtro</small></div><div><b>{{ $this->analysisHeadcount }}</b><span>En fecha seleccionada</span><small>{{ $this->analysisHeadcount - $this->baseHeadcount >= 0 ? '+' : '' }}{{ $this->analysisHeadcount - $this->baseHeadcount }} cambio</small></div><div><b>{{ $this->projectedSeries->last()['total'] }}</b><span>En 12 semanas</span><small>{{ $this->projectedSeries->last()['total'] - $this->baseHeadcount >= 0 ? '+' : '' }}{{ $this->projectedSeries->last()['total'] - $this->baseHeadcount }} neto</small></div><div><b>{{ $this->projections->count() }}</b><span>Eventos</span><small>en el horizonte</small></div></div>
    </section>

    @if($showForm)<section class="data-card projection-form"><h2>Nuevo movimiento proyectado</h2><form wire:submit="save"><label>Obra<select wire:model="costCenterId"><option value="">Seleccionar obra</option>@foreach($this->centers as $center)<option value="{{ $center->id }}">{{ $center->name }}</option>@endforeach</select>@error('costCenterId')<small class="error">{{ $message }}</small>@enderror</label><label>Movimiento<select wire:model="type"><option>Alta</option><option>Baja</option></select></label><label>Cargo<select wire:model="role">@foreach($roles as $item)<option>{{ $item }}</option>@endforeach</select></label><label>Cantidad<input type="number" min="1" wire:model="quantity"></label><label>Fecha<input type="date" wire:model="effectiveDate"></label><label class="wide">Motivo<input wire:model="reason" placeholder="Ej. Inicio de terminaciones"></label><div class="form-actions wide"><button type="button" wire:click="$set('showForm',false)">Cancelar</button><button class="primary-button">Guardar proyección</button></div></form></section>@endif

    <section class="projection-chart data-card">
        <div class="projection-card-head"><div><h2>Dotación disponible, próximas 12 semanas</h2><p>Calculada a partir de las altas y bajas registradas.</p></div><div class="projection-filters"><select wire:model.live="centerFilter"><option>Todos</option>@foreach($this->centers as $center)<option value="{{ $center->id }}">{{ $center->name }}</option>@endforeach</select><select wire:model.live="roleFilter"><option>Todos</option>@foreach($roles as $item)<option>{{ $item }}</option>@endforeach</select></div></div>
        @php $series=$this->projectedSeries;$max=max($series->max('total'),1); @endphp
        <div class="headcount-chart" style="--analysis-position: {{ min(100, $analysisOffset / 84 * 100) }}%">
            <div class="analysis-marker"><i></i><span>Fecha análisis</span></div>
            @foreach($series as $point)<div class="chart-week"><span class="chart-value">{{ $point['total'] }}</span><div class="chart-bar"><i style="height:{{ max(8, $point['total'] / $max * 100) }}%"></i></div><small>{{ $point['date']->locale('es')->translatedFormat('d M') }}</small></div>@endforeach
        </div>
        <div class="chart-caption"><span><i></i> Dotación proyectada</span><b>{{ $this->baseHeadcount }} hoy → {{ $series->last()['total'] }} en 12 semanas</b></div>
    </section>

    <div class="projection-detail-grid">
        <section class="data-card projection-events"><div class="projection-card-head"><div><h2>Línea de eventos</h2><p>Movimientos que alteran la dotación según los filtros.</p></div></div><div class="compact-timeline">
            @forelse($this->projections as $movement)<article class="compact-event {{ strtolower($movement->type) }}"><i></i><time>{{ $movement->effective_date->locale('es')->translatedFormat('d-m-Y') }}</time><div><strong>{{ $movement->type }} de {{ $movement->quantity }} {{ $movement->role }}</strong><span>{{ $movement->costCenter->name }} · {{ $movement->reason ?: 'Sin observaciones' }}</span></div><button wire:click="delete({{ $movement->id }})" wire:confirm="¿Eliminar esta proyección?">×</button></article>@empty<div class="empty-state">Sin eventos en el rango.</div>@endforelse
        </div></section>
        <section class="data-card projection-alerts"><div class="projection-card-head"><div><h2>Alertas</h2><p>Recalculadas para el filtro seleccionado.</p></div></div>
            @forelse($this->alerts as $alert)<article class="projection-alert {{ $alert['level'] }}"><b>{{ $alert['count'] }}</b><div><strong>{{ $alert['title'] }}</strong><p>{{ $alert['detail'] }}</p></div></article>@empty<div class="empty-state">Sin alertas para este filtro.</div>@endforelse
        </section>
    </div>
</div></main></div>
