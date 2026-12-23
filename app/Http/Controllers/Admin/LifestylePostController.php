<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LifestylePostRequest;
use App\Models\LifestylePost;
use App\Services\AdminImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LifestylePostController extends Controller
{
    public function index(): View
    {
        $posts = LifestylePost::query()->orderBy('sort_order')->orderByDesc('published_at')->get();

        return view('admin.lifestyle.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.lifestyle.form', [
            'post' => new LifestylePost(['pillar' => 'training', 'read_time_minutes' => 5, 'is_published' => true, 'is_featured' => false, 'sort_order' => 0]),
            'pillars' => LifestylePost::PILLARS,
        ]);
    }

    public function store(LifestylePostRequest $request, AdminImageUploadService $uploader): RedirectResponse
    {
        $validated = $request->validated();
        $imagePath = $request->hasFile('image_upload')
            ? $uploader->storeWebp($request->file('image_upload'), 'lifestyle', 1200, 800, $validated['slug'] ?: $validated['title'])
            : (! empty($validated['image_path']) ? ltrim((string) $validated['image_path'], '/') : null);

        LifestylePost::create([
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'pillar' => $validated['pillar'],
            'excerpt' => $validated['excerpt'],
            'body' => $validated['body'],
            'read_time_minutes' => (int) $validated['read_time_minutes'],
            'image_path' => $imagePath,
            'video_url' => $validated['video_url'] ?? null,
            'published_at' => now(),
            'is_published' => $request->boolean('is_published'),
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.lifestyle.index')->with('success', 'Lifestyle post created.');
    }

    public function edit(LifestylePost $lifestyle): View
    {
        return view('admin.lifestyle.form', [
            'post' => $lifestyle,
            'pillars' => LifestylePost::PILLARS,
        ]);
    }

    public function update(LifestylePostRequest $request, LifestylePost $lifestyle, AdminImageUploadService $uploader): RedirectResponse
    {
        $validated = $request->validated();
        $imagePath = $request->hasFile('image_upload')
            ? $uploader->storeWebp($request->file('image_upload'), 'lifestyle', 1200, 800, $validated['slug'] ?: $validated['title'])
            : (! empty($validated['image_path']) ? ltrim((string) $validated['image_path'], '/') : null);

        $lifestyle->update([
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'pillar' => $validated['pillar'],
            'excerpt' => $validated['excerpt'],
            'body' => $validated['body'],
            'read_time_minutes' => (int) $validated['read_time_minutes'],
            'image_path' => $imagePath,
            'video_url' => $validated['video_url'] ?? null,
            'is_published' => $request->boolean('is_published'),
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.lifestyle.index')->with('success', 'Lifestyle post updated.');
    }

    public function destroy(LifestylePost $lifestyle): RedirectResponse
    {
        $lifestyle->delete();

        return redirect()->route('admin.lifestyle.index')->with('success', 'Lifestyle post deleted.');
    }

    public function toggleFeatured(LifestylePost $lifestyle): RedirectResponse
    {
        $next = ! $lifestyle->is_featured;
        $lifestyle->update(['is_featured' => $next]);

        $message = $next
            ? "'{$lifestyle->title}' is now shown on the Index Page."
            : "'{$lifestyle->title}' is now hidden from the Index Page (still visible on /lifestyle).";

        return back()->with('success', $message);
    }
}
