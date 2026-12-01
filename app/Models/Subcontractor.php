<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subcontractor extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_name',
        'tax_number',
        'tax_office',
        'contact_name',
        'phone',
        'email',
        'address',
        'service_regions',
        'expertise_areas',
        'contract_start',
        'contract_end',
        'contract_file',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'service_regions' => 'array',
            'expertise_areas' => 'array',
            'contract_start'  => 'date',
            'contract_end'    => 'date',
        ];
    }

    public function technicians(): HasMany
    {
        return $this->hasMany(SubcontractorTechnician::class);
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class, 'assigned_subcontractor_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(SubcontractorPayment::class);
    }

    public function isContractExpired(): bool
    {
        return $this->contract_end && $this->contract_end->isPast();
    }

    public function getCompletedOrdersCountAttribute(): int
    {
        return $this->workOrders()->where('status', 'completed')->count();
    }

    public function getAvgClosureHoursAttribute(): float|null
    {
        return $this->workOrders()
            ->where('status', 'completed')
            ->whereNotNull('completed_at')
            ->whereNotNull('assigned_at')
            ->selectRaw('AVG('.WorkOrder::hoursBetweenSql('assigned_at', 'completed_at').') as avg_hours')
            ->value('avg_hours');
    }
}
