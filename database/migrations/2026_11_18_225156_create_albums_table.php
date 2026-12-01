
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('albums', function (Blueprint $table) {
            $table->id();

            $table->foreignId('artist_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->string('title');
            $table->string('slug')->index();

            $table->text('description')->nullable();
            $table->string('cover_path')->nullable();

            $table->date('release_date')->nullable();

            $table->enum('status', [
                'draft',
                'pending',
                'approved',
                'rejected'
            ])->default('draft');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['artist_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('albums');
    }
};
