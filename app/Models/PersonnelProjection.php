<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonnelProjection extends Model
{
    protected $fillable = ['cost_center_id', 'type', 'role', 'quantity', 'effective_date', 'reason'];

    protected function casts(): array
    {
        return ['effective_date' => 'date'];
    }

    public function costCenter(): BelongsTo
    {
        return $this->belongsTo(CostCenter::class);
    }
}
