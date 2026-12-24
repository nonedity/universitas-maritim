<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStudyProgramRequest;
use App\Http\Requests\Admin\UpdateStudyProgramRequest;
use App\Models\StudyProgram;
use App\Services\ImageStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class StudyProgramController extends Controller
{
    public function __construct(private readonly ImageStorage $images) {}

    public function index(): View
    {
        return view('admin.study-programs.index', [
            'programs' => StudyProgram::query()
                ->orderBy('name')
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.study-programs.create');
    }

    public function store(StoreStudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->images->store($request->file('image'), 'study-programs');
        }

        StudyProgram::query()->create($data);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Study program created successfully.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.edit', [
            'program' => $studyProgram,
        ]);
    }

    public function update(UpdateStudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        $oldImagePath = $studyProgram->image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->images->store($request->file('image'), 'study-programs');
        }

        $studyProgram->update($data);

        if ($request->hasFile('image')) {
            $this->images->delete($oldImagePath);
        }

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Study program updated successfully.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $imagePath = $studyProgram->image_path;

        $studyProgram->delete();

        $this->images->delete($imagePath);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('status', 'Study program deleted successfully.');
    }
}
