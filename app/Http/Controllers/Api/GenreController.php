<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\JsonResponse;

class GenreController extends Controller
{
    /**
     * Retourner les genres musicaux actifs.
     */
    public function index(): JsonResponse
    {
        $genres = Genre::where('is_active', true)
            ->orderBy('position')
            ->get([
                'id',
                'name',
                'slug',
                'image'
            ]);

        return response()->json([
            'success' => true,
            'data' => $genres
        ]);
    }
}
