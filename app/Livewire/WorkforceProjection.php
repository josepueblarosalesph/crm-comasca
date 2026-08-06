<?php

namespace App\Livewire;

use App\Models\CostCenter;
use App\Models\Employee;
use App\Models\PersonnelProjection;
use Livewire\Attributes\Computed;
use Livewire\Component;

class WorkforceProjection extends Component
{
    public string $centerFilter = 'Todos';
    public string $roleFilter = 'Todos';
    public int $analysisOffset = 0;
    public bool $showForm = false;
    public ?int $costCenterId = null;
    public string $type = 'Alta';
    public string $role = 'Obreros';
    public int $quantity = 1;
    public string $effectiveDate = '';
    public string $reason = '';

    public function mount(): void
    {
        $this->effectiveDate = now()->addWeek()->toDateString();
    }

    #[Computed]
    public function centers()
    {
        return CostCenter::query()->where('code', 'like', 'CC-O%')->withCount('employees')->orderBy('name')->get();
    }

    #[Computed]
    public function projections()
    {
        return PersonnelProjection::query()->with('costCenter')->whereDate('effective_date', '>=', today())
            ->when($this->centerFilter !== 'Todos', fn ($query) => $query->where('cost_center_id', $this->centerFilter))
            ->when($this->roleFilter !== 'Todos', fn ($query) => $query->where('role', $this->roleFilter))
            ->whereDate('effective_date', '<=', today()->addWeeks(12))
            ->orderBy('effective_date')->get();
    }

    #[Computed]
    public function baseHeadcount(): int
    {
        return Employee::query()
            ->when($this->centerFilter !== 'Todos', fn ($query) => $query->where('cost_center_id', $this->centerFilter), fn ($query) => $query->whereIn('cost_center_id', $this->centers->pluck('id')))
            ->when($this->roleFilter !== 'Todos', fn ($query) => $query->where('role', $this->roleFilter))
            ->count();
    }

    #[Computed]
    public function projectedSeries()
    {
        return collect(range(0, 12))->map(function (int $week) {
            $date = today()->addWeeks($week);
            $delta = $this->projections->where('effective_date', '<=', $date)
                ->sum(fn ($movement) => $movement->type === 'Alta' ? $movement->quantity : -$movement->quantity);
            return ['week' => $week, 'date' => $date, 'total' => max(0, $this->baseHeadcount + $delta)];
        });
    }

    #[Computed]
    public function analysisHeadcount(): int
    {
        $date = today()->addDays($this->analysisOffset);
        $delta = $this->projections->where('effective_date', '<=', $date)
            ->sum(fn ($movement) => $movement->type === 'Alta' ? $movement->quantity : -$movement->quantity);
        return max(0, $this->baseHeadcount + $delta);
    }

    #[Computed]
    public function alerts()
    {
        $next30 = $this->projections->where('effective_date', '<=', today()->addDays(30));
        $bajas = $next30->where('type', 'Baja')->sum('quantity');
        $altas = $next30->where('type', 'Alta')->sum('quantity');
        $alerts = collect();
        if ($bajas > 0) $alerts->push(['level' => $bajas >= 5 ? 'high' : 'medium', 'count' => $bajas, 'title' => 'Bajas en los próximos 30 días', 'detail' => 'Conviene definir reemplazos o traslados antes de que se hagan efectivas.']);
        if ($altas > 0) $alerts->push(['level' => 'low', 'count' => $altas, 'title' => 'Altas programadas en 30 días', 'detail' => 'Verifica inducción, acceso y jefatura antes del ingreso.']);
        $net = $this->projectedSeries->last()['total'] - $this->baseHeadcount;
        if ($net < 0) $alerts->push(['level' => 'high', 'count' => abs($net), 'title' => 'Caída neta a 12 semanas', 'detail' => 'La dotación terminaría por debajo del nivel actual para el filtro seleccionado.']);
        return $alerts;
    }

    public function resetAnalysisDate(): void
    {
        $this->analysisOffset = 0;
    }

    public function save(): void
    {
        $data = $this->validate([
            'costCenterId' => 'required|exists:cost_centers,id', 'type' => 'required|in:Alta,Baja',
            'role' => 'required|max:80', 'quantity' => 'required|integer|min:1|max:500',
            'effectiveDate' => 'required|date|after_or_equal:today', 'reason' => 'nullable|max:180',
        ]);
        PersonnelProjection::create([
            'cost_center_id' => $data['costCenterId'], 'type' => $data['type'], 'role' => $data['role'],
            'quantity' => $data['quantity'], 'effective_date' => $data['effectiveDate'], 'reason' => $data['reason'],
        ]);
        $this->reset(['showForm', 'costCenterId', 'reason']);
        $this->type = 'Alta'; $this->role = 'Obreros'; $this->quantity = 1; $this->effectiveDate = now()->addWeek()->toDateString();
        unset($this->projections);
    }

    public function delete(int $id): void
    {
        PersonnelProjection::findOrFail($id)->delete();
        unset($this->projections);
    }

    public function render()
    {
        return view('livewire.workforce-projection', ['roles' => Employee::distinct()->orderBy('role')->pluck('role')])->layout('components.layouts.app');
    }
}
