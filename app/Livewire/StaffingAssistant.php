<?php

namespace App\Livewire;

use App\Models\CostCenter;
use App\Models\Employee;
use App\Models\PersonnelProjection;
use Livewire\Component;

class StaffingAssistant extends Component
{
    public string $question = '';
    public array $messages = [];

    public function mount(): void
    {
        $this->messages[] = ['from' => 'assistant', 'text' => 'Dime qué cargo te falta y en qué obra. Revisaré personal disponible, otras obras y movimientos proyectados.', 'options' => []];
    }

    public function ask(?string $preset = null): void
    {
        $question = trim($preset ?? $this->question);
        if ($question === '') return;
        $this->messages[] = ['from' => 'user', 'text' => $question, 'options' => []];
        $this->messages[] = $this->buildAnswer($question);
        $this->question = '';
    }

    private function buildAnswer(string $question): array
    {
        $normalized = mb_strtolower($question);
        $role = str_contains($normalized, 'capata') ? 'Capataces' : (str_contains($normalized, 'obrer') ? 'Obreros' : null);
        $center = CostCenter::all()->first(fn ($center) => str_contains($normalized, mb_strtolower($center->name)) || str_contains($normalized, mb_strtolower($center->code)));

        if (! $role || ! $center) {
            return ['from' => 'assistant', 'text' => 'Necesito dos datos para darte una respuesta concreta: el cargo (obrero o capataz) y la obra de destino. Por ejemplo: “Me faltan 2 obreros en Obra 1”.', 'options' => []];
        }

        preg_match('/(\d+)/', $normalized, $matches);
        $needed = max(1, (int) ($matches[1] ?? 1));
        $available = Employee::whereNull('cost_center_id')->where('role', $role)->get();
        $minimum = $role === 'Capataces' ? 2 : 8;
        $donors = CostCenter::whereKeyNot($center->id)->withCount(['employees as role_count' => fn ($query) => $query->where('role', $role)])->get()
            ->map(fn ($donor) => ['center' => $donor->name, 'movable' => max(0, $donor->role_count - $minimum)])
            ->filter(fn ($donor) => $donor['movable'] > 0)->sortByDesc('movable')->values();
        $upcoming = PersonnelProjection::where('cost_center_id', $center->id)->where('role', $role)->whereDate('effective_date', '<=', today()->addDays(30))->get();
        $projectedNet = $upcoming->sum(fn ($movement) => $movement->type === 'Alta' ? $movement->quantity : -$movement->quantity);

        $options = [];
        if ($available->isNotEmpty()) $options[] = ['title' => 'Asignar disponibles', 'detail' => min($needed, $available->count()).' persona(s): '.$available->take($needed)->pluck('name')->join(', ').'.', 'kind' => 'recommended'];
        foreach ($donors->take(2) as $donor) $options[] = ['title' => 'Traslado desde '.$donor['center'], 'detail' => 'Hasta '.min($needed, $donor['movable']).' '.$role.' sin bajar el mínimo operativo estimado.', 'kind' => 'transfer'];
        $covered = min($needed, $available->count() + $donors->sum('movable'));
        if ($covered < $needed) $options[] = ['title' => 'Contratación temporal', 'detail' => 'Faltaría cubrir '.($needed - $covered).' persona(s) después de los movimientos internos.', 'kind' => 'external'];

        $projectionText = $projectedNet === 0 ? 'No hay movimientos netos programados para este cargo en 30 días.' : 'La proyección a 30 días agrega un saldo de '.($projectedNet > 0 ? '+' : '').$projectedNet.' persona(s).';
        return ['from' => 'assistant', 'text' => "Para cubrir {$needed} {$role} en {$center->name}: {$projectionText} Estas son las alternativas, ordenadas por menor impacto:", 'options' => $options];
    }

    public function render()
    {
        return view('livewire.staffing-assistant')->layout('components.layouts.app');
    }
}
