<?php

namespace App\Livewire;

use App\Models\Employee;
use App\Models\Machinery;
use App\Models\ResourceMovement;
use App\Models\Vehicle;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

class ResourceInventory extends Component
{
    #[Url]
    public string $tab = 'personas';

    #[Url]
    public string $search = '';

    public function selectTab(string $tab): void
    {
        abort_unless(in_array($tab, ['personas', 'vehiculos', 'mayor', 'menor', 'movimientos'], true), 404);
        $this->tab = $tab;
        $this->search = '';
    }

    #[Computed]
    public function counts(): array
    {
        return ['personas' => Employee::count(), 'vehiculos' => Vehicle::count(),
            'mayor' => Machinery::where('category', 'Mayor')->count(), 'menor' => Machinery::where('category', 'Menor')->count(),
            'movimientos' => ResourceMovement::where('moved_at', '>=', now()->subDays(30))->count()];
    }

    #[Computed]
    public function resources()
    {
        $term = trim($this->search);

        return match ($this->tab) {
            'personas' => Employee::with(['costCenter', 'supervisor'])->when($term, fn ($q) => $q->where(fn ($inner) => $inner->where('name', 'like', "%{$term}%")->orWhere('rut', 'like', "%{$term}%")->orWhere('role', 'like', "%{$term}%")))->orderBy('name')->get(),
            'vehiculos' => Vehicle::with(['costCenter', 'employee'])->when($term, fn ($q) => $q->where(fn ($inner) => $inner->where('name', 'like', "%{$term}%")->orWhere('plate', 'like', "%{$term}%")->orWhere('responsible', 'like', "%{$term}%")))->orderBy('name')->get(),
            'mayor', 'menor' => Machinery::with('costCenter')->where('category', $this->tab === 'mayor' ? 'Mayor' : 'Menor')->when($term, fn ($q) => $q->where(fn ($inner) => $inner->where('name', 'like', "%{$term}%")->orWhere('code', 'like', "%{$term}%")->orWhere('responsible', 'like', "%{$term}%")))->orderBy('name')->get(),
            'movimientos' => ResourceMovement::where('moved_at', '>=', now()->subDays(30))->when($term, fn ($q) => $q->where(fn ($inner) => $inner->where('resource_code', 'like', "%{$term}%")->orWhere('resource_name', 'like', "%{$term}%")->orWhere('previous_cost_center', 'like', "%{$term}%")->orWhere('new_cost_center', 'like', "%{$term}%")))->orderByDesc('moved_at')->get(),
        };
    }

    public function render()
    {
        return view('livewire.resource-inventory')->layout('components.layouts.app');
    }
}
