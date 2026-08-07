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

    public ?int $supervisorId = null;

    public bool $saved = false;

    public function mount(Employee $employee): void
    {
        $this->employee = $employee;
        $this->status = $employee->status;
        $this->costCenterId = $employee->cost_center_id;
        $this->supervisorId = $employee->supervisor_id;
    }

    public function save(): void
    {
        $this->validate(['status' => 'required|in:Activo,Ausente,Licencia', 'costCenterId' => 'nullable|exists:cost_centers,id', 'supervisorId' => 'nullable|exists:employees,id']);

        if (! $this->costCenterId) {
            $this->supervisorId = null;
        }
        if ($this->supervisorId) {
            $supervisor = Employee::findOrFail($this->supervisorId);
            if ($supervisor->cost_center_id !== $this->costCenterId || $supervisor->id === $this->employee->id || in_array($supervisor->id, $this->employee->descendants(), true) || ! $supervisor->canSupervise($this->employee)) {
                $this->addError('supervisorId', 'La jefatura debe ser del mismo centro, tener un rango igual o superior y no puede generar un ciclo.');

                return;
            }
        }

        $this->employee->update(['status' => $this->status, 'cost_center_id' => $this->costCenterId, 'supervisor_id' => $this->supervisorId]);
        $this->employee->vehicles()->update(['cost_center_id' => $this->costCenterId]);
        $this->employee->refresh()->load(['costCenter', 'supervisor', 'vehicles']);
        $this->saved = true;
    }

    public function render()
    {
        $excluded = array_merge([$this->employee->id], $this->employee->descendants());
        $minimumRank = $this->employee->rankLevel();
        $eligibleRoles = collect(Employee::ROLE_RANKS)->filter(fn (int $rank) => $rank >= $minimumRank)->keys();
        $supervisors = Employee::query()->where('cost_center_id', $this->costCenterId)
            ->whereIn('role', $eligibleRoles)->whereNotIn('id', $excluded)
            ->orderByRaw("CASE role WHEN 'Gerencia' THEN 1 WHEN 'Jefatura' THEN 2 WHEN 'Supervisores' THEN 3 WHEN 'Capataces' THEN 4 ELSE 5 END")
            ->orderBy('name')->get();

        return view('livewire.person-show', ['centers' => CostCenter::orderBy('name')->get(), 'supervisors' => $supervisors])->layout('components.layouts.app');
    }
}
