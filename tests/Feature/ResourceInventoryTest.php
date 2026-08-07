<?php

namespace Tests\Feature;

use App\Livewire\OrganizationDashboard;
use App\Livewire\ResourceInventory;
use App\Models\CostCenter;
use App\Models\Employee;
use App\Models\Machinery;
use App\Models\ResourceMovement;
use App\Models\Vehicle;
use Database\Seeders\CompanySeeder;
use Database\Seeders\OrganizationHierarchySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Tests\TestCase;

class ResourceInventoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_resource_inventory_has_five_working_tabs(): void
    {
        $center = CostCenter::create(['name' => 'Obra 1', 'code' => 'CC-O01', 'location' => 'Santiago', 'color' => 'teal']);
        $person = Employee::create(['cost_center_id' => $center->id, 'name' => 'Ana Soto', 'role' => 'Jefatura', 'specialty' => 'Obra', 'status' => 'Activo']);
        Vehicle::create(['cost_center_id' => $center->id, 'employee_id' => $person->id, 'plate' => 'ABCD-12', 'name' => 'Camioneta uno', 'type' => 'Camioneta', 'status' => 'Operativo']);
        Machinery::create(['cost_center_id' => $center->id, 'code' => 'MAY-001', 'name' => 'Excavadora', 'category' => 'Mayor', 'type' => 'Excavadora', 'status' => 'Operativa', 'responsible' => 'Pedro Rojas']);
        Machinery::create(['cost_center_id' => $center->id, 'code' => 'MEN-001', 'name' => 'Taladro', 'category' => 'Menor', 'type' => 'Taladro', 'status' => 'Operativa', 'responsible' => 'Luis Soto']);
        ResourceMovement::create(['resource_type' => 'Vehículo', 'resource_code' => 'ABCD-12', 'resource_name' => 'Camioneta uno', 'previous_cost_center' => 'CC-O01', 'new_cost_center' => 'CC-O02', 'moved_at' => now()->subDay()]);

        Livewire::test(ResourceInventory::class)
            ->assertSee('Ana Soto')->assertSee('PER-0001')
            ->call('selectTab', 'vehiculos')->assertSee('ABCD-12')->assertSee('Camioneta uno')
            ->call('selectTab', 'mayor')->assertSee('MAY-001')->assertSee('Pedro Rojas')->assertDontSee('MEN-001')
            ->call('selectTab', 'menor')->assertSee('MEN-001')->assertSee('Luis Soto')->assertDontSee('MAY-001')
            ->call('selectTab', 'movimientos')->assertSee('ABCD-12')->assertSee('CC-O01')->assertSee('CC-O02');
    }

    public function test_sidebar_links_to_resource_inventory(): void
    {
        $this->get('/inventario-recursos')->assertOk()->assertSee('Inventario de Recursos')->assertSee('Maquinaria Mayor')->assertSee('Maquinaria Menor');
        $this->assertFalse(Route::has('projection.index'));
        $this->assertFalse(Route::has('people.available'));
    }

    public function test_crews_descend_directly_from_work_administration(): void
    {
        $this->seed([CompanySeeder::class, OrganizationHierarchySeeder::class]);

        $workAdmin = CostCenter::where('code', 'CC-O01-ADM')->firstOrFail();
        $crewOne = CostCenter::where('code', 'CC-O01-C01')->firstOrFail();
        $crewTwo = CostCenter::where('code', 'CC-O01-C02')->firstOrFail();

        $this->assertSame($workAdmin->id, $crewOne->parent_id);
        $this->assertSame($workAdmin->id, $crewTwo->parent_id);
        $this->assertDatabaseMissing('cost_centers', ['code' => 'CC-O01-CUA']);
    }

    public function test_work_aggregates_children_but_work_administration_uses_own_counts(): void
    {
        $work = CostCenter::create(['name' => 'Obra 1', 'code' => 'CC-O01', 'location' => 'Santiago', 'color' => 'teal', 'unit_type' => 'Obra']);
        $workAdmin = CostCenter::create(['parent_id' => $work->id, 'name' => 'Administración Obra', 'code' => 'CC-O01-ADM', 'location' => 'Obra 1', 'color' => 'blue', 'unit_type' => 'Administración de obra']);
        $crew = CostCenter::create(['parent_id' => $workAdmin->id, 'name' => 'Cuadrilla 1', 'code' => 'CC-O01-C01', 'location' => 'Obra 1', 'color' => 'amber', 'unit_type' => 'Cuadrilla']);
        $workAdmin->employees()->create(['name' => 'Ana Soto', 'role' => 'Administrativos', 'specialty' => 'Administración', 'status' => 'Activo']);
        $crew->employees()->create(['name' => 'Pedro Díaz', 'role' => 'Obreros', 'specialty' => 'Jornal', 'status' => 'Activo']);

        $dashboard = Livewire::test(OrganizationDashboard::class)->instance();

        $this->assertSame(2, $dashboard->unitMetrics($work)['people']);
        $this->assertSame(1, $dashboard->unitMetrics($workAdmin)['people']);
        $this->assertSame(1, $dashboard->unitMetrics($crew)['people']);
    }
}
