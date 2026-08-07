<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vehicle extends Model
{
    protected $fillable = [
        'cost_center_id', 'employee_id', 'plate', 'name', 'type', 'brand', 'model', 'year',
        'mileage', 'status', 'responsible', 'next_maintenance_at', 'notes',
    ];

    protected function casts(): array
    {
        return ['next_maintenance_at' => 'date', 'year' => 'integer', 'mileage' => 'integer'];
    }

    public function costCenter(): BelongsTo
    {
        return $this->belongsTo(CostCenter::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
