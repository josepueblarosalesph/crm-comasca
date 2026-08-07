<?php

namespace App\Livewire;

use App\Models\CostCenter;
use App\Models\Employee;
use App\Models\Machinery;
use App\Models\Vehicle;
use Livewire\Attributes\Computed;
use Livewire\Component;

class OrganizationDashboard extends Component
{
    public array $expandedCenters = [];

    public array $expandedRoles = [];

    public array $expandedPeople = [];

    public string $search = '';

    public bool $showNames = false;

    public string $roleFilter = 'Todos';

    public bool $showDetail = false;

    public string $detailTitle = '';

    public string $detailType = '';

    public array $detailItems = [];

    #[Computed]
    public function roles()
    {
        return Employee::query()->distinct()->orderBy('role')->pluck('role');
    }

    public function toggleCenter(int $centerId): void
    {
        $this->expandedCenters[$centerId] = ! ($this->expandedCenters[$centerId] ?? false);
    }

    public function toggleRole(int $centerId, string $role): void
    {
        $key = $centerId.'-'.$role;
        $this->expandedRoles[$key] = ! ($this->expandedRoles[$key] ?? false);
    }

    public function togglePerson(int $personId): void
    {
        $this->expandedPeople[$personId] = ! ($this->expandedPeople[$personId] ?? false);
    }

    public function toggleNames(): void
    {
        $this->showNames = ! $this->showNames;
    }

    public function expandAll(): void
    {
        foreach ($this->centers as $center) {
            $this->expandedCenters[$center->id] = true;
            foreach ($center->employees as $employee) {
                $this->expandedPeople[$employee->id] = true;
            }
        }
    }

    #[Computed]
    public function centers()
    {
        return CostCenter::query()->with(['employees.directReports', 'machineries', 'vehicles'])->orderBy('sort_order')->orderBy('name')->get();
    }

    #[Computed]
    public function organizationTree()
    {
        $centers = $this->centers;
        foreach ($centers as $center) {
            $center->setRelation('children', $centers->where('parent_id', $center->id)->values());
        }

        return $centers->whereNull('parent_id')->values();
    }

    public function unitMetrics(CostCenter $unit): array
    {
        $ids = $this->metricUnitIds($unit);

        return [
            'people' => $this->centers->whereIn('id', $ids)->sum(fn ($center) => $this->roleFilter === 'Todos' ? $center->employees->count() : $center->employees->where('role', $this->roleFilter)->count()),
            'vehicles' => $this->centers->whereIn('id', $ids)->sum(fn ($center) => $center->vehicles->count()),
            'major' => $this->centers->whereIn('id', $ids)->sum(fn ($center) => $center->machineries->where('category', 'Mayor')->count()),
            'minor' => $this->centers->whereIn('id', $ids)->sum(fn ($center) => $center->machineries->where('category', 'Menor')->count()),
        ];
    }

    public function openDetail(int $unitId, string $type): void
    {
        abort_unless(in_array($type, ['people', 'vehicles', 'major', 'minor'], true), 404);
        $unit = $this->centers->firstWhere('id', $unitId) ?? abort(404);
        $ids = $this->metricUnitIds($unit);
        $this->detailType = $type;
        $this->detailTitle = match ($type) {
            'people' => 'Personas en '.$unit->name,
            'vehicles' => 'Vehículos en '.$unit->name,
            'major' => 'Maquinaria mayor en '.$unit->name,
            'minor' => 'Maquinaria menor en '.$unit->name,
        };
        $this->detailItems = match ($type) {
            'people' => Employee::with('costCenter')->whereIn('cost_center_id', $ids)->when($this->roleFilter !== 'Todos', fn ($query) => $query->where('role', $this->roleFilter))->orderBy('role')->orderBy('name')->get()
                ->map(fn ($item) => ['id' => $item->id, 'name' => $item->name, 'meta' => $item->role.' · '.($item->costCenter?->name ?? 'Sin asignar'), 'url' => route('people.show', $item)])->all(),
            'vehicles' => Vehicle::with(['costCenter', 'employee'])->whereIn('cost_center_id', $ids)->orderBy('name')->get()
                ->map(fn ($item) => ['name' => $item->name, 'meta' => $item->plate.' · '.($item->employee?->name ?? 'Sin persona').' · '.($item->costCenter?->name ?? ''), 'url' => route('vehicles.index')])->all(),
            'major', 'minor' => Machinery::with('costCenter')->whereIn('cost_center_id', $ids)->where('category', $type === 'major' ? 'Mayor' : 'Menor')->orderBy('name')->get()
                ->map(fn ($item) => ['name' => $item->name, 'meta' => $item->code.' · '.$item->type.' · '.($item->costCenter?->name ?? ''), 'url' => route('machinery.index')])->all(),
        };
        $this->showDetail = true;
    }

    public function closeDetail(): void
    {
        $this->showDetail = false;
        $this->detailItems = [];
    }

    private function subtreeIds(CostCenter $unit): array
    {
        $ids = [$unit->id];
        foreach ($unit->children as $child) {
            $ids = array_merge($ids, $this->subtreeIds($child));
        }

        return $ids;
    }

    private function metricUnitIds(CostCenter $unit): array
    {
        return in_array($unit->unit_type, ['Directorio', 'Área', 'Obra'], true)
            ? $this->subtreeIds($unit)
            : [$unit->id];
    }

    #[Computed]
    public function searchResults()
    {
        $term = trim($this->search);

        if (mb_strlen($term) < 2) {
            return collect();
        }

        return Employee::query()->with('costCenter')
            ->where(function ($query) use ($term) {
                $query->where('name', 'like', "%{$term}%")
                    ->orWhere('rut', 'like', "%{$term}%")
                    ->orWhere('role', 'like', "%{$term}%")
                    ->orWhere('specialty', 'like', "%{$term}%")
                    ->orWhereHas('costCenter', fn ($center) => $center->where('name', 'like', "%{$term}%"));
            })
            ->orderBy('name')
            ->limit(8)
            ->get();
    }

    public function clearSearch(): void
    {
        $this->search = '';
        unset($this->searchResults);
    }

    public function render()
    {
        return view('livewire.organization-dashboard')->layout('components.layouts.app');
    }
}
