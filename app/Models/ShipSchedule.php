<?php

namespace App\Models;

use App\Enums\ShipScheduleStatus;
use Database\Factories\ShipScheduleFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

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

    public function scopeUpcoming(Builder $query): void
    {
        $query->where('departs_at', '>=', now());
    }

    public function scopeActive(Builder $query): void
    {
        $query->whereIn('status', [
            ShipScheduleStatus::Scheduled->value,
            ShipScheduleStatus::Sailing->value,
        ]);
    }

    public function scopeWithStatus(Builder $query, ShipScheduleStatus|string $status): void
    {
        $query->where('status', $status instanceof ShipScheduleStatus ? $status->value : $status);
    }

    public function scopeInMonth(Builder $query, string $month): void
    {
        $start = Carbon::createFromFormat('Y-m-d', $month.'-01')->startOfDay();

        $query->whereBetween('departs_at', [$start, $start->copy()->endOfMonth()]);
    }
}
