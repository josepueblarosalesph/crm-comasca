<?php

use App\Livewire\AvailablePeople;
use App\Livewire\CostCentersManager;
use App\Livewire\MachineryInventory;
use App\Livewire\OrganizationDashboard;
use App\Livewire\PeopleIndex;
use App\Livewire\PersonShow;
use App\Livewire\StaffingAssistant;
use App\Livewire\VehicleInventory;
use App\Livewire\WorkforceProjection;
use Illuminate\Support\Facades\Route;

Route::get('/', OrganizationDashboard::class)->name('dashboard');
Route::get('/personas', PeopleIndex::class)->name('people.index');
Route::get('/personas/{employee}', PersonShow::class)->name('people.show');
Route::get('/centros-de-coste', CostCentersManager::class)->name('cost-centers.index');
Route::get('/disponibles', AvailablePeople::class)->name('people.available');
Route::get('/proyeccion', WorkforceProjection::class)->name('projection.index');
Route::get('/asistente', StaffingAssistant::class)->name('assistant.index');
Route::get('/maquinaria', MachineryInventory::class)->name('machinery.index');
Route::get('/vehiculos', VehicleInventory::class)->name('vehicles.index');
