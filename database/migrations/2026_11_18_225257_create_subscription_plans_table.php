
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();

            $table->text('description')->nullable();

            // Prix de l'abonnement
            $table->decimal('price', 12, 2);
            $table->char('currency', 3)->default('XAF');

            // Périodicité de l'offre
            $table->enum('billing_interval', [
                'monthly',
                'yearly'
            ]);

            // Durée réelle en jours
            $table->unsignedInteger('duration_days');

            // Fonctionnalités associées à l'offre
            $table->json('features')->nullable();

            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('position')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};
