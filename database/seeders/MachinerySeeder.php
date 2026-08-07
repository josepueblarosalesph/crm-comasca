<?php

namespace Database\Seeders;

use App\Models\CostCenter;
use App\Models\Machinery;
use Illuminate\Database\Seeder;

class MachinerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $centers = CostCenter::pluck('id', 'code');
        $machines = [
            ['CC-O01', 'MAY-001', 'Excavadora 320', 'Mayor', 'Excavadora', 'Caterpillar', '320 GC', 'Operativa', 45],
            ['CC-O01', 'MAY-002', 'Grúa torre norte', 'Mayor', 'Grúa torre', 'Liebherr', '125 EC-B', 'Operativa', 28],
            ['CC-O01', 'MEN-001', 'Placa compactadora 1', 'Menor', 'Compactadora', 'Wacker Neuson', 'BPS 2050', 'Operativa', 35],
            ['CC-O01', 'MEN-002', 'Taladro demoledor 1', 'Menor', 'Taladro demoledor', 'Bosch', 'GSH 11', 'Operativa', 60],
            ['CC-O02', 'MAY-003', 'Retroexcavadora 416', 'Mayor', 'Retroexcavadora', 'Caterpillar', '416', 'Operativa', 52],
            ['CC-O02', 'MAY-004', 'Camión pluma', 'Mayor', 'Camión pluma', 'Hyundai', 'HD 120', 'Mantención', 5],
            ['CC-O02', 'MEN-003', 'Generador portátil', 'Menor', 'Generador', 'Honda', 'EU70is', 'Operativa', 75],
            ['CC-O02', 'MEN-004', 'Esmeril angular 1', 'Menor', 'Esmeril', 'Makita', 'GA9020', 'Operativa', 90],
            ['CC-MAN', 'MAY-005', 'Motoniveladora 140', 'Mayor', 'Motoniveladora', 'Caterpillar', '140K', 'Mantención', 12],
            ['CC-MAN', 'MEN-005', 'Compresor de taller', 'Menor', 'Compresor', 'Atlas Copco', 'GA 11', 'Operativa', 40],
            ['CC-ADM', 'MEN-006', 'Generador de respaldo', 'Menor', 'Generador', 'Kipor', 'KDE12STA', 'Operativa', 120],
            [null, 'MAY-006', 'Minicargador disponible', 'Mayor', 'Minicargador', 'Bobcat', 'S650', 'Disponible', 65],
            [null, 'MEN-007', 'Hormigonera portátil', 'Menor', 'Hormigonera', 'Lifan', 'HCM-350', 'Disponible', 80],
            [null, 'MEN-008', 'Vibrador de hormigón', 'Menor', 'Vibrador', 'Honda', 'GX160', 'Disponible', 48],
        ];

        $responsibles = ['Patricio Rojas', 'Miguel Soto', 'Carlos Medina', 'Jorge Silva', 'Daniel Muñoz'];
        foreach ($machines as $index => [$centerCode, $code, $name, $category, $type, $brand, $model, $status, $maintenanceDays]) {
            Machinery::updateOrCreate(['code' => $code], [
                'cost_center_id' => $centerCode ? ($centers[$centerCode] ?? null) : null,
                'name' => $name, 'category' => $category, 'type' => $type,
                'brand' => $brand, 'model' => $model, 'status' => $status,
                'responsible' => $centerCode ? $responsibles[$index % count($responsibles)] : null,
                'next_maintenance_at' => now()->addDays($maintenanceDays)->toDateString(),
            ]);
        }
    }
}
