<?php

namespace Tests\Feature;

use App\Livewire\OrganizationDashboard;
use App\Livewire\PersonShow;
use App\Livewire\VehicleInventory;
use App\Models\CostCenter;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class VehicleInventoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_vehicle_can_be_created_and_moved_to_a_cost_center(): void
    {
        $center = CostCenter::create(['name' => 'Obra 1', 'code' => 'CC-O01', 'location' => 'Santiago', 'color' => 'teal']);
        $employee = $center->employees()->create(['name' => 'Ana Soto', 'role' => 'Jefatura', 'specialty' => 'Obra', 'status' => 'Activo']);

        Livewire::test(VehicleInventory::class)->call('create')
            ->set('plate', 'abcd-12')->set('name', 'Camioneta prueba')->set('type', 'Camioneta')
            ->set('mileage', 15000)->set('status', 'Operativo')->set('employee_id', $employee->id)
            ->call('save')->assertHasNoErrors();

        $vehicle = Vehicle::where('plate', 'ABCD-12')->firstOrFail();
        $this->assertSame($center->id, $vehicle->cost_center_id);
        $this->assertSame($employee->id, $vehicle->employee_id);

        Livewire::test(VehicleInventory::class)->call('edit', $vehicle->id)
            ->set('employee_id', null)->set('cost_center_id', null)->set('status', 'Disponible')->call('save')->assertHasNoErrors();

        $this->assertNull($vehicle->fresh()->cost_center_id);
        $this->assertNull($vehicle->fresh()->employee_id);
        $this->assertSame('Disponible', $vehicle->fresh()->status);
    }

    public function test_assigned_vehicle_follows_person_when_they_change_center(): void
    {
        $first = CostCenter::create(['name' => 'Obra 1', 'code' => 'CC-O01', 'location' => 'Santiago', 'color' => 'teal']);
        $second = CostCenter::create(['name' => 'Obra 2', 'code' => 'CC-O02', 'location' => 'Colina', 'color' => 'purple']);
        $employee = $first->employees()->create(['name' => 'Luis Soto', 'role' => 'Obreros', 'specialty' => 'Obra', 'status' => 'Activo']);
        $vehicle = $first->vehicles()->create(['employee_id' => $employee->id, 'plate' => 'IJKL-56', 'name' => 'Camioneta', 'type' => 'Camioneta', 'status' => 'Operativo']);

        Livewire::test(PersonShow::class, ['employee' => $employee])
            ->set('costCenterId', $second->id)->call('save')->assertHasNoErrors();

        $this->assertSame($second->id, $vehicle->fresh()->cost_center_id);
    }

    public function test_dashboard_includes_vehicle_count(): void
    {
        $center = CostCenter::create(['name' => 'Obra Norte', 'code' => 'CC-ON', 'location' => 'Colina', 'color' => 'blue']);
        $center->vehicles()->create(['plate' => 'EFGH-34', 'name' => 'Camión', 'type' => 'Camión', 'status' => 'Operativo']);

        Livewire::test(OrganizationDashboard::class)
            ->assertSee('Vehículos')
            ->call('openDetail', $center->id, 'vehicles')
            ->assertSee('Camión')
            ->assertSee('Vehículos en Obra Norte');
    }

    public function test_parent_unit_aggregates_items_from_lower_hierarchy(): void
    {
        $directory = CostCenter::create(['name' => 'Directorio', 'code' => 'ORG-DIR', 'location' => 'Santiago', 'color' => 'blue', 'unit_type' => 'Directorio']);
        $works = CostCenter::create(['parent_id' => $directory->id, 'name' => 'Obras', 'code' => 'ORG-OBRAS', 'location' => 'Operaciones', 'color' => 'teal', 'unit_type' => 'Área']);
        $crew = CostCenter::create(['parent_id' => $works->id, 'name' => 'Cuadrilla 1', 'code' => 'CC-C01', 'location' => 'Obra 1', 'color' => 'amber', 'unit_type' => 'Cuadrilla']);
        $crew->employees()->create(['name' => 'Pedro Díaz', 'role' => 'Obreros', 'specialty' => 'Obra', 'status' => 'Activo']);

        Livewire::test(OrganizationDashboard::class)
            ->assertSeeInOrder(['Directorio', 'Obras', 'Cuadrilla 1'])
            ->call('openDetail', $directory->id, 'people')
            ->assertSee('Pedro Díaz')
            ->assertSee('Obreros · Cuadrilla 1');
    }
}
