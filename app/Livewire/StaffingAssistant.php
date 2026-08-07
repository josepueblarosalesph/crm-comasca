<?php

namespace App\Livewire;

use App\Models\CostCenter;
use App\Models\Employee;
use App\Models\Machinery;
use App\Models\ResourceMovement;
use App\Models\Vehicle;
use Livewire\Component;

class StaffingAssistant extends Component
{
    public string $question = '';

    public array $messages = [];

    public function mount(): void
    {
        $this->messages[] = ['from' => 'assistant', 'text' => 'Hola. Puedo responder consultas breves sobre disponibilidad, movimientos recientes y distribución de recursos.', 'options' => []];
    }

    public function ask(?string $preset = null): void
    {
        $question = trim($preset ?? $this->question);
        if ($question === '') {
            return;
        }
        $this->messages[] = ['from' => 'user', 'text' => $question, 'options' => []];
        $this->messages[] = ['from' => 'assistant', 'text' => $this->answer($question), 'options' => []];
        $this->question = '';
    }

    private function answer(string $question): string
    {
        $normalized = mb_strtolower($question);
        if (str_contains($normalized, 'disponible')) {
            return 'Recursos sin centro de coste: '.Employee::whereNull('cost_center_id')->count().' personas, '.Vehicle::whereNull('cost_center_id')->count().' vehículos, '.Machinery::whereNull('cost_center_id')->where('category', 'Mayor')->count().' máquinas mayores y '.Machinery::whereNull('cost_center_id')->where('category', 'Menor')->count().' máquinas menores.';
        }
        if (str_contains($normalized, 'movimiento') || str_contains($normalized, 'día anterior') || str_contains($normalized, 'ayer')) {
            $movements = ResourceMovement::whereDate('moved_at', yesterday())->get();
            if ($movements->isEmpty()) {
                return 'No hay movimientos registrados durante el día anterior.';
            }
            $summary = $movements->groupBy('resource_type')->map(fn ($items, $type) => $items->count().' de '.$type)->values()->join(', ');

            return 'Ayer se registraron '.$movements->count().' movimientos: '.$summary.'. Puedes revisar el detalle en Inventario de Recursos → Movimientos.';
        }
        if (str_contains($normalized, 'jornalero') || str_contains($normalized, 'cuadrilla')) {
            $crews = CostCenter::where('unit_type', 'Cuadrilla')->withCount(['employees as journal_count' => fn ($query) => $query->where('specialty', 'Jornal')])->orderBy('code')->get();
            $crewSummary = $crews->filter(fn ($crew) => $crew->journal_count > 0)->map(fn ($crew) => $crew->name.' ('.$crew->code.'): '.$crew->journal_count)->join('; ');
            $works = CostCenter::where('unit_type', 'Obra')->orderBy('sort_order')->get();
            $workSummary = $works->map(function ($work) {
                $ids = $this->descendantIds($work);

                return $work->name.': '.Employee::whereIn('cost_center_id', $ids)->where('specialty', 'Jornal')->count();
            })->join('; ');

            return 'Jornaleros por cuadrilla: '.($crewSummary ?: 'sin jornaleros registrados').'. Totales por obra: '.$workSummary.'.';
        }

        return 'Puedo ayudarte con tres consultas: recursos disponibles, resumen de movimientos de ayer y cantidad de jornaleros por cuadrilla y obra.';
    }

    private function descendantIds(CostCenter $center): array
    {
        $ids = [$center->id];
        foreach ($center->children as $child) {
            $ids = array_merge($ids, $this->descendantIds($child));
        }

        return $ids;
    }

    public function render()
    {
        return view('livewire.staffing-assistant')->layout('components.layouts.app');
    }
}
