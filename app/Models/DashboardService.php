<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DashboardService extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'icon_key',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
