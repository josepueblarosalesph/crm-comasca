<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    /** Un número mayor representa un rango organizacional superior. */
    public const ROLE_RANKS = [
        'Gerencia' => 100,
        'Jefatura' => 90,
        'Supervisores' => 80,
        'Capataces' => 70,
        'Administrativos' => 60,
        'Contabilidad' => 60,
        'Personas' => 60,
        'Mecánicos' => 50,
        'Obreros' => 40,
        'Ayudantes' => 30,
    ];

    protected $fillable = ['cost_center_id', 'supervisor_id', 'name', 'role', 'specialty', 'status', 'rut', 'phone', 'email', 'started_at', 'contract_type'];

    protected function casts(): array
    {
        return ['started_at' => 'date'];
    }

    public function costCenter(): BelongsTo
    {
        return $this->belongsTo(CostCenter::class);
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(self::class, 'supervisor_id');
    }

    public function directReports(): HasMany
    {
        return $this->hasMany(self::class, 'supervisor_id')->orderBy('role')->orderBy('name');
    }

    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class)->orderBy('name');
    }

    public function descendants(): array
    {
        $ids = [];
        $pending = $this->directReports()->pluck('id')->all();
        while ($pending !== []) {
            $ids = array_merge($ids, $pending);
            $pending = self::whereIn('supervisor_id', $pending)->pluck('id')->all();
        }

        return array_values(array_unique($ids));
    }

    public function rankLevel(): int
    {
        return self::ROLE_RANKS[$this->role] ?? 0;
    }

    public function canSupervise(self $employee): bool
    {
        return $this->rankLevel() >= $employee->rankLevel();
    }
}
