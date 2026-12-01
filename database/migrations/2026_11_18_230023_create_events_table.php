
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();

            $table->foreignId('artist_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('title');

            $table->string('slug')->unique();

            $table->text('description')->nullable();

            $table->string('cover_path')->nullable();

            $table->string('location');

            $table->string('city')->nullable();

            $table->string('country')->default('Tchad');

            $table->timestamp('starts_at');

            $table->timestamp('ends_at')->nullable();

            $table->string('ticket_url')->nullable();

            $table->enum('status', [
                'draft',
                'published',
                'cancelled',
                'completed'
            ])->default('draft');

            $table->timestamps();

            $table->index(['artist_id', 'status']);
            $table->index('starts_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
