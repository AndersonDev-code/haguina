<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Song;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SongController extends Controller
{
    /**
     * Liste des morceaux publiés et approuvés.
     */
    public function index(Request $request): JsonResponse
    {
        $songs = Song::with([
            'artist.artistProfile',
            'genre',
            'album',
        ])
        ->where('status', 'approved')
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->orderByDesc('published_at')
        ->paginate(20);

        $songs->getCollection()->transform(function ($song) {
            return [
                'id' => $song->id,
                'title' => $song->title,
                'slug' => $song->slug,
                'description' => $song->description,

                'duration' => $song->duration,
                'play_count' => $song->play_count,

                'access_type' => $song->access_type,

                'cover_path' => $song->cover_path,

                'artist' => [
                    'id' => $song->artist?->id,
                    'name' => $song->artist?->artistProfile?->stage_name
                        ?? $song->artist?->name,
                ],

                'genre' => $song->genre ? [
                    'id' => $song->genre->id,
                    'name' => $song->genre->name,
                    'slug' => $song->genre->slug,
                ] : null,

                'album' => $song->album ? [
                    'id' => $song->album->id,
                    'title' => $song->album->title,
                    'cover_path' => $song->album->cover_path,
                ] : null,

                'audio_url' => $song->audio_path
                    ? Storage::disk($song->audio_disk)->url($song->audio_path)
                    : null,

                'cover_url' => $song->cover_path
                    ? Storage::disk('public')->url($song->cover_path)
                    : null,
                ];
        });

        return response()->json([
            'success' => true,
            'data' => $songs,
        ]);
    }
}
