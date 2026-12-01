
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artist_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->unique()
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->string('stage_name');
            $table->string('slug')->unique();

            $table->text('biography')->nullable();
            $table->string('profile_photo')->nullable();
            $table->string('cover_photo')->nullable();

            $table->string('city', 100)->nullable();
            $table->string('country', 100)->default('Tchad');

            $table->boolean('is_verified')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artist_profiles');
    }
};
