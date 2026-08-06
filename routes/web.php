<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\OrganizationDashboard;
use App\Livewire\PeopleIndex;
use App\Livewire\PersonShow;
use App\Livewire\CostCentersManager;
use App\Livewire\AvailablePeople;
use App\Livewire\WorkforceProjection;
use App\Livewire\StaffingAssistant;

Route::get('/', OrganizationDashboard::class)->name('dashboard');
Route::get('/personas', PeopleIndex::class)->name('people.index');
Route::get('/personas/{employee}', PersonShow::class)->name('people.show');
Route::get('/centros-de-coste', CostCentersManager::class)->name('cost-centers.index');
Route::get('/disponibles', AvailablePeople::class)->name('people.available');
Route::get('/proyeccion', WorkforceProjection::class)->name('projection.index');
Route::get('/asistente', StaffingAssistant::class)->name('assistant.index');
