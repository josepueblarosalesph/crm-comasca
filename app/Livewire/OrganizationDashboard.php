<?php

namespace App\Livewire;

use App\Models\CostCenter;
use App\Models\Employee;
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
        return CostCenter::query()->with(['employees.directReports'])->get();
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
