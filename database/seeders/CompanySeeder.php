<?php

namespace Database\Seeders;

use App\Models\CostCenter;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $centers = [
            ['name' => 'Administración', 'code' => 'CC-ADM', 'location' => 'Oficina central · Santiago', 'color' => 'blue', 'roles' => ['Gerencia' => 2, 'Administrativos' => 7, 'Contabilidad' => 3, 'Personas' => 2]],
            ['name' => 'Mantención de maquinaria', 'code' => 'CC-MAN', 'location' => 'Taller central · Quilicura', 'color' => 'amber', 'roles' => ['Jefatura' => 1, 'Supervisores' => 2, 'Mecánicos' => 8, 'Ayudantes' => 3]],
            ['name' => 'Obra 1', 'code' => 'CC-O01', 'location' => 'Edificio Parque Norte · Huechuraba', 'color' => 'teal', 'roles' => ['Jefatura' => 2, 'Capataces' => 4, 'Obreros' => 24, 'Administrativos' => 3]],
            ['name' => 'Obra 2', 'code' => 'CC-O02', 'location' => 'Condominio Los Robles · Colina', 'color' => 'purple', 'roles' => ['Jefatura' => 2, 'Capataces' => 3, 'Obreros' => 18, 'Administrativos' => 2]],
        ];
        $firstNames = ['Camila', 'Matías', 'Valentina', 'Diego', 'Francisca', 'Sebastián', 'Daniela', 'Felipe', 'Constanza', 'Nicolás', 'Carolina', 'Tomás', 'Javiera', 'Rodrigo', 'Fernanda', 'Cristóbal', 'Paula', 'Andrés', 'Macarena', 'Ignacio'];
        $lastNames = ['González', 'Muñoz', 'Rojas', 'Díaz', 'Pérez', 'Soto', 'Contreras', 'Silva', 'Martínez', 'Sepúlveda', 'Morales', 'Rodríguez', 'López', 'Fuentes', 'Hernández'];
        $counter = 0;

        foreach ($centers as $centerData) {
            $roles = $centerData['roles'];
            unset($centerData['roles']);
            $center = CostCenter::create($centerData);
            foreach ($roles as $role => $count) {
                for ($i = 0; $i < $count; $i++) {
                    $center->employees()->create([
                        'name' => $firstNames[$counter % count($firstNames)].' '.$lastNames[($counter * 3) % count($lastNames)],
                        'role' => $role,
                        'specialty' => match ($role) {
                            'Obreros' => ['Enfierrador', 'Carpintero', 'Albañil', 'Jornal'][$i % 4],
                            'Mecánicos' => ['Maquinaria pesada', 'Hidráulica', 'Electricidad'][$i % 3],
                            default => $role,
                        },
                        'status' => $counter % 23 === 0 ? 'Licencia' : ($counter % 17 === 0 ? 'Ausente' : 'Activo'),
                        'rut' => (15 + ($counter % 10)).'.'.str_pad((string) (100000 + $counter * 713), 6, '0', STR_PAD_LEFT).'-'.($counter % 10),
                        'phone' => '+56 9 '.str_pad((string) (40000000 + $counter * 1789), 8, '0', STR_PAD_LEFT),
                        'email' => 'persona'.($counter + 1).'@constructoranexo.cl',
                        'started_at' => now()->subMonths(3 + ($counter % 42))->startOfMonth(),
                        'contract_type' => $counter % 5 === 0 ? 'Por obra o faena' : 'Plazo indefinido',
                    ]);
                    $counter++;
                }
            }

            // Cada grupo depende del nivel anterior, permitiendo un organigrama profundo.
            $levels = $center->employees()->orderBy('id')->get()->groupBy('role')->values();
            $previousLevel = collect();
            foreach ($levels as $levelIndex => $level) {
                foreach ($level->values() as $index => $employee) {
                    $supervisor = $levelIndex === 0
                        ? ($index === 0 ? null : $level->first())
                        : $previousLevel[$index % $previousLevel->count()];
                    $employee->update(['supervisor_id' => $supervisor?->id]);
                }
                $previousLevel = $level;
            }
        }

        // Personal contratado y disponible para una nueva asignación.
        foreach (['Alejandra Bravo', 'Héctor Carrasco', 'Luis Araya', 'María Paz Vidal', 'Pedro Salinas'] as $index => $name) {
            \App\Models\Employee::create([
                'name' => $name, 'role' => $index < 2 ? 'Capataces' : 'Obreros',
                'specialty' => ['Terminaciones', 'Obra gruesa', 'Carpintero', 'Prevencionista', 'Electricista'][$index],
                'status' => 'Activo', 'rut' => '26.'.str_pad((string) (200000 + $index * 831), 6, '0', STR_PAD_LEFT).'-'.$index,
                'phone' => '+56 9 5555 00'.str_pad((string) $index, 2, '0', STR_PAD_LEFT),
                'email' => 'disponible'.($index + 1).'@constructoranexo.cl', 'started_at' => now()->subMonths($index + 2),
                'contract_type' => 'Plazo indefinido',
            ]);
        }
    }
}
