<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Inscription d'un nouvel auditeur.
     */
   

public function register(Request $request)
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
        'role' => ['required', 'in:listener,artist'],
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => $validated['password'],
        'role' => $validated['role'],
        'status' => 'active',
    ]);

    Auth::login($user);
    $request->session()->regenerate();

    \Log::info('HAGUINA REGISTER  SESSION', [
    'session_id' => $request->session()->getId(),
    'auth_check' => Auth::check(),
    'auth_id' => Auth::id(),
    'session_user_id' => $request->session()->get(
        'login_web_' . sha1('web')
    ),
]);

    return response()->json([
        'success' => true,
        'message' => 'Compte créé avec succès.',
        'user' => $user->only([
            'id',
            'name',
            'email',
            'role',
            'country',
            'status'
        ]),
    ], 201);
}


    /**
     * Connexion d'un utilisateur.
     */
    
public function login(Request $request)
{
    $validated = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    if (!Auth::attempt($validated)) {
        throw ValidationException::withMessages([
            'email' => ['Identifiants incorrects.'],
        ]);
    }

    $user = Auth::user();

    // Vérifier le statut après authentification.
    if ($user->status !== 'active') {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success' => false,
            'message' => 'Ce compte est suspendu.',
        ], 403);
    }

    $request->session()->regenerate();

    \Log::info('HAGUINA LOGIN SESSION', [
    'session_id' => $request->session()->getId(),
    'auth_check' => Auth::check(),
    'auth_id' => Auth::id(),
    'session_user_id' => $request->session()->get(
        'login_web_' . sha1('web')
    ),
]);

    return response()->json([
        'success' => true,
        'message' => 'Connexion réussie.',
        'user' => $user->only([
            'id',
            'name',
            'email',
            'role',
            'country',
            'status',
        ]),
    ]);
}


    /**
     * Récupérer l'utilisateur connecté.
     */
    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'user' => $request->user()->only([
                'id',
                'name',
                'email',
                'role',
                'country',
                'status',
            ]),
        ]);
    }

    /**
     * Déconnexion.
     */
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success' => true,
            'message' => 'Déconnexion réussie.',
        ]);
    }
}
