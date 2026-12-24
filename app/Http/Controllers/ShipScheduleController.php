<?php

namespace App\Http\Controllers;

use App\Enums\ShipScheduleStatus;
use App\Http\Requests\IndexShipScheduleRequest;
use App\Models\ShipSchedule;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;

class ShipScheduleController extends Controller
{
    public function index(IndexShipScheduleRequest $request): View
    {
        $baseQuery = ShipSchedule::query()
            ->where('departs_at', '>=', now());

        $total = (clone $baseQuery)->count();

        $monthOptions = ['' => 'All Months'];

        foreach ((clone $baseQuery)->orderBy('departs_at')->get(['departs_at']) as $schedule) {
            $monthOptions[$schedule->departs_at->format('Y-m')] ??= $schedule->departs_at->format('F Y');
        }

        $statusOptions = ['' => 'All Statuses'];

        foreach (ShipScheduleStatus::cases() as $statusCase) {
            $statusOptions[$statusCase->value] = ucfirst($statusCase->value);
        }

        $filters = $request->validated();
        $month = (string) ($filters['month'] ?? '');
        $status = (string) ($filters['status'] ?? '');

        $schedules = $baseQuery
            ->when($month !== '', function ($builder) use ($month): void {
                $start = Carbon::createFromFormat('Y-m-d', $month.'-01')->startOfDay();

                $builder->whereBetween('departs_at', [$start, $start->copy()->endOfMonth()]);
            })
            ->when($status !== '', fn ($builder) => $builder->where('status', $status))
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
