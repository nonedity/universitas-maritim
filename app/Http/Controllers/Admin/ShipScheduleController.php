<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreShipScheduleRequest;
use App\Http\Requests\Admin\UpdateShipScheduleRequest;
use App\Http\Requests\IndexShipScheduleRequest;
use App\Models\MaritimeCourse;
use App\Models\ShipSchedule;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;

class ShipScheduleController extends Controller
{
    public function index(IndexShipScheduleRequest $request): View
    {
        $filters = $request->validated();
        $month = (string) ($filters['month'] ?? '');
        $status = (string) ($filters['status'] ?? '');

        $schedules = ShipSchedule::query()
            ->with('maritimeCourse')
            ->when($month !== '', function ($builder) use ($month): void {
                $start = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
                $builder->whereBetween('departs_at', [$start, $start->copy()->endOfMonth()]);
            })
            ->when($status !== '', fn ($builder) => $builder->where('status', $status))
            ->orderByDesc('departs_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.schedules.index', [
            'schedules' => $schedules,
            'month' => $month,
            'status' => $status,
            'statusOptions' => [
                '' => 'All Statuses',
                'scheduled' => 'Scheduled',
                'sailing' => 'Sailing',
                'completed' => 'Completed',
                'cancelled' => 'Cancelled',
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.schedules.create', [
            'courses' => $this->courseOptions(),
        ]);
    }

    public function store(StoreShipScheduleRequest $request): RedirectResponse
    {
        ShipSchedule::query()->create($request->validated());

        return redirect()
            ->route('admin.ship-schedules.index')
            ->with('status', 'Vessel schedule created successfully.');
    }

    public function edit(ShipSchedule $shipSchedule): View
    {
        return view('admin.schedules.edit', [
            'shipSchedule' => $shipSchedule,
            'courses' => $this->courseOptions(),
        ]);
    }

    public function update(UpdateShipScheduleRequest $request, ShipSchedule $shipSchedule): RedirectResponse
    {
        $shipSchedule->update($request->validated());

        return redirect()
            ->route('admin.ship-schedules.index')
            ->with('status', 'Vessel schedule updated successfully.');
    }

    public function destroy(ShipSchedule $shipSchedule): RedirectResponse
    {
        $shipSchedule->delete();

        return redirect()
            ->route('admin.ship-schedules.index')
            ->with('status', 'Vessel schedule deleted successfully.');
    }

    private function courseOptions(): array
    {
        return ['' => 'No Linked Course'] + MaritimeCourse::query()
            ->orderBy('name')
            ->pluck('name', 'id')
            ->all();
    }
}
