<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubcontractorTechnician extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'subcontractor_id',
        'user_id',
        'name',
        'phone',
        'email',
        'skills',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'skills'    => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function subcontractor(): BelongsTo
    {
        return $this->belongsTo(Subcontractor::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class, 'assigned_technician_id');
    }
}
