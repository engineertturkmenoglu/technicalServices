<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkOrder extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_no',
        'location_id',
        'created_by',
        'assigned_subcontractor_id',
        'assigned_technician_id',
        'title',
        'description',
        'category',
        'priority',
        'status',
        'sla_hours',
        'sla_due_at',
        'sla_breached',
        'assigned_at',
        'started_at',
        'completed_at',
        'closure_notes',
        'customer_signature',
        'customer_approved_by',
        'customer_approved_at',
        'cancel_reason',
    ];

    protected function casts(): array
    {
        return [
            'sla_due_at'          => 'datetime',
            'assigned_at'         => 'datetime',
            'started_at'          => 'datetime',
            'completed_at'        => 'datetime',
            'customer_approved_at'=> 'datetime',
            'sla_breached'        => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (WorkOrder $order) {
            if (empty($order->order_no)) {
                $order->order_no = self::generateOrderNo();
            }
        });
    }

    private static function generateOrderNo(): string
    {
        $year    = now()->format('Y');
        $lastNo  = self::whereYear('created_at', $year)->max('order_no');
        $seq     = $lastNo ? (int) substr($lastNo, -5) + 1 : 1;
        return 'IS-' . $year . '-' . str_pad($seq, 5, '0', STR_PAD_LEFT);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function subcontractor(): BelongsTo
    {
        return $this->belongsTo(Subcontractor::class, 'assigned_subcontractor_id');
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(SubcontractorTechnician::class, 'assigned_technician_id');
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(WorkOrderStatusLog::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(WorkOrderAttachment::class);
    }

    public function materials(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * İki zaman sütunu arasındaki farkı saat olarak veren SQL ifadesi.
     * MySQL'de TIMESTAMPDIFF, SQLite'ta julianday, PostgreSQL'de EXTRACT(EPOCH) kullanılır.
     */
    public static function hoursBetweenSql(string $from, string $to): string
    {
        return match (static::query()->getConnection()->getDriverName()) {
            'sqlite' => "((julianday($to) - julianday($from)) * 24)",
            'pgsql' => "(EXTRACT(EPOCH FROM ($to - $from)) / 3600)",
            default => "TIMESTAMPDIFF(HOUR, $from, $to)",
        };
    }

    public function isSlaBreached(): bool
    {
        return $this->sla_due_at && now()->isAfter($this->sla_due_at) && $this->status !== 'completed';
    }

    public function getPriorityLabelAttribute(): string
    {
        return match ($this->priority) {
            'urgent'  => 'Acil',
            'normal'  => 'Normal',
            'planned' => 'Planlı Bakım',
            default   => $this->priority,
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending'   => 'Bekliyor',
            'assigned'  => 'Atandı',
            'en_route'  => 'Yolda',
            'started'   => 'Başlandı',
            'completed' => 'Tamamlandı',
            'cancelled' => 'İptal',
            default     => $this->status,
        };
    }
}
