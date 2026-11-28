<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepairBooking extends Model
{
    protected $fillable = [
        'user_id', 'repair_service_id', 'reference', 'customer_name', 'phone',
        'email', 'laptop_brand', 'laptop_model', 'issue', 'booking_date',
        'status', 'admin_note',
    ];

    protected function casts(): array
    {
        return ['booking_date' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(RepairService::class, 'repair_service_id');
    }
}
