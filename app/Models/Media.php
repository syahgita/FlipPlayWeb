<?php

namespace App\Models;

use Database\Factories\MediaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'creator_id',
    'judul',
    'jenis',
    'genre',
    'deskripsi',
    'episodes',
    'score',
    'country',
    'chapters',
    'volumes',
    'is_available',
    'thumbnail_path',
])]
class Media extends Model
{
    use HasFactory;

    protected $attributes = [
        'is_available' => true,
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'media_user')->withTimestamps();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    protected function casts(): array
    {
        return [
            'score' => 'float',
            'is_available' => 'boolean',
        ];
    }
}
