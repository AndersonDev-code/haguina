<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Album extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'artist_id',
        'title',
        'slug',
        'description',
        'cover_path',
        'release_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
        ];
    }

    public function artist(): BelongsTo
    {
        return $this->belongsTo(User::class, 'artist_id');
    }

    public function songs(): HasMany
    {
        return $this->hasMany(Song::class);
    }
}