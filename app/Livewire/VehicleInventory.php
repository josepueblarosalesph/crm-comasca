<?php

namespace App\Livewire;

use App\Models\CostCenter;
use App\Models\Employee;
use App\Models\Vehicle;
use Livewire\Attributes\Computed;
use Livewire\Component;

class VehicleInventory extends Component
{
    public ?int $editingId = null;

    public ?int $cost_center_id = null;

    public ?int $employee_id = null;

    public string $plate = '';

    public string $name = '';

    public string $type = 'Camioneta';

    public string $brand = '';

    public string $model = '';

    public ?int $year = null;

    public int $mileage = 0;

    public string $status = 'Operativo';

    public string $responsible = '';

    public string $next_maintenance_at = '';

    public string $notes = '';

    public string $search = '';

    public string $statusFilter = 'Todos';

    public string $centerFilter = 'Todos';

    public bool $showForm = false;

    protected function rules(): array
    {
        return [
            'cost_center_id' => 'nullable|exists:cost_centers,id',
            'employee_id' => 'nullable|exists:employees,id',
            'plate' => 'required|max:12|unique:vehicles,plate,'.($this->editingId ?? 'NULL'),
            'name' => 'required|min:3|max:120', 'type' => 'required|max:80',
            'brand' => 'nullable|max:80', 'model' => 'nullable|max:80',
            'year' => 'nullable|integer|min:1980|max:'.(now()->year + 1),
            'mileage' => 'required|integer|min:0|max:3000000',
            'status' => 'required|in:Operativo,Disponible,Mantención,Fuera de servicio',
            'responsible' => 'nullable|max:120', 'next_maintenance_at' => 'nullable|date',
            'notes' => 'nullable|max:1000',
        ];
    }

    #[Computed]
    public function centers()
    {
        return CostCenter::orderBy('name')->get();
    }

    #[Computed]
    public function employees()
    {
        return Employee::with('costCenter')->orderBy('name')->get();
    }

    #[Computed]
    public function vehicles()
    {
        return Vehicle::query()->with(['costCenter', 'employee'])
            ->when(trim($this->search) !== '', function ($query) {
                $term = trim($this->search);
                $query->where(fn ($q) => $q->where('name', 'like', "%{$term}%")->orWhere('plate', 'like', "%{$term}%")
                    ->orWhere('type', 'like', "%{$term}%")->orWhere('brand', 'like', "%{$term}%")->orWhere('responsible', 'like', "%{$term}%"));
            })
            ->when($this->statusFilter !== 'Todos', fn ($q) => $q->where('status', $this->statusFilter))
            ->when($this->centerFilter === 'Sin asignar', fn ($q) => $q->whereNull('cost_center_id'))
            ->when(is_numeric($this->centerFilter), fn ($q) => $q->where('cost_center_id', (int) $this->centerFilter))
            ->orderBy('name')->get();
    }

    #[Computed]
    public function summary(): array
    {
        return ['total' => Vehicle::count(), 'operativos' => Vehicle::where('status', 'Operativo')->count(),
            'mantencion' => Vehicle::where('status', 'Mantención')->count(), 'disponibles' => Vehicle::whereNull('cost_center_id')->count()];
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $vehicle = Vehicle::findOrFail($id);
        foreach (['plate', 'name', 'type', 'brand', 'model', 'status', 'responsible', 'notes'] as $field) {
            $this->{$field} = $vehicle->{$field} ?? '';
        }
        $this->cost_center_id = $vehicle->cost_center_id;
        $this->employee_id = $vehicle->employee_id;
        $this->year = $vehicle->year;
        $this->mileage = $vehicle->mileage;
        $this->editingId = $vehicle->id;
        $this->next_maintenance_at = $vehicle->next_maintenance_at?->format('Y-m-d') ?? '';
        $this->showForm = true;
    }

    public function save(): void
    {
        $data = $this->validate();
        $data['plate'] = mb_strtoupper(trim($data['plate']));
        if ($data['employee_id']) {
            $data['cost_center_id'] = Employee::findOrFail($data['employee_id'])->cost_center_id;
        }
        $data['cost_center_id'] = $data['cost_center_id'] ?: null;
        $data['next_maintenance_at'] = $data['next_maintenance_at'] ?: null;
        Vehicle::updateOrCreate(['id' => $this->editingId], $data);
        session()->flash('success', $this->editingId ? 'Vehículo actualizado.' : 'Vehículo agregado al inventario.');
        $this->resetForm();
        unset($this->vehicles, $this->summary);
    }

    public function delete(int $id): void
    {
        Vehicle::findOrFail($id)->delete();
        unset($this->vehicles, $this->summary);
    }

    public function resetForm(): void
    {
        $this->reset(['editingId', 'cost_center_id', 'employee_id', 'plate', 'name', 'brand', 'model', 'year', 'responsible', 'next_maintenance_at', 'notes']);
        $this->type = 'Camioneta';
        $this->mileage = 0;
        $this->status = 'Operativo';
        $this->showForm = false;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.vehicle-inventory')->layout('components.layouts.app');
    }
}
