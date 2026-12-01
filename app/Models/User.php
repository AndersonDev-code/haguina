<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'country',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


// Profil artiste
public function artistProfile()
{
    return $this->hasOne(ArtistProfile::class);
}

// Albums créés par l'artiste
public function albums()
{
    return $this->hasMany(Album::class, 'artist_id');
}

// Morceaux publiés par l'artiste
public function songs()
{
    return $this->hasMany(Song::class, 'artist_id');
}

// Abonnements souscrits par l'utilisateur
public function subscriptions()
{
    return $this->hasMany(Subscription::class);
}

// Paiements effectués
public function payments()
{
    return $this->hasMany(Payment::class);
}

// Historique d'écoute
public function listeningHistories()
{
    return $this->hasMany(ListeningHistory::class);
}

// Favoris
public function favorites()
{
    return $this->hasMany(Favorite::class);
}

// Playlists
public function playlists()
{
    return $this->hasMany(Playlist::class);
}

// Artistes suivis par l'utilisateur
public function followedArtists()
{
    return $this->belongsToMany(
        User::class,
        'artist_follows',
        'user_id',
        'artist_id'
    )->withTimestamps();
}

// Abonnés de cet artiste
public function followers()
{
    return $this->belongsToMany(
        User::class,
        'artist_follows',
        'artist_id',
        'user_id'
    )->withTimestamps();
}

// Publications de l'artiste
public function posts()
{
    return $this->hasMany(Post::class, 'artist_id');
}

// Stories de l'artiste
public function stories()
{
    return $this->hasMany(Story::class, 'artist_id');
}

// Événements de l'artiste
public function events()
{
    return $this->hasMany(Event::class, 'artist_id');
}

}
