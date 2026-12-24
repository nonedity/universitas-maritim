<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexShipScheduleRequest;
use App\Support\SampleData;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;

class ShipScheduleController extends Controller
{
    public function index(IndexShipScheduleRequest $request): View
    {
        $allSchedules = collect(SampleData::shipSchedules())
            ->sortBy('departs_at')
            ->values();

        $monthOptions = ['' => 'All Months'];

        foreach ($allSchedules as $schedule) {
            $departure = Carbon::parse($schedule['departs_at']);
            $monthOptions[$departure->format('Y-m')] = $departure->format('F Y');
        }

        $statusOptions = [
            '' => 'All Statuses',
            'scheduled' => 'Scheduled',
            'sailing' => 'Sailing',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
        ];

        $filters = $request->validated();
        $month = (string) ($filters['month'] ?? '');
        $status = (string) ($filters['status'] ?? '');

        $schedules = $allSchedules;

        if ($month !== '') {
            $schedules = $schedules->filter(
                fn (array $schedule): bool => Carbon::parse($schedule['departs_at'])->format('Y-m') === $month
            )->values();
        }

        if ($status !== '') {
            $schedules = $schedules->where('status', $status)->values();
        }

        return view('public.schedules.index', [
            'schedules' => $schedules,
            'total' => $allSchedules->count(),
            'month' => $month,
            'status' => $status,
            'monthOptions' => $monthOptions,
            'statusOptions' => $statusOptions,
        ]);
    }
}
