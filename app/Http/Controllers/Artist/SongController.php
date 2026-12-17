<?php

namespace App\Http\Controllers\Artist;

use App\Http\Controllers\Controller;
use App\Models\Song;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SongController extends Controller
{
    /**
     * Afficher le formulaire d'ajout.
     */
    public function create(Request $request)
    {
        abort_unless($request->user()->role === 'artist', 403);

        $genres = Genre::where('is_active', true)
            ->orderBy('position')
            ->get();

        return view('artist.songs.create', compact('genres'));
    }

    /**
     * Enregistrer une chanson.
     */
    public function store(Request $request)
    {
        $artist = $request->user();

        abort_unless($artist->role === 'artist', 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'genre_id' => ['required', 'exists:genres,id'],
            'description' => ['nullable', 'string', 'max:3000'],
            'access_type' => ['required', 'in:free,premium'],
            'audio' => ['required', 'file', 'mimes:mp3,wav,m4a,aac,ogg', 'max:51200'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $audioDisk = $validated['access_type'] === 'premium'
            ? 'local'
            : 'public';

        $audioPath = $request->file('audio')->store('songs', $audioDisk);

        $coverPath = null;

        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('covers', 'public');
        }

        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug;
        $counter = 1;

        while (Song::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        Song::create([
            'artist_id' => $artist->id,
            'genre_id' => $validated['genre_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'audio_disk' => $audioDisk,
            'audio_path' => $audioPath,
            'audio_format' => strtolower(
                $request->file('audio')->getClientOriginalExtension()
            ),
            'audio_size' => $request->file('audio')->getSize(),
            'cover_path' => $coverPath,
            'access_type' => $validated['access_type'],
            'status' => 'pending',
        ]);

        return redirect()
            ->route('artist.songs.create')
            ->with('success', 'Chanson envoyée pour validation.');
    }

    /**
 * Récupérer les titres de l'artiste connecté.
 */
public function index(Request $request)
{
    $artist = $request->user();

    abort_unless($artist && $artist->role === 'artist', 403);

    $songs = Song::where('artist_id', $artist->id)
        ->latest()
        ->get([
            'id',
            'artist_id',
            'genre_id',
            'title',
            'slug',
            'description',
            'cover_path',
            'access_type',
            'status',
            'play_count',
            'created_at',
        ]);

    $songs->transform(function ($song) {
        $song->cover_url = $song->cover_path
            ? \Illuminate\Support\Facades\Storage::disk('public')->url($song->cover_path)
            : null;

        return $song;
    });

    return response()->json([
        'success' => true,
        'songs' => $songs,
    ]);
}

}
