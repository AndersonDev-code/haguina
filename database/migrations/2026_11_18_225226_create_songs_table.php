
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('songs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('artist_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->foreignId('genre_id')
                  ->constrained('genres')
                  ->restrictOnDelete();

            $table->foreignId('album_id')
                  ->nullable()
                  ->constrained('albums')
                  ->nullOnDelete();

            $table->string('title');
            $table->string('slug')->index();

            $table->text('description')->nullable();

            // Informations sur le fichier audio
            $table->string('audio_disk')->default('local');
            $table->string('audio_path');
            $table->string('audio_format', 20)->nullable();
            $table->unsignedBigInteger('audio_size')->nullable();

            // Pochette du morceau
            $table->string('cover_path')->nullable();

            // Durée en secondes
            $table->unsignedInteger('duration')->nullable();

            // Accès gratuit ou réservé aux abonnés
            $table->enum('access_type', [
                'free',
                'premium'
            ])->default('premium');

            // Validation par l'administration
            $table->enum('status', [
                'draft',
                'pending',
                'approved',
                'rejected'
            ])->default('pending');

            $table->unsignedBigInteger('play_count')->default(0);

            $table->timestamp('published_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['artist_id', 'status']);
            $table->index(['genre_id', 'status']);
            $table->index(['access_type', 'status']);
            $table->index('published_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('songs');
    }
};
