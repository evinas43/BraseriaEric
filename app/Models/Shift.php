<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shift extends Model
{
    protected $fillable = ['name', 'start_time', 'duration_minutes', 'enabled'];

    protected function casts(): array
    {
        return [
            'duration_minutes' => 'integer',
            'enabled' => 'boolean',
        ];
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function label(): string
    {
        return ($this->name ?: 'Torn') . ' · ' . substr($this->start_time, 0, 5);
    }
    public function startMinutes(): int
    {
        [$hours, $minutes] = explode(':', $this->start_time);

        return (int) $hours * 60 + (int) $minutes;
    }

    public function endLabel(): string
    {
        $end = $this->startMinutes() + $this->duration_minutes;
        $label = sprintf('%02d:%02d', intdiv($end, 60) % 24, $end % 60);

        return $end >= 1440 ? $label . ' (l\'endemà)' : $label;
    }

    public function overlapsWith(Shift $other): bool
    {
        $start = $this->startMinutes();
        $end = $start + $this->duration_minutes;

        foreach ([-1440, 0, 1440] as $dayOffset) {
            $otherStart = $other->startMinutes() + $dayOffset;
            $otherEnd = $otherStart + $other->duration_minutes;

            if ($start < $otherEnd && $otherStart < $end) {
                return true;
            }
        }

        return false;
    }
}
