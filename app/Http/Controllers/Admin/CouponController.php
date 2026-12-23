<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CouponController extends Controller
{
    public function index(): View
    {
        $coupons = Coupon::query()->orderByDesc('id')->paginate(15);

        return view('admin.coupons.index', compact('coupons'));
    }

    public function create(): View
    {
        return view('admin.coupons.form', [
            'coupon' => new Coupon(['type' => 'percentage', 'value' => 10, 'min_subtotal_cents' => 0, 'is_active' => true]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $coupon = Coupon::create($this->validatePayload($request));

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', "Coupon '{$coupon->code}' created.");
    }

    public function edit(Coupon $coupon): View
    {
        return view('admin.coupons.form', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon): RedirectResponse
    {
        $coupon->update($this->validatePayload($request, $coupon));

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', "Coupon '{$coupon->code}' updated.");
    }

    public function destroy(Coupon $coupon): RedirectResponse
    {
        $code = $coupon->code;
        $coupon->delete();

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', "Coupon '{$code}' deleted.");
    }

    private function validatePayload(Request $request, ?Coupon $existing = null): array
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code', ''))),
        ]);

        $type = (string) $request->input('type', 'percentage');
        $validated = $request->validate([
            'code' => ['required', 'string', 'min:3', 'max:40', 'alpha_dash', Rule::unique('coupons', 'code')->ignore($existing?->id)],
            'description' => ['nullable', 'string', 'max:180'],
            'type' => ['required', Rule::in(['percentage', 'fixed'])],
            'value_input' => $type === 'percentage'
                ? ['required', 'integer', 'min:1', 'max:90']
                : ['required', 'numeric', 'min:1', 'max:1000000'],
            'min_subtotal_pkr' => ['nullable', 'numeric', 'min:0', 'max:10000000'],
            'max_uses' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'expires_at' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'code' => strtoupper($validated['code']),
            'description' => $validated['description'] ?? null,
            'type' => $validated['type'],
            'value' => $validated['type'] === 'percentage'
                ? (int) $validated['value_input']
                : (int) round(((float) $validated['value_input']) * 100),
            'min_subtotal_cents' => (int) round(((float) ($validated['min_subtotal_pkr'] ?? 0)) * 100),
            'max_uses' => ! empty($validated['max_uses']) ? (int) $validated['max_uses'] : null,
            'expires_at' => ! empty($validated['expires_at']) ? $validated['expires_at'] : null,
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
