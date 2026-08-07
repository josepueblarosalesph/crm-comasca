<?php

namespace Database\Seeders;

use App\Models\CostCenter;
use Illuminate\Database\Seeder;

class OrganizationHierarchySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $unit = fn (string $code, array $data) => CostCenter::updateOrCreate(['code' => $code], $data);

        $directory = $unit('ORG-DIR', ['name' => 'Directorio', 'location' => 'Casa matriz', 'color' => 'blue', 'unit_type' => 'Directorio', 'sort_order' => 1]);
        $administration = $unit('CC-ADM', ['parent_id' => $directory->id, 'name' => 'Administración', 'location' => 'Oficina central · Santiago', 'color' => 'blue', 'unit_type' => 'Administración', 'sort_order' => 1]);
        $works = $unit('ORG-OBRAS', ['parent_id' => $directory->id, 'name' => 'Obras', 'location' => 'Operaciones', 'color' => 'teal', 'unit_type' => 'Área', 'sort_order' => 2]);

        if ($maintenance = CostCenter::where('code', 'CC-MAN')->first()) {
            $maintenance->update(['parent_id' => $administration->id, 'unit_type' => 'Departamento', 'sort_order' => 1]);
        }

        for ($number = 1; $number <= 5; $number++) {
            $work = $unit('CC-O0'.$number, ['parent_id' => $works->id, 'name' => 'Obra '.$number,
                'location' => $number <= 2 ? (CostCenter::where('code', 'CC-O0'.$number)->value('location') ?? 'Proyecto activo') : 'Proyecto por asignar',
                'color' => $number % 2 ? 'teal' : 'purple', 'unit_type' => 'Obra', 'sort_order' => $number]);
            $workAdmin = $unit('CC-O0'.$number.'-ADM', ['parent_id' => $work->id, 'name' => 'Administración Obra', 'location' => 'Obra '.$number,
                'color' => 'blue', 'unit_type' => 'Administración de obra', 'sort_order' => 1]);
            $crewOne = $unit('CC-O0'.$number.'-C01', ['parent_id' => $workAdmin->id, 'name' => 'Cuadrilla 1', 'location' => 'Obra '.$number,
                'color' => 'teal', 'unit_type' => 'Cuadrilla', 'sort_order' => 1]);
            $crewTwo = $unit('CC-O0'.$number.'-C02', ['parent_id' => $workAdmin->id, 'name' => 'Cuadrilla 2', 'location' => 'Obra '.$number,
                'color' => 'purple', 'unit_type' => 'Cuadrilla', 'sort_order' => 2]);

            // Elimina la antigua caja intermedia sin perder recursos asignados directamente a ella.
            if ($legacyCrewGroup = CostCenter::where('code', 'CC-O0'.$number.'-CUA')->first()) {
                $legacyCrewGroup->employees()->update(['cost_center_id' => $workAdmin->id]);
                $legacyCrewGroup->machineries()->update(['cost_center_id' => $workAdmin->id]);
                $legacyCrewGroup->vehicles()->update(['cost_center_id' => $workAdmin->id]);
                $legacyCrewGroup->delete();
            }

            // Distribuye la dotación existente a sus unidades operativas solo la primera vez.
            foreach ($work->employees()->get() as $index => $employee) {
                $employee->update(['cost_center_id' => str_contains($employee->role, 'Administrativ') ? $workAdmin->id : ($index % 2 ? $crewTwo->id : $crewOne->id)]);
            }
            foreach ($work->machineries()->get() as $index => $machine) {
                $machine->update(['cost_center_id' => $index % 2 ? $crewTwo->id : $crewOne->id]);
            }
            foreach ($work->vehicles()->get() as $index => $vehicle) {
                $vehicle->update(['cost_center_id' => $vehicle->employee?->cost_center_id ?? ($index % 2 ? $crewTwo->id : $crewOne->id)]);
            }
        }
    }
}
