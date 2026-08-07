<?php

namespace Database\Seeders;

use App\Models\CostCenter;
use App\Models\Employee;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $centers = CostCenter::pluck('id', 'code');
        $vehicles = [
            ['CC-ADM', 'KPLR-21', 'Camioneta gerencia', 'Camioneta', 'Toyota', 'Hilux', 2023, 38600, 'Operativo', 'Carlos Medina', 40],
            ['CC-MAN', 'LBCD-44', 'Furgón taller móvil', 'Furgón', 'Mercedes-Benz', 'Sprinter', 2021, 82750, 'Operativo', 'Patricio Rojas', 18],
            ['CC-MAN', 'JHFD-90', 'Camión lubricador', 'Camión', 'Chevrolet', 'NPR', 2019, 118200, 'Mantención', 'Miguel Soto', 6],
            ['CC-O01', 'PRTX-32', 'Camioneta Obra 1', 'Camioneta', 'Ford', 'Ranger', 2022, 61450, 'Operativo', 'Jefe de obra', 32],
            ['CC-O01', 'LGHP-18', 'Minibús personal Obra 1', 'Bus', 'Hyundai', 'H1', 2020, 145300, 'Operativo', 'Transportes internos', 22],
            ['CC-O02', 'SPKD-75', 'Camioneta Obra 2', 'Camioneta', 'Mitsubishi', 'L200', 2024, 22100, 'Operativo', 'Jefe de obra', 58],
            ['CC-O02', 'HTVR-63', 'Camión de apoyo Obra 2', 'Camión', 'Hyundai', 'Mighty', 2020, 96700, 'Operativo', 'Bodega Obra 2', 27],
            [null, 'RXPL-11', 'Camioneta disponible', 'Camioneta', 'Nissan', 'Navara', 2021, 73400, 'Disponible', null, 50],
        ];

        foreach ($vehicles as $index => [$centerCode, $plate, $name, $type, $brand, $model, $year, $mileage, $status, $responsible, $maintenanceDays]) {
            $centerId = $centerCode ? ($centers[$centerCode] ?? null) : null;
            $employeeIds = $centerId ? Employee::where('cost_center_id', $centerId)->orderBy('id')->pluck('id') : collect();
            Vehicle::updateOrCreate(['plate' => $plate], [
                'cost_center_id' => $centerId,
                'employee_id' => $employeeIds->isNotEmpty() ? $employeeIds[$index % $employeeIds->count()] : null,
                'name' => $name, 'type' => $type, 'brand' => $brand, 'model' => $model,
                'year' => $year, 'mileage' => $mileage, 'status' => $status, 'responsible' => $responsible,
                'next_maintenance_at' => now()->addDays($maintenanceDays)->toDateString(),
            ]);
        }
    }
}
