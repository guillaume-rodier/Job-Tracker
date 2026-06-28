<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Job extends Model
{
    use HasFactory;

    protected $table = 'job_tracker_jobs';

    protected $fillable = [
        'user_id',
        'title',
        'company',
        'status',
        'source',
        'link',
        'deadline',
        'applied_at',
        'notes',
    ];

    protected $casts = [
        'deadline' => 'date',
        'applied_at' => 'date',
    ];

    public const STATUS_OPEN = 'open';

    public const STATUS_APPLIED = 'applied';

    public const STATUS_INTERVIEW = 'interview';

    public const STATUS_OFFER = 'offer';

    public const STATUS_REJECTED = 'rejected';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForUser(Builder $query, User $user): Builder
    {
        return $query->where('user_id', $user->id);
    }

    public function getStatusLabelAttribute(): string
    {
        return static::statuses()[$this->status] ?? ucfirst($this->status);
    }

    public static function statuses(): array
    {
        return [
            self::STATUS_OPEN => 'Open',
            self::STATUS_APPLIED => 'Applied',
            self::STATUS_INTERVIEW => 'Interview',
            self::STATUS_OFFER => 'Offer',
            self::STATUS_REJECTED => 'Rejected',
        ];
    }
}
