<?php

namespace App\Livewire;

use App\Models\Employee;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

class PeopleIndex extends Component
{
    #[Url]
    public string $search = '';
    public string $status = 'Todos';

    #[Computed]
    public function people()
    {
        return Employee::query()->with('costCenter')
            ->when($this->search, fn ($q) => $q->where(fn ($q) => $q->where('name', 'like', "%{$this->search}%")->orWhere('role', 'like', "%{$this->search}%")->orWhere('rut', 'like', "%{$this->search}%")))
            ->when($this->status !== 'Todos', fn ($q) => $q->where('status', $this->status))
            ->orderBy('name')->get();
    }

    public function render()
    {
        return view('livewire.people-index')->layout('components.layouts.app');
    }
}
