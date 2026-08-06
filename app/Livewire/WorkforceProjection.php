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
            ->orderBy('effective_date')->get();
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
