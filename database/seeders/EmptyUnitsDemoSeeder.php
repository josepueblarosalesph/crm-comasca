<?php

namespace Database\Seeders;

use App\Models\CostCenter;
use App\Models\Employee;
use App\Models\Machinery;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class EmptyUnitsDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $firstNames = ['Martín', 'Sofía', 'Benjamín', 'Antonia', 'Vicente', 'Josefa', 'Maximiliano', 'Isidora'];
        $lastNames = ['Araya', 'Castro', 'Navarro', 'Vega', 'Tapia', 'Reyes', 'Cortés', 'Campos'];

        foreach (CostCenter::where('unit_type', 'Obra')->orderBy('sort_order')->get() as $work) {
            $workNumber = (int) preg_replace('/\D/', '', $work->code);
            $workAdmin = $work->children()->where('unit_type', 'Administración de obra')->first();
            if (! $workAdmin) {
                continue;
            }

            if (! $workAdmin->employees()->exists()) {
                foreach ([['Jefatura', 'Administrador de obra'], ['Administrativos', 'Control documental']] as $index => [$role, $specialty]) {
                    $this->employee($workAdmin, "admin{$workNumber}-{$index}@constructoranexo.cl", "Administración {$workNumber} ".($index + 1), $role, $specialty, "31.{$workNumber}10{$index}00-{$index}");
                }
            }
            if (! $workAdmin->vehicles()->exists()) {
                Vehicle::updateOrCreate(['plate' => "ADM{$workNumber}-01"], [
                    'cost_center_id' => $workAdmin->id, 'name' => "Camioneta administrativa Obra {$workNumber}",
                    'type' => 'Camioneta', 'brand' => 'Toyota', 'model' => 'Hilux', 'year' => 2023,
                    'mileage' => 18000 + ($workNumber * 5300), 'status' => 'Operativo',
                    'responsible' => "Administración Obra {$workNumber}", 'next_maintenance_at' => now()->addDays(30 + $workNumber),
                ]);
            }

            foreach ($workAdmin->children()->where('unit_type', 'Cuadrilla')->orderBy('sort_order')->get() as $crew) {
                $crewNumber = (int) preg_replace('/\D/', '', str($crew->code)->afterLast('-')->toString());
                if (! $crew->employees()->exists()) {
                    $foreman = $this->employee($crew, "capataz{$workNumber}{$crewNumber}@constructoranexo.cl", "Capataz Obra {$workNumber}-{$crewNumber}", 'Capataces', 'Obra gruesa', "32.{$workNumber}{$crewNumber}0000-1");
                    for ($index = 0; $index < 6; $index++) {
                        $employee = $this->employee($crew, "operario{$workNumber}{$crewNumber}{$index}@constructoranexo.cl",
                            $firstNames[($workNumber + $crewNumber + $index) % count($firstNames)].' '.$lastNames[($workNumber * $crewNumber + $index) % count($lastNames)],
                            'Obreros', ['Jornal', 'Carpintero', 'Enfierrador', 'Albañil'][$index % 4], "33.{$workNumber}{$crewNumber}".str_pad((string) $index, 3, '0', STR_PAD_LEFT).'-'.($index + 2));
                        $employee->update(['supervisor_id' => $foreman->id]);
                    }
                }

                $responsible = $crew->employees()->where('role', 'Capataces')->value('name') ?? "Capataz Obra {$workNumber}-{$crewNumber}";
                if (! $crew->machineries()->where('category', 'Mayor')->exists()) {
                    Machinery::updateOrCreate(['code' => "MAY-O{$workNumber}C{$crewNumber}"], [
                        'cost_center_id' => $crew->id, 'name' => "Minicargador Obra {$workNumber}-{$crewNumber}", 'category' => 'Mayor',
                        'type' => 'Minicargador', 'brand' => 'Bobcat', 'model' => 'S650', 'status' => 'Operativa',
                        'responsible' => $responsible, 'next_maintenance_at' => now()->addDays(35 + $crewNumber),
                    ]);
                }
                if (! $crew->machineries()->where('category', 'Menor')->exists()) {
                    foreach (['Placa compactadora', 'Hormigonera portátil'] as $index => $name) {
                        Machinery::updateOrCreate(['code' => "MEN-O{$workNumber}C{$crewNumber}-".($index + 1)], [
                            'cost_center_id' => $crew->id, 'name' => $name." {$workNumber}-{$crewNumber}", 'category' => 'Menor',
                            'type' => $name, 'brand' => $index ? 'Lifan' : 'Wacker Neuson', 'model' => $index ? 'HCM-350' : 'BPS 2050',
                            'status' => 'Operativa', 'responsible' => $responsible, 'next_maintenance_at' => now()->addDays(45 + $index),
                        ]);
                    }
                }
                if (! $crew->vehicles()->exists()) {
                    Vehicle::updateOrCreate(['plate' => "OB{$workNumber}C{$crewNumber}-1"], [
                        'cost_center_id' => $crew->id, 'employee_id' => $crew->employees()->where('role', 'Capataces')->value('id'),
                        'name' => "Camioneta Cuadrilla {$workNumber}-{$crewNumber}", 'type' => 'Camioneta', 'brand' => 'Nissan', 'model' => 'Navara',
                        'year' => 2022, 'mileage' => 42000 + ($workNumber * 4000) + ($crewNumber * 900), 'status' => 'Operativo',
                        'responsible' => $responsible, 'next_maintenance_at' => now()->addDays(25 + $crewNumber),
                    ]);
                }
            }
        }
    }

    private function employee(CostCenter $center, string $email, string $name, string $role, string $specialty, string $rut): Employee
    {
        return Employee::updateOrCreate(['email' => $email], [
            'cost_center_id' => $center->id, 'name' => $name, 'role' => $role, 'specialty' => $specialty,
            'status' => 'Activo', 'rut' => $rut, 'phone' => '+56 9 6'.str_pad((string) (abs(crc32($email)) % 10000000), 7, '0', STR_PAD_LEFT),
            'started_at' => now()->subMonths(3 + ($center->id % 18)), 'contract_type' => 'Por obra o faena',
        ]);
    }
}
