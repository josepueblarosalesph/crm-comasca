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
        $this->messages[] = ['from' => 'assistant', 'text' => 'Hola. Puedo responder consultas breves sobre disponibilidad, movimientos recientes y distribución de recursos.', 'options' => [], 'workSummary' => []];
    }

    public function ask(?string $preset = null): void
    {
        $question = trim($preset ?? $this->question);
        if ($question === '') {
            return;
        }
        $this->messages[] = ['from' => 'user', 'text' => $question, 'options' => [], 'workSummary' => []];

        $answer = $this->answer($question);
        $this->messages[] = [
            'from' => 'assistant',
            'text' => is_array($answer) ? $answer['text'] : $answer,
            'options' => [],
            'workSummary' => is_array($answer) ? $answer['workSummary'] : [],
        ];
        $this->question = '';
    }

    private function answer(string $question): string|array
    {
        $normalized = mb_strtolower($question);
        if (str_contains($normalized, 'disponible')) {
            return 'Recursos sin centro de coste: '.Employee::whereNull('cost_center_id')->count().' personas, '.Vehicle::whereNull('cost_center_id')->count().' vehículos, '.Machinery::whereNull('cost_center_id')->where('category', 'Mayor')->count().' máquinas mayores y '.Machinery::whereNull('cost_center_id')->where('category', 'Menor')->count().' máquinas menores.';
        }
        if (str_contains($normalized, 'movimiento') || str_contains($normalized, 'día anterior') || str_contains($normalized, 'ayer')) {
            $movements = ResourceMovement::whereDate('moved_at', today()->subDay())->get();
            if ($movements->isEmpty()) {
                return 'No hay movimientos registrados durante el día anterior.';
            }
            $summary = $movements->groupBy('resource_type')->map(fn ($items, $type) => $items->count().' de '.$type)->values()->join(', ');

            return 'Ayer se registraron '.$movements->count().' movimientos: '.$summary.'. Puedes revisar el detalle en el módulo Movimientos.';
        }
        if (str_contains($normalized, 'jornalero') || str_contains($normalized, 'cuadrilla')) {
            $works = CostCenter::where('unit_type', 'Obra')->orderBy('sort_order')->get();
            $workSummary = $works->map(function ($work) {
                $ids = $this->descendantIds($work);
                $crews = CostCenter::whereIn('id', $ids)
                    ->where('unit_type', 'Cuadrilla')
                    ->withCount(['employees as journal_count' => fn ($query) => $query->where('specialty', 'Jornal')])
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->get();

                return [
                    'name' => $work->name,
                    'total' => Employee::whereIn('cost_center_id', $ids)->where('specialty', 'Jornal')->count(),
                    'crews' => $crews->map(fn ($crew) => [
                        'name' => $crew->name,
                        'count' => $crew->journal_count,
                    ])->all(),
                ];
            })->all();

            return [
                'text' => 'Distribución actual de jornaleros por obra y cuadrilla:',
                'workSummary' => $workSummary,
            ];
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
