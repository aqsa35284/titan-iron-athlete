<?php

namespace App\Http\Controllers;

use App\Models\CoachingInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CoachingInquiryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $packageKeys = array_keys(config('store.coaching_packages', []));

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
            'package' => ['required', 'string', Rule::in($packageKeys)],
            'goal' => ['required', 'string', Rule::in(array_keys(CoachingInquiry::GOALS))],
            'experience_level' => ['required', 'string', Rule::in(array_keys(CoachingInquiry::EXPERIENCE_LEVELS))],
            'current_stats' => ['nullable', 'string', 'max:180'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $inquiry = CoachingInquiry::create([
            'user_id' => $request->user()?->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'package' => $validated['package'],
            'goal' => $validated['goal'],
            'experience_level' => $validated['experience_level'],
            'current_stats' => $validated['current_stats'] ?? null,
            'message' => $validated['message'] ?? null,
            'status' => 'new',
        ]);

        return back()
            ->with(
                'success',
                'Coaching application received for ' . $inquiry->packageName() . '! Our team will contact you on WhatsApp or email within 24 hours.'
            );
    }
}
