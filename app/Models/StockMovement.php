<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    protected $fillable = [
        'warehouse_id',
        'material_id',
        'user_id',
        'type',
        'quantity',
        'quantity_before',
        'quantity_after',
        'work_order_id',
        'transfer_id',
        'reference_no',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity'        => 'decimal:2',
            'quantity_before' => 'decimal:2',
            'quantity_after'  => 'decimal:2',
        ];
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function isIncoming(): bool
    {
        return str_starts_with($this->type, 'in_');
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'in_purchase'    => 'Satın Alma',
            'in_return'      => 'İade Girişi',
            'in_transfer'    => 'Transfer Girişi',
            'out_work_order' => 'İş Emri Kullanımı',
            'out_scrap'      => 'Hurda',
            'out_transfer'   => 'Transfer Çıkışı',
            default          => $this->type,
        ];
    }
}
