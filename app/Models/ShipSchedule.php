<?php

namespace App\Models;

use App\Enums\ShipScheduleStatus;
use Database\Factories\ShipScheduleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShipSchedule extends Model
{
    /** @use HasFactory<ShipScheduleFactory> */
    use HasFactory;

    protected $fillable = [
        'maritime_course_id',
        'ship_name',
        'departure_port',
        'route',
        'departs_at',
        'returns_at',
        'quota',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'departs_at' => 'datetime',
            'returns_at' => 'datetime',
            'quota' => 'integer',
            'status' => ShipScheduleStatus::class,
        ];
    }

    public function maritimeCourse(): BelongsTo
    {
        return $this->belongsTo(MaritimeCourse::class);
    }
}
