<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    protected $fillable = ['cost_center_id', 'name', 'role', 'specialty', 'status', 'rut', 'phone', 'email', 'started_at', 'contract_type'];

    protected function casts(): array
    {
        return ['started_at' => 'date'];
    }

    public function costCenter(): BelongsTo
    {
        return $this->belongsTo(CostCenter::class);
    }
}
