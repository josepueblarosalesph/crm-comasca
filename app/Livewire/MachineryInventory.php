<?php

namespace App\Livewire;

use App\Models\CostCenter;
use App\Models\Machinery;
use Livewire\Attributes\Computed;
use Livewire\Component;

class MachineryInventory extends Component
{
    public ?int $editingId = null;

    public ?int $cost_center_id = null;

    public string $code = '';

    public string $name = '';

    public string $category = 'Mayor';

    public string $type = '';

    public string $brand = '';

    public string $model = '';

    public string $status = 'Operativa';

    public string $responsible = '';

    public string $next_maintenance_at = '';

    public string $notes = '';

    public string $search = '';

    public string $categoryFilter = 'Todas';

    public string $statusFilter = 'Todos';

    public string $centerFilter = 'Todos';

    public bool $showForm = false;

    protected function rules(): array
    {
        return [
            'cost_center_id' => 'nullable|exists:cost_centers,id',
            'code' => 'required|max:30|unique:machineries,code,'.($this->editingId ?? 'NULL'),
            'name' => 'required|min:3|max:120',
            'category' => 'required|in:Mayor,Menor',
            'type' => 'required|max:100',
            'brand' => 'nullable|max:100',
            'model' => 'nullable|max:100',
            'status' => 'required|in:Operativa,Disponible,Mantención,Detenida',
            'responsible' => 'nullable|max:120',
            'next_maintenance_at' => 'nullable|date',
            'notes' => 'nullable|max:1000',
        ];
    }

    #[Computed]
    public function centers()
    {
        return CostCenter::orderBy('name')->get();
    }

    #[Computed]
    public function machines()
    {
        return Machinery::query()->with('costCenter')
            ->when(trim($this->search) !== '', function ($query) {
                $term = trim($this->search);
                $query->where(fn ($q) => $q->where('name', 'like', "%{$term}%")
                    ->orWhere('code', 'like', "%{$term}%")
                    ->orWhere('type', 'like', "%{$term}%")
                    ->orWhere('brand', 'like', "%{$term}%"));
            })
            ->when($this->categoryFilter !== 'Todas', fn ($q) => $q->where('category', $this->categoryFilter))
            ->when($this->statusFilter !== 'Todos', fn ($q) => $q->where('status', $this->statusFilter))
            ->when($this->centerFilter === 'Sin asignar', fn ($q) => $q->whereNull('cost_center_id'))
            ->when(is_numeric($this->centerFilter), fn ($q) => $q->where('cost_center_id', (int) $this->centerFilter))
            ->orderBy('category')->orderBy('name')->get();
    }

    #[Computed]
    public function summary(): array
    {
        return [
            'total' => Machinery::count(),
            'mayor' => Machinery::where('category', 'Mayor')->count(),
            'menor' => Machinery::where('category', 'Menor')->count(),
            'disponible' => Machinery::whereNull('cost_center_id')->count(),
        ];
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $machine = Machinery::findOrFail($id);
        $this->editingId = $machine->id;
        $this->cost_center_id = $machine->cost_center_id;
        $this->code = $machine->code;
        $this->name = $machine->name;
        $this->category = $machine->category;
        $this->type = $machine->type;
        $this->brand = $machine->brand ?? '';
        $this->model = $machine->model ?? '';
        $this->status = $machine->status;
        $this->responsible = $machine->responsible ?? '';
        $this->next_maintenance_at = $machine->next_maintenance_at?->format('Y-m-d') ?? '';
        $this->notes = $machine->notes ?? '';
        $this->showForm = true;
    }

    public function save(): void
    {
        $data = $this->validate();
        $data['cost_center_id'] = $data['cost_center_id'] ?: null;
        $data['next_maintenance_at'] = $data['next_maintenance_at'] ?: null;
        Machinery::updateOrCreate(['id' => $this->editingId], $data);
        session()->flash('success', $this->editingId ? 'Maquinaria actualizada.' : 'Maquinaria agregada al inventario.');
        $this->resetForm();
        unset($this->machines, $this->summary);
    }

    public function delete(int $id): void
    {
        Machinery::findOrFail($id)->delete();
        unset($this->machines, $this->summary);
    }

    public function resetForm(): void
    {
        $this->reset(['editingId', 'cost_center_id', 'code', 'name', 'type', 'brand', 'model', 'responsible', 'next_maintenance_at', 'notes']);
        $this->category = 'Mayor';
        $this->status = 'Operativa';
        $this->showForm = false;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.machinery-inventory')->layout('components.layouts.app');
    }
}
