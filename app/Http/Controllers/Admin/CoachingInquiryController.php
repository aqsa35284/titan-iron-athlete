<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoachingInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CoachingInquiryController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status');
        $followUpFilter = $request->query('follow_up') === 'due';
        $validStatuses = array_keys(CoachingInquiry::STATUSES);

        $inquiries = CoachingInquiry::query()
            ->with('user')
            ->when(
                is_string($statusFilter) && in_array($statusFilter, $validStatuses, true),
                fn ($query) => $query->where('status', $statusFilter)
            )
            ->when(
                $followUpFilter,
                fn ($query) => $query
                    ->whereNotNull('follow_up_at')
                    ->whereDate('follow_up_at', '<=', today())
                    ->whereNotIn('status', ['enrolled', 'archived'])
            )
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'all' => CoachingInquiry::query()->count(),
            'new' => CoachingInquiry::query()->where('status', 'new')->count(),
            'contacted' => CoachingInquiry::query()->where('status', 'contacted')->count(),
            'enrolled' => CoachingInquiry::query()->where('status', 'enrolled')->count(),
            'archived' => CoachingInquiry::query()->where('status', 'archived')->count(),
            'due_follow_up' => CoachingInquiry::query()
                ->whereNotNull('follow_up_at')
                ->whereDate('follow_up_at', '<=', today())
                ->whereNotIn('status', ['enrolled', 'archived'])
                ->count(),
        ];

        return view('admin.coaching.index', [
            'inquiries' => $inquiries,
            'statusFilter' => in_array($statusFilter, $validStatuses, true) ? $statusFilter : null,
            'followUpFilter' => $followUpFilter,
            'counts' => $counts,
        ]);
    }

    public function show(CoachingInquiry $inquiry): View
    {
        $inquiry->load('user');

        return view('admin.coaching.show', [
            'inquiry' => $inquiry,
        ]);
    }

    public function update(Request $request, CoachingInquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(array_keys(CoachingInquiry::STATUSES))],
            'follow_up_at' => ['nullable', 'date'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $inquiry->update([
            'status' => $validated['status'],
            'follow_up_at' => $validated['follow_up_at'] ?? null,
            'admin_notes' => $validated['admin_notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.coaching.show', $inquiry)
            ->with('success', 'Coaching inquiry updated to ' . $inquiry->statusLabel() . '.');
    }

    public function destroy(CoachingInquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();

        return redirect()
            ->route('admin.coaching.index')
            ->with('success', 'Coaching inquiry deleted.');
    }
}
