<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Report extends Model
{
    public const TYPE_LOST = 'lost';
    public const TYPE_FOUND = 'found';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_COMPLETED = 'completed';

    protected $table = 'reports';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'user_id', 'category_id', 'type', 'title', 'description',
        'location', 'date', 'estimated_value', 'image', 'status',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class);
    }

    public function claimers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'claims')
            ->withPivot(['evidence', 'status'])
            ->withTimestamps();
    }

    // Pemakaian: Report::active()->get()
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    // Pemakaian di Blade: $report->image_url
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? Storage::url($this->image) : null;
    }

    public function isOwnedBy(?User $user): bool
    {
        return $user && $this->user_id === $user->id;
    }
}