<?php

namespace Database\Seeders;

use App\Models\ResourceMovement;
use Illuminate\Database\Seeder;

class ResourceMovementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $resources = [
            ['Persona', 'PER-0018', 'Rodrigo Pérez'], ['Persona', 'PER-0024', 'Camila Rojas'],
            ['Persona', 'PER-0031', 'Felipe Silva'], ['Persona', 'PER-0047', 'Daniela Soto'],
            ['Vehículo', 'PRTX-32', 'Camioneta Obra 1'], ['Vehículo', 'HTVR-63', 'Camión de apoyo Obra 2'],
            ['Vehículo', 'RXPL-11', 'Camioneta disponible'], ['Maquinaria mayor', 'MAY-002', 'Grúa torre norte'],
            ['Maquinaria mayor', 'MAY-005', 'Motoniveladora 140'], ['Maquinaria menor', 'MEN-003', 'Generador portátil'],
            ['Maquinaria menor', 'MEN-007', 'Hormigonera portátil'],
        ];
        $routes = [
            ['CC-O01-C01', 'CC-O01-C02'], ['CC-O02-C01', 'CC-O02-C02'], ['Sin CC', 'CC-O01-C01'],
            ['CC-MAN', 'CC-O02-C01'], ['CC-O01-ADM', 'CC-O01-C01'], ['CC-O02-C02', 'CC-MAN'],
        ];

        for ($index = 0; $index < 24; $index++) {
            [$type, $code, $name] = $resources[$index % count($resources)];
            [$previous, $new] = $routes[$index % count($routes)];
            $movedAt = today()->subDays(($index % 29) + 1)->setTime(8 + ($index % 9), ($index * 7) % 60);
            ResourceMovement::updateOrCreate(['resource_code' => $code, 'moved_at' => $movedAt], [
                'resource_type' => $type, 'resource_name' => $name,
                'previous_cost_center' => $previous, 'new_cost_center' => $new,
            ]);
        }
    }
}
