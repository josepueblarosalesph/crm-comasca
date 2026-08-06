<?php

namespace Database\Seeders;

use App\Models\CostCenter;
use App\Models\PersonnelProjection;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PersonnelProjectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            ['center' => 'CC-O01', 'type' => 'Baja', 'role' => 'Obreros', 'quantity' => 5, 'days' => 12, 'reason' => 'Término de obra gruesa'],
            ['center' => 'CC-O01', 'type' => 'Alta', 'role' => 'Obreros', 'quantity' => 3, 'days' => 25, 'reason' => 'Inicio de terminaciones'],
            ['center' => 'CC-O02', 'type' => 'Alta', 'role' => 'Capataces', 'quantity' => 1, 'days' => 8, 'reason' => 'Nueva cuadrilla de terminaciones'],
            ['center' => 'CC-O02', 'type' => 'Alta', 'role' => 'Obreros', 'quantity' => 6, 'days' => 18, 'reason' => 'Refuerzo programado'],
            ['center' => 'CC-O02', 'type' => 'Baja', 'role' => 'Obreros', 'quantity' => 4, 'days' => 42, 'reason' => 'Cierre de faena exterior'],
        ];

        foreach ($items as $item) {
            $center = CostCenter::where('code', $item['center'])->firstOrFail();
            PersonnelProjection::updateOrCreate(
                ['cost_center_id' => $center->id, 'type' => $item['type'], 'role' => $item['role'], 'effective_date' => now()->addDays($item['days'])->toDateString()],
                ['quantity' => $item['quantity'], 'reason' => $item['reason']],
            );
        }
    }
}
