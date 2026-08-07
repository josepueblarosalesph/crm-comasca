<?php

namespace App\Livewire;

use App\Models\ResourceMovement;
use Livewire\Attributes\Computed;
use Livewire\Component;

class ResourceMovements extends Component
{
    public string $search = '';

    public string $type = 'Todos';

    #[Computed]
    public function movements()
    {
        $term = trim($this->search);

        return ResourceMovement::query()->where('moved_at', '>=', now()->subDays(30))
            ->when($this->type !== 'Todos', fn ($query) => $query->where('resource_type', $this->type))
            ->when($term, fn ($query) => $query->where(fn ($inner) => $inner->where('resource_code', 'like', "%{$term}%")
                ->orWhere('resource_name', 'like', "%{$term}%")->orWhere('previous_cost_center', 'like', "%{$term}%")->orWhere('new_cost_center', 'like', "%{$term}%")))
            ->orderByDesc('moved_at')->get();
    }

    #[Computed]
    public function types()
    {
        return ResourceMovement::where('moved_at', '>=', now()->subDays(30))->distinct()->orderBy('resource_type')->pluck('resource_type');
    }

    public function render()
    {
        return view('livewire.resource-movements')->layout('components.layouts.app');
    }
}
