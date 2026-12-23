<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CoachingInquiry extends Model
{
    public const GOALS = [
        'lean_bulk' => 'Lean Bulk & Muscle Gain',
        'fat_loss' => 'Fat Loss & Conditioning',
        'contest_prep' => 'Stage & Contest Prep',
        'strength' => 'Strength & Powerbuilding',
    ];

    public const EXPERIENCE_LEVELS = [
        'beginner' => 'Beginner (0–1 Year)',
        'intermediate' => 'Intermediate (1–3 Years)',
        'advanced' => 'Advanced (3+ Years)',
    ];

    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'enrolled' => 'Enrolled',
        'archived' => 'Archived',
    ];

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'package',
        'goal',
        'experience_level',
        'current_stats',
        'message',
        'status',
        'follow_up_at',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'follow_up_at' => 'date',
        ];
    }

    public function isFollowUpDue(): bool
    {
        return $this->follow_up_at !== null
            && ! in_array($this->status, ['enrolled', 'archived'], true)
            && $this->follow_up_at->lte(today());
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function packageInfo(): array
    {
        $packages = config('store.coaching_packages', []);

        return $packages[$this->package] ?? [
            'name' => str_replace('_', ' ', ucfirst($this->package)),
            'price_cents' => 0,
            'duration' => 'Custom',
            'badge' => 'COACHING',
            'features' => [],
        ];
    }

    public function packageName(): string
    {
        return (string) ($this->packageInfo()['name'] ?? $this->package);
    }

    public function packagePriceFormatted(): string
    {
        $priceCents = (int) ($this->packageInfo()['price_cents'] ?? 0);

        return $priceCents > 0 ? Order::formatMoney($priceCents) : 'Custom Quote';
    }

    public function goalLabel(): string
    {
        return self::GOALS[$this->goal] ?? str_replace('_', ' ', ucfirst($this->goal));
    }

    public function experienceLabel(): string
    {
        return self::EXPERIENCE_LEVELS[$this->experience_level] ?? ucfirst($this->experience_level);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function whatsappReplyUrl(): string
    {
        $digits = preg_replace('/\D+/', '', $this->phone) ?? '';
        if (str_starts_with($digits, '0')) {
            $digits = '92' . substr($digits, 1);
        } elseif ($digits !== '' && strlen($digits) === 10 && str_starts_with($digits, '3')) {
            $digits = '92' . $digits;
        }

        $greeting = sprintf(
            'Assalam o Alaikum %s! Thanks for applying for Titan Iron %s (%s). Let\'s discuss your %s goal and kickoff schedule.',
            $this->name,
            $this->packageName(),
            $this->packagePriceFormatted(),
            $this->goalLabel()
        );

        return 'https://wa.me/' . $digits . '?text=' . rawurlencode($greeting);
    }
}
