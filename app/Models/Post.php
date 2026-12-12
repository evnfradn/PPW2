<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'status',
        'picture',
    ];

    public function getPictureUrlAttribute(): ?string
    {
        return filled($this->picture) ? asset('storage/posts_image/' . $this->picture) : null;
    }

    public function scopeWithPicture(Builder $query): Builder
    {
        return $query->whereNotNull('picture')->where('picture', '!=', '');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('created_at', today());
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        if (blank($keyword)) {
            return $query;
        }

        return $query->where('title', 'like', "%{$keyword}%");
    }
}
