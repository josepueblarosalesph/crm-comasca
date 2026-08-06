<?php

namespace App\Livewire;

use App\Models\Employee;
use Livewire\Attributes\Computed;
use Livewire\Component;

class AvailablePeople extends Component
{
    public string $search = '';

    #[Computed]
    public function people()
    {
        return Employee::query()->whereNull('cost_center_id')
            ->when($this->search, fn ($q) => $q->where(fn ($q) => $q->where('name', 'like', "%{$this->search}%")->orWhere('role', 'like', "%{$this->search}%")->orWhere('specialty', 'like', "%{$this->search}%")))
            ->orderBy('name')->get();
    }

    public function render()
    {
        return view('livewire.available-people')->layout('components.layouts.app');
    }
}
