<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use App\Models\Concerns\ResolvesRouteBySlugOrId;
use App\Models\Concerns\SearchesLike;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['title', 'slug', 'speaker', 'degree_level', 'event_date', 'location', 'poster', 'summary', 'user_id'])]
class Seminar extends Model
{
    public const LEVEL_S2 = 'S2';

    public const LEVEL_S3 = 'S3';

    public const LEVEL_UMUM = 'Umum';

    use HasFactory, HasMediaUrl, ResolvesRouteBySlugOrId, SearchesLike;

    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
        ];
    }

    public function getPosterUrlAttribute(): ?string
    {
        return $this->mediaUrl($this->poster);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeByDegreeLevel(Builder $query, string $level): Builder
    {
        return $query->where('degree_level', $level);
    }
}
