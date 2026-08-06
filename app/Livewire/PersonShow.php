<?php

namespace App\Livewire;

use App\Models\CostCenter;
use App\Models\Employee;
use Livewire\Component;

class PersonShow extends Component
{
    public Employee $employee;
    public string $status = '';
    public ?int $costCenterId = null;
    public bool $saved = false;

    public function mount(Employee $employee): void
    {
        $this->employee = $employee;
        $this->status = $employee->status;
        $this->costCenterId = $employee->cost_center_id;
    }

    public function save(): void
    {
        $this->validate(['status' => 'required|in:Activo,Ausente,Licencia', 'costCenterId' => 'nullable|exists:cost_centers,id']);
        $this->employee->update(['status' => $this->status, 'cost_center_id' => $this->costCenterId]);
        $this->employee->refresh()->load('costCenter');
        $this->saved = true;
    }

    public function render()
    {
        return view('livewire.person-show', ['centers' => CostCenter::orderBy('name')->get()])->layout('components.layouts.app');
    }
}
