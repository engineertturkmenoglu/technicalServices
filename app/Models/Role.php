<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = ['name', 'display_name', 'description'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    // Sabit rol isimleri
    const ADMIN = 'admin';
    const OPS_MANAGER = 'ops_manager';
    const WAREHOUSE = 'warehouse';
    const TECHNICIAN = 'technician';
    const SUBCONTRACTOR = 'subcontractor';
}
