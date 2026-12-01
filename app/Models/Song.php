<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Song extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'artist_id',
        'genre_id',
        'album_id',
        'title',
        'slug',
        'description',
        'audio_disk',
        'audio_path',
        'audio_format',
        'audio_size',
        'cover_path',
        'duration',
        'access_type',
        'status',
        'play_count',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'audio_size' => 'integer',
            'duration' => 'integer',
            'play_count' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function artist(): BelongsTo
    {
        return $this->belongsTo(User::class, 'artist_id');
    }

    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class);
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }

    public function listeningHistories(): HasMany
    {
        return $this->hasMany(ListeningHistory::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }
}
