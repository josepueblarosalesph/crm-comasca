<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Machinery extends Model
{
    protected $fillable = [
        'cost_center_id', 'code', 'name', 'category', 'type', 'brand', 'model',
        'status', 'responsible', 'next_maintenance_at', 'notes',
    ];

    protected function casts(): array
    {
        return ['next_maintenance_at' => 'date'];
    }

    public function costCenter(): BelongsTo
    {
        return $this->belongsTo(CostCenter::class);
    }
}
