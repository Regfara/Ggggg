<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    protected $fillable = [
        'title',
        'body',
        'category_id',
        'user_id',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Автор статьи
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Только опубликованные статьи: Article::published()
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
