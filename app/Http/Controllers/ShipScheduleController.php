<?php

namespace App\Http\Controllers;

use App\Enums\ShipScheduleStatus;
use App\Http\Requests\IndexShipScheduleRequest;
use App\Models\ShipSchedule;
use Illuminate\Contracts\View\View;

class ShipScheduleController extends Controller
{
    public function index(IndexShipScheduleRequest $request): View
    {
        $baseQuery = ShipSchedule::query()->upcoming();

        $total = (clone $baseQuery)->count();

        $monthOptions = ['' => 'All Months'];

        foreach ((clone $baseQuery)->orderBy('departs_at')->get(['departs_at']) as $schedule) {
            $monthOptions[$schedule->departs_at->format('Y-m')] ??= $schedule->departs_at->format('F Y');
        }

        $statusOptions = ['' => 'All Statuses'] + ShipScheduleStatus::options();

        $filters = $request->validated();
        $month = (string) ($filters['month'] ?? '');
        $status = (string) ($filters['status'] ?? '');

        $schedules = $baseQuery
            ->when($month !== '', fn ($builder) => $builder->inMonth($month))
            ->when($status !== '', fn ($builder) => $builder->withStatus($status))
            ->orderBy('departs_at')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('public.schedules.index', [
            'schedules' => $schedules,
            'total' => $total,
            'month' => $month,
            'status' => $status,
            'monthOptions' => $monthOptions,
            'statusOptions' => $statusOptions,
        ]);
    }
}
