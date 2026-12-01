<?php

namespace App\Http\Controllers\Artist;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Enregistrer une publication texte + photo.
     */
    public function store(Request $request)
    {
        $artist = $request->user();

        abort_unless($artist && $artist->role === 'artist', 403);

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $mediaPath = null;
        $mediaType = 'none';

        if ($request->hasFile('image')) {
            $mediaPath = $request->file('image')
                ->store('posts', 'public');

            $mediaType = 'image';
        }

        Post::create([
            'artist_id' => $artist->id,
            'content' => $validated['content'],
            'media_path' => $mediaPath,
            'media_type' => $mediaType,
            'status' => 'published',
            'published_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Publication enregistrée avec succès.',
        ], 201);
    }
}
