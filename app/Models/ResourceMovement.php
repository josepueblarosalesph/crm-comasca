<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResourceMovement extends Model
{
    protected $fillable = ['resource_type', 'resource_code', 'resource_name', 'previous_cost_center', 'new_cost_center', 'moved_at'];

    protected function casts(): array
    {
        return ['moved_at' => 'datetime'];
    }
}
