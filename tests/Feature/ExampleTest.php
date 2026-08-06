<?php

namespace Tests\Feature;

use App\Livewire\OrganizationDashboard;
use App\Models\CostCenter;
use Database\Seeders\CompanySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $this->seed(CompanySeeder::class);
        $response = $this->get('/');

        $response->assertOk()->assertSee('Constructora Nexo')->assertSee('Obra 1');
    }

    public function test_a_manager_can_expand_a_center_and_see_people(): void
    {
        $this->seed(CompanySeeder::class);
        $center = CostCenter::where('code', 'CC-O01')->firstOrFail();
        $root = $center->employees()->whereNull('supervisor_id')->firstOrFail();
        $directReport = $root->directReports()->firstOrFail();

        Livewire::test(OrganizationDashboard::class)
            ->call('toggleCenter', $center->id)
            ->assertSet("expandedCenters.{$center->id}", true)
            ->call('toggleNames')
            ->assertSee($root->name)
            ->call('togglePerson', $root->id)
            ->assertSee($directReport->name);
    }
}
