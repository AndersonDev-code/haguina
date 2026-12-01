
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('artist_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('media_path');

            $table->enum('media_type', [
                'image',
                'video'
            ]);

            $table->string('caption')->nullable();

            $table->timestamp('published_at')->useCurrent();

            $table->timestamp('expires_at')->nullable()->index();

            $table->timestamps();

            $table->index(['artist_id', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stories');
    }
};
