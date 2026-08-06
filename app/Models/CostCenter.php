<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CostCenter extends Model
{
    protected $fillable = ['name', 'code', 'location', 'color'];

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    public function projections(): HasMany
    {
        return $this->hasMany(PersonnelProjection::class);
    }
}
