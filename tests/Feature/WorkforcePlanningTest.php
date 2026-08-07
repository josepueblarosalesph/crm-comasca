<?php

namespace Tests\Feature;

use App\Livewire\OrganizationDashboard;
use App\Livewire\StaffingAssistant;
use App\Livewire\WorkforceProjection;
use App\Models\CostCenter;
use App\Models\PersonnelProjection;
use Database\Seeders\CompanySeeder;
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

    public function test_assistant_recommends_staffing_alternatives(): void
    {
        Livewire::test(StaffingAssistant::class)
            ->call('ask', 'Me faltan 2 obreros en Obra 1')
            ->assertSee('Para cubrir 2 Obreros en Obra 1')
            ->assertSee('Asignar disponibles');
    }
}
