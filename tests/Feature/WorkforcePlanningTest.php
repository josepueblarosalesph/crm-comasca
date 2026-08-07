<?php

namespace Tests\Feature;

use App\Livewire\OrganizationDashboard;
use App\Livewire\StaffingAssistant;
use App\Livewire\WorkforceProjection;
use App\Models\CostCenter;
use App\Models\PersonnelProjection;
use App\Models\ResourceMovement;
use Database\Seeders\CompanySeeder;
use Database\Seeders\OrganizationHierarchySeeder;
use Database\Seeders\PersonnelProjectionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class WorkforcePlanningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([CompanySeeder::class, PersonnelProjectionSeeder::class]);
    }

    public function test_organization_chart_can_be_filtered_by_role(): void
    {
        $center = CostCenter::where('code', 'CC-O01')->firstOrFail();

        Livewire::test(OrganizationDashboard::class)
            ->set('roleFilter', 'Obreros')
            ->assertSet('roleFilter', 'Obreros')
            ->assertSee('24')
            ->call('openDetail', $center->id, 'people')
            ->assertSee('Obreros');
    }

    public function test_a_projection_can_be_created_and_deleted(): void
    {
        $center = CostCenter::where('code', 'CC-O01')->firstOrFail();
        $component = Livewire::test(WorkforceProjection::class)
            ->set('costCenterId', $center->id)->set('type', 'Alta')->set('role', 'Capataces')
            ->set('quantity', 2)->set('effectiveDate', today()->addDays(5)->toDateString())
            ->set('reason', 'Refuerzo de turno')->call('save')->assertHasNoErrors();

        $projection = PersonnelProjection::where('reason', 'Refuerzo de turno')->firstOrFail();
        $component->call('delete', $projection->id);
        $this->assertDatabaseMissing('personnel_projections', ['id' => $projection->id]);
    }

    public function test_resource_management_assistant_answers_demo_questions(): void
    {
        $this->seed(OrganizationHierarchySeeder::class);

        ResourceMovement::create(['resource_type' => 'Vehículo', 'resource_code' => 'TEST-01', 'resource_name' => 'Camioneta prueba', 'previous_cost_center' => 'CC-O01', 'new_cost_center' => 'CC-O02', 'moved_at' => today()->subDay()->setTime(9, 0)]);

        Livewire::test(StaffingAssistant::class)
            ->assertSee('Asistente de gestión de recursos')
            ->call('ask', 'Dónde tengo recursos disponibles')
            ->assertSee('Recursos sin centro de coste')
            ->call('ask', 'Cuántos jornaleros tengo por cada cuadrilla y por cada obra')
            ->assertSee('Distribución actual de jornaleros')
            ->assertSee('Obra 1')
            ->assertSee('Se distribuyen en las siguientes cuadrillas')
            ->assertSee('Cuadrilla 1')
            ->call('ask', 'Resume los movimientos del día anterior')
            ->assertSee('Ayer se registraron 1 movimientos')
            ->assertSee('1 de Vehículo');
    }
}
