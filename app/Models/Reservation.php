<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_NO_SHOW = 'no_show';

    public const SOURCE_WEB = 'web';
    public const SOURCE_PLATFORM = 'platform';

    protected $fillable = [
        'locator', 'user_id', 'shift_id', 'dining_table_id',
        'starts_at', 'ends_at', 'guests',
        'table_name', 'table_min_capacity', 'table_max_capacity', 'shift_name',
        'name', 'surname', 'email', 'phone',
        'status', 'source',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'guests' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    public function diningTable(): BelongsTo
    {
        return $this->belongsTo(DiningTable::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_CONFIRMED => 'Confirmada',
            self::STATUS_CANCELLED => 'Cancel·lada',
            self::STATUS_NO_SHOW => 'No presentat',
            default => $this->status,
        };
    }

    public function tableLabel(): string
    {
        $label = $this->table_name . ' · ' . $this->table_min_capacity . '–' . $this->table_max_capacity;

        return $this->dining_table_id ? $label : $label . ' (taula eliminada)';
    }
}
