<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSiteLinkRequest;
use App\Http\Requests\Admin\UpdateSiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SiteLinkController extends Controller
{
    public function index(): View
    {
        return view('admin.site-links.index', [
            'links' => SiteLink::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.site-links.create');
    }

    public function store(StoreSiteLinkRequest $request): RedirectResponse
    {
        SiteLink::query()->create($request->validated());

        return redirect()
            ->route('admin.site-links.index')
            ->with('status', 'Site link created successfully.');
    }

    public function edit(SiteLink $siteLink): View
    {
        return view('admin.site-links.edit', [
            'siteLink' => $siteLink,
        ]);
    }

    public function update(UpdateSiteLinkRequest $request, SiteLink $siteLink): RedirectResponse
    {
        $siteLink->update($request->validated());

        return redirect()
            ->route('admin.site-links.index')
            ->with('status', 'Site link updated successfully.');
    }

    public function destroy(SiteLink $siteLink): RedirectResponse
    {
        $siteLink->delete();

        return redirect()
            ->route('admin.site-links.index')
            ->with('status', 'Site link deleted successfully.');
    }
}
