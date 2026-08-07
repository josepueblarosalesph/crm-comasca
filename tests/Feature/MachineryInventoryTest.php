<?php

namespace Tests\Feature;

use App\Livewire\MachineryInventory;
use App\Livewire\OrganizationDashboard;
use App\Models\CostCenter;
use App\Models\Machinery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MachineryInventoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_inventory_page_can_create_and_reassign_machinery(): void
    {
        $center = CostCenter::create(['name' => 'Obra 1', 'code' => 'CC-O01', 'location' => 'Santiago', 'color' => 'teal']);

        Livewire::test(MachineryInventory::class)
            ->call('create')
            ->set('code', 'MAY-100')
            ->set('name', 'Excavadora de prueba')
            ->set('category', 'Mayor')
            ->set('type', 'Excavadora')
            ->set('status', 'Operativa')
            ->set('cost_center_id', $center->id)
            ->call('save')
            ->assertHasNoErrors();

        $machine = Machinery::where('code', 'MAY-100')->firstOrFail();
        $this->assertSame($center->id, $machine->cost_center_id);

        Livewire::test(MachineryInventory::class)
            ->call('edit', $machine->id)
            ->set('cost_center_id', null)
            ->set('status', 'Disponible')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertNull($machine->fresh()->cost_center_id);
        $this->assertSame('Disponible', $machine->fresh()->status);
    }

    public function test_dashboard_shows_people_and_machine_counts_by_center(): void
    {
        $center = CostCenter::create(['name' => 'Obra Norte', 'code' => 'CC-ON', 'location' => 'Colina', 'color' => 'blue']);
        $center->employees()->create(['name' => 'Ana Soto', 'role' => 'Jefatura', 'specialty' => 'Obra', 'status' => 'Activo']);
        $center->machineries()->create(['code' => 'MEN-100', 'name' => 'Taladro', 'category' => 'Menor', 'type' => 'Taladro', 'status' => 'Operativa']);

        Livewire::test(OrganizationDashboard::class)
            ->assertSee('1')
            ->assertSee('Personas')
            ->assertSee('Maq. menor')
            ->call('openDetail', $center->id, 'minor')
            ->assertSee('Taladro')
            ->assertSee('Maquinaria menor en Obra Norte');
    }

    public function test_inventory_filters_by_category(): void
    {
        Machinery::create(['code' => 'MAY-101', 'name' => 'Grúa', 'category' => 'Mayor', 'type' => 'Grúa', 'status' => 'Operativa']);
        Machinery::create(['code' => 'MEN-101', 'name' => 'Esmeril', 'category' => 'Menor', 'type' => 'Esmeril', 'status' => 'Operativa']);

        Livewire::test(MachineryInventory::class)
            ->set('categoryFilter', 'Mayor')
            ->assertSee('Grúa')
            ->assertDontSee('Esmeril');
    }
}
