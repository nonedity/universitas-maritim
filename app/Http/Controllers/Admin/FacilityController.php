<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFacilityRequest;
use App\Http\Requests\Admin\UpdateFacilityRequest;
use App\Models\Facility;
use App\Services\ImageStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class FacilityController extends Controller
{
    public function __construct(private readonly ImageStorage $images) {}

    public function index(): View
    {
        return view('admin.facilities.index', [
            'facilities' => Facility::query()
                ->orderBy('name')
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.facilities.create');
    }

    public function store(StoreFacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->images->store($request->file('image'), 'facilities');
        }

        Facility::query()->create($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Facility created successfully.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.edit', [
            'facility' => $facility,
        ]);
    }

    public function update(UpdateFacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        $oldImagePath = $facility->image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->images->store($request->file('image'), 'facilities');
        }

        $facility->update($data);

        if ($request->hasFile('image')) {
            $this->images->delete($oldImagePath);
        }

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Facility updated successfully.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $imagePath = $facility->image_path;

        $facility->delete();

        $this->images->delete($imagePath);

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Facility deleted successfully.');
    }
}
