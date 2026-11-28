<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RepairService extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'starting_price', 'turnaround_days', 'active'];

    protected function casts(): array
    {
        return ['starting_price' => 'decimal:2', 'active' => 'boolean'];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(RepairBooking::class);
    }
}
