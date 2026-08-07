<?php

namespace App\Livewire;

use App\Models\CostCenter;
use Livewire\Attributes\Computed;
use Livewire\Component;

class CostCentersManager extends Component
{
    public ?int $editingId = null;

    public string $name = '';

    public string $code = '';

    public string $location = '';

    public string $color = 'blue';

    public bool $showForm = false;

    protected function rules(): array
    {
        return ['name' => 'required|min:3|max:100', 'code' => 'required|max:20|unique:cost_centers,code,'.($this->editingId ?? 'NULL'), 'location' => 'required|max:150', 'color' => 'required|in:blue,amber,teal,purple'];
    }

    #[Computed]
    public function centers()
    {
        return CostCenter::withCount(['employees', 'machineries', 'vehicles'])->orderBy('name')->get();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $center = CostCenter::findOrFail($id);
        $this->editingId = $id;
        $this->name = $center->name;
        $this->code = $center->code;
        $this->location = $center->location;
        $this->color = $center->color;
        $this->showForm = true;
    }

    public function save(): void
    {
        $data = $this->validate();
        CostCenter::updateOrCreate(['id' => $this->editingId], $data);
        $this->resetForm();
        unset($this->centers);
    }

    public function delete(int $id): void
    {
        CostCenter::findOrFail($id)->delete();
        unset($this->centers);
    }

    public function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'code', 'location']);
        $this->color = 'blue';
        $this->showForm = false;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.cost-centers-manager')->layout('components.layouts.app');
    }
}
