<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AchievementRequest;
use App\Models\Achievement;
use App\Services\AdminImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AchievementController extends Controller
{
    public function index(): View
    {
        $achievements = Achievement::query()->orderBy('sort_order')->orderByDesc('year')->get();

        return view('admin.achievements.index', compact('achievements'));
    }

    public function create(): View
    {
        return view('admin.achievements.form', [
            'achievement' => new Achievement(['year' => (int) now()->format('Y'), 'is_verified' => true, 'is_published' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(AchievementRequest $request, AdminImageUploadService $uploader): RedirectResponse
    {
        $validated = $request->validated();
        $imagePath = $request->hasFile('image_upload')
            ? $uploader->storeWebp($request->file('image_upload'), 'achievements', 1000, 700, $validated['title'])
            : (! empty($validated['image_path']) ? ltrim((string) $validated['image_path'], '/') : null);

        Achievement::create([
            'title' => $validated['title'],
            'event_name' => $validated['event_name'],
            'year' => (int) $validated['year'],
            'placement' => $validated['placement'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'evidence_note' => $validated['evidence_note'] ?? null,
            'image_path' => $imagePath,
            'is_verified' => $request->boolean('is_verified'),
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.achievements.index')->with('success', 'Achievement created.');
    }

    public function edit(Achievement $achievement): View
    {
        return view('admin.achievements.form', compact('achievement'));
    }

    public function update(AchievementRequest $request, Achievement $achievement, AdminImageUploadService $uploader): RedirectResponse
    {
        $validated = $request->validated();
        $imagePath = $request->hasFile('image_upload')
            ? $uploader->storeWebp($request->file('image_upload'), 'achievements', 1000, 700, $validated['title'])
            : (! empty($validated['image_path']) ? ltrim((string) $validated['image_path'], '/') : null);

        $achievement->update([
            'title' => $validated['title'],
            'event_name' => $validated['event_name'],
            'year' => (int) $validated['year'],
            'placement' => $validated['placement'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'evidence_note' => $validated['evidence_note'] ?? null,
            'image_path' => $imagePath,
            'is_verified' => $request->boolean('is_verified'),
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.achievements.index')->with('success', 'Achievement updated.');
    }

    public function destroy(Achievement $achievement): RedirectResponse
    {
        $achievement->delete();

        return redirect()->route('admin.achievements.index')->with('success', 'Achievement deleted.');
    }
}
