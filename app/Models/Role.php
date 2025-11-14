<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    // ...existing code...

    // Add a scope to get only active roles
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // ...existing code...
}