<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JourneyEntryRequest;
use App\Models\JourneyEntry;
use App\Services\AdminImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JourneyEntryController extends Controller
{
    public function index(): View
    {
        $entries = JourneyEntry::query()->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.journey.index', compact('entries'));
    }

    public function create(): View
    {
        return view('admin.journey.form', [
            'entry' => new JourneyEntry(['is_published' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(JourneyEntryRequest $request, AdminImageUploadService $uploader): RedirectResponse
    {
        $validated = $request->validated();
        $imagePath = $request->hasFile('image_upload')
            ? $uploader->storeWebp($request->file('image_upload'), 'journey', 1200, 800, $validated['title'])
            : (! empty($validated['image_path']) ? ltrim((string) $validated['image_path'], '/') : null);

        JourneyEntry::create([
            'year' => $validated['year'],
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'body' => $validated['body'],
            'milestone_metric' => $validated['milestone_metric'] ?? null,
            'image_path' => $imagePath,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.journey.index')->with('success', 'Journey milestone created.');
    }

    public function edit(JourneyEntry $journey): View
    {
        return view('admin.journey.form', ['entry' => $journey]);
    }

    public function update(JourneyEntryRequest $request, JourneyEntry $journey, AdminImageUploadService $uploader): RedirectResponse
    {
        $validated = $request->validated();
        $imagePath = $request->hasFile('image_upload')
            ? $uploader->storeWebp($request->file('image_upload'), 'journey', 1200, 800, $validated['title'])
            : (! empty($validated['image_path']) ? ltrim((string) $validated['image_path'], '/') : null);

        $journey->update([
            'year' => $validated['year'],
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'body' => $validated['body'],
            'milestone_metric' => $validated['milestone_metric'] ?? null,
            'image_path' => $imagePath,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.journey.index')->with('success', 'Journey milestone updated.');
    }

    public function destroy(JourneyEntry $journey): RedirectResponse
    {
        $journey->delete();

        return redirect()->route('admin.journey.index')->with('success', 'Journey milestone deleted.');
    }
}
