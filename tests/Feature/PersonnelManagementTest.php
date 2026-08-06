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
}
