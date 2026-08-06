<?php

namespace App\Livewire;

use App\Models\CostCenter;
use Livewire\Attributes\Computed;
use Livewire\Component;

class OrganizationDashboard extends Component
{
    public array $expandedCenters = [];
    public array $expandedRoles = [];
    public array $expandedPeople = [];
    public string $search = '';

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

    public function render()
    {
        return view('livewire.organization-dashboard')->layout('components.layouts.app');
    }
}
