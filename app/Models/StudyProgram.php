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

#[Fillable(['name', 'slug', 'degree', 'accreditation', 'summary', 'requirements', 'image', 'user_id'])]
class StudyProgram extends Model
{
    public const DEGREE_S2 = 'S2';

    public const DEGREE_S3 = 'S3';

    use HasFactory, HasMediaUrl, ResolvesRouteBySlugOrId, SearchesLike;

    public function getImageUrlAttribute(): ?string
    {
        return $this->mediaUrl($this->image);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeByDegree(Builder $query, string $degree): Builder
    {
        return $query->where('degree', $degree);
    }
}
