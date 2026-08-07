<?php

use App\Livewire\CostCentersManager;
use App\Livewire\MachineryInventory;
use App\Livewire\OrganizationDashboard;
use App\Livewire\PeopleIndex;
use App\Livewire\PersonShow;
use App\Livewire\ResourceInventory;
use App\Livewire\ResourceMovements;
use App\Livewire\StaffingAssistant;
use App\Livewire\VehicleInventory;
use Illuminate\Support\Facades\Route;

Route::get('/', OrganizationDashboard::class)->name('dashboard');
Route::get('/personas', PeopleIndex::class)->name('people.index');
Route::get('/personas/{employee}', PersonShow::class)->name('people.show');
Route::get('/inventario-recursos', ResourceInventory::class)->name('resources.index');
Route::get('/movimientos', ResourceMovements::class)->name('movements.index');
Route::get('/centros-de-coste', CostCentersManager::class)->name('cost-centers.index');
Route::get('/asistente', StaffingAssistant::class)->name('assistant.index');
Route::get('/maquinaria', MachineryInventory::class)->name('machinery.index');
Route::get('/vehiculos', VehicleInventory::class)->name('vehicles.index');
