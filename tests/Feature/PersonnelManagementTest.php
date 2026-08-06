<?php

namespace Tests\Feature;

use App\Livewire\CostCentersManager;
use App\Livewire\PersonShow;
use App\Models\CostCenter;
use App\Models\Employee;
use Database\Seeders\CompanySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PersonnelManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CompanySeeder::class);
    }

    public function test_people_and_available_pages_are_accessible(): void
    {
        $this->get(route('people.index'))->assertOk()->assertSee('Todo el personal');
        $this->get(route('people.available'))->assertOk()->assertSee('Personal disponible')->assertSee('Alejandra Bravo');
    }

    public function test_a_person_status_and_assignment_can_be_changed(): void
    {
        $employee = Employee::whereNotNull('cost_center_id')->firstOrFail();

        Livewire::test(PersonShow::class, ['employee' => $employee])
            ->set('status', 'Licencia')->set('costCenterId', null)->call('save')
            ->assertHasNoErrors()->assertSee('Los cambios se guardaron');

        $this->assertDatabaseHas('employees', ['id' => $employee->id, 'status' => 'Licencia', 'cost_center_id' => null]);
    }

    public function test_cost_centers_can_be_created_edited_and_deleted(): void
    {
        Livewire::test(CostCentersManager::class)->call('create')
            ->set('name', 'Obra 3')->set('code', 'CC-O03')->set('location', 'Las Condes')->set('color', 'teal')->call('save')
            ->assertHasNoErrors();

        $center = CostCenter::where('code', 'CC-O03')->firstOrFail();
        Livewire::test(CostCentersManager::class)->call('edit', $center->id)->set('name', 'Obra Cordillera')->call('save')->assertHasNoErrors();
        $this->assertDatabaseHas('cost_centers', ['id' => $center->id, 'name' => 'Obra Cordillera']);

        Livewire::test(CostCentersManager::class)->call('delete', $center->id);
        $this->assertDatabaseMissing('cost_centers', ['id' => $center->id]);
    }

    public function test_the_organization_chart_supports_multiple_levels(): void
    {
        $center = CostCenter::where('code', 'CC-O01')->firstOrFail();
        $root = Employee::where('cost_center_id', $center->id)->whereNull('supervisor_id')->firstOrFail();
        $secondLevel = $root->directReports()->firstOrFail();
        $thirdLevel = $secondLevel->directReports()->firstOrFail();

        $this->assertSame($root->id, $secondLevel->supervisor_id);
        $this->assertSame($secondLevel->id, $thirdLevel->supervisor_id);

        Livewire::test(\App\Livewire\OrganizationDashboard::class)
            ->call('toggleCenter', $center->id)
            ->call('toggleNames')
            ->call('togglePerson', $root->id)
            ->assertSee($secondLevel->name)
            ->call('togglePerson', $secondLevel->id)
            ->assertSee($thirdLevel->name);
    }

    public function test_a_person_cannot_report_to_their_own_descendant(): void
    {
        $root = Employee::whereNull('supervisor_id')->whereNotNull('cost_center_id')->firstOrFail();
        $descendant = Employee::findOrFail($root->descendants()[0]);

        Livewire::test(PersonShow::class, ['employee' => $root])
            ->set('supervisorId', $descendant->id)->call('save')
            ->assertHasErrors('supervisorId');
    }

    public function test_supervisor_choices_exclude_lower_ranks(): void
    {
        $center = CostCenter::where('code', 'CC-O01')->firstOrFail();
        $capataz = Employee::where('cost_center_id', $center->id)->where('role', 'Capataces')->firstOrFail();
        $jefatura = Employee::where('cost_center_id', $center->id)->where('role', 'Jefatura')->firstOrFail();
        $obrero = Employee::where('cost_center_id', $center->id)->where('role', 'Obreros')->firstOrFail();

        Livewire::test(PersonShow::class, ['employee' => $capataz])
            ->assertSee($jefatura->name)
            ->assertDontSee($obrero->name)
            ->set('supervisorId', $obrero->id)
            ->call('save')
            ->assertHasErrors('supervisorId');
    }

    public function test_dashboard_search_finds_people_and_links_to_their_profile(): void
    {
        $person = Employee::where('name', 'Alejandra Bravo')->firstOrFail();

        Livewire::test(\App\Livewire\OrganizationDashboard::class)
            ->set('search', 'Alejandra')
            ->assertSee('Alejandra Bravo')
            ->assertSee(route('people.show', $person), false)
            ->call('clearSearch')
            ->assertSet('search', '');
    }

    public function test_organization_chart_defaults_to_numbers_and_can_show_names(): void
    {
        $center = CostCenter::where('code', 'CC-O01')->firstOrFail();
        $root = $center->employees()->whereNull('supervisor_id')->firstOrFail();

        Livewire::test(\App\Livewire\OrganizationDashboard::class)
            ->call('toggleCenter', $center->id)
            ->assertSet('showNames', false)
            ->assertSee('Total del centro')
            ->assertDontSee($root->name)
            ->call('toggleNames')
            ->assertSet('showNames', true)
            ->assertSee($root->name);
    }
}
