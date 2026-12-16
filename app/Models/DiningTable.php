<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DiningTable extends Model
{
    protected $fillable = ['name', 'min_capacity', 'max_capacity', 'location', 'enabled'];

    protected function casts(): array
    {
        return [
            'min_capacity' => 'integer',
            'max_capacity' => 'integer',
            'enabled' => 'boolean',
        ];
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function fits(int $guests): bool
    {
        return $guests >= $this->min_capacity && $guests <= $this->max_capacity;
    }

    public function capacityLabel(): string
    {
        return $this->min_capacity . '–' . $this->max_capacity;
    }
}
